<?php

namespace Bungalows\controller;

use Bungalows\Base;
use Bungalows\Dates;
use Bungalows\exceptions\ReservationException;
use Bungalows\model\Bungalow;
use Bungalows\model\Reservation;
use Bungalows\service\AnnulationService;
use Bungalows\service\ReservationService;
use Bungalows\service\TarifService;
use Flight;

/**
 * Contrôleur de la page unique : lit le formulaire, appelle les services,
 * transforme leurs résultats en messages et en lignes pour la vue `accueil`.
 * Aucune règle de gestion ici : elles sont dans les services.
 */
class ReservationController
{
    private Reservation $reservationModel;
    private Bungalow $bungalowModel;
    private ReservationService $reservationService;
    private TarifService $tarifService;
    private AnnulationService $annulationService;

    public function __construct(
        Reservation $reservationModel,
        Bungalow $bungalowModel,
        ReservationService $reservationService,
        TarifService $tarifService,
        AnnulationService $annulationService
    ) {
        $this->reservationModel = $reservationModel;
        $this->bungalowModel = $bungalowModel;
        $this->reservationService = $reservationService;
        $this->tarifService = $tarifService;
        $this->annulationService = $annulationService;
    }

    /** GET / */
    public function accueil(): void
    {
        $this->page();
    }

    /** POST /devis : refus, ou devis complet avec le bouton « Réserver ». */
    public function devis(): void
    {
        $demande = $this->demande();
        $jour = $this->jour();
        $erreurs = $this->refus($demande, $jour);
        if ($erreurs) {
            $this->page(['saisie' => $demande, 'resultat' => ['erreurs' => $erreurs, 'reservable' => false]]);
            return;
        }
        $this->page(['saisie' => $demande, 'resultat' => $this->lignesDevis($demande, $jour) + ['reservable' => true]]);
    }

    /** POST /reserver : refait les contrôles, puis enregistre dans une transaction (R15). */
    public function reserver(): void
    {
        $demande = $this->demande();
        $jour = $this->jour();
        $erreurs = $this->refus($demande, $jour);
        if ($erreurs) {
            $this->page(['saisie' => $demande, 'message' => $this->erreur('Réservation refusée : ' . implode(' ; ', $erreurs))]);
            return;
        }
        try {
            $id = $this->reservationService->reserver($demande, $jour);
            $this->page(['message' => ['type' => 'ok', 'texte' => "Réservation n° $id enregistrée, acompte versé."]]);
        } catch (ReservationException $e) {
            $this->page(['saisie' => $demande, 'message' => $this->erreur('Réservation refusée : ' . $e->getMessage())]);
        }
    }

    /** POST /annuler/@id : annulation à la date du jour du formulaire (R13, R14). */
    public function annuler(string $id): void
    {
        try {
            $m = $this->annulationService->annuler((int) $id, $this->jour());
            $this->page(['message' => ['type' => 'ok', 'texte' =>
                "Réservation n° $id annulée ({$m['jours']} jours avant l'arrivée) : pénalité {$m['pourcentage']} % = "
                . self::ariary($m['penalite']) . ', remboursement ' . self::ariary($m['remboursement'])
                . ', reste dû ' . self::ariary($m['resteDu']) . '.']]);
        } catch (ReservationException $e) {
            $this->page(['message' => $this->erreur('Annulation refusée : ' . $e->getMessage())]);
        }
    }

    /**
     * Refus d'une demande, dans l'ordre de la section 2.4 du sujet (vide si acceptable).
     * 1. Bungalow inexistant ou date invalide : seul ce refus s'affiche.
     * 2. Arrivée passée, départ pas après l'arrivée, durée et adulte (R4), capacité (R3) : ensemble.
     * 3. Seulement si la demande est valide : séjour minimal (R7) et disponibilité (R2), ensemble.
     */
    private function refus(array $demande, string $jour): array
    {
        $s = $this->reservationService;
        if ($this->bungalowModel->getById($demande['id_bungalow']) === null) {
            return ["Bungalow n° {$demande['id_bungalow']} inexistant"];
        }
        if (!Dates::isDateValide($demande['arrivee']) || !Dates::isDateValide($demande['depart'])) {
            return ['Date invalide (format AAAA-MM-JJ, date réelle)'];
        }

        $erreurs = [];
        if (!Dates::isPasDansLePasse($demande['arrivee'], $jour)) {
            $erreurs[] = "L'arrivée est dans le passé";
        }
        if (Dates::isDepartAvantArrivee($demande['arrivee'], $demande['depart']) || Dates::isMemeJour($demande['arrivee'], $demande['depart'])) {
            $erreurs[] = "Le départ doit être après l'arrivée";
        }
        if (!$s->checkDureeSejour($demande['arrivee'], $demande['depart'])) {
            $erreurs[] = 'Séjour de plus de 30 nuits';
        }
        if (!$s->hasAdultes($demande['adultes'])) {
            $erreurs[] = 'Il faut au moins un adulte';
        }
        if (!$s->checkCapacite($demande['id_bungalow'], $demande['adultes'], $demande['enfants'])) {
            $places = $demande['adultes'] + (int) ceil($demande['enfants'] / 2);
            $capacite = $this->bungalowModel->getCapaciteById($demande['id_bungalow']);
            $erreurs[] = "Capacité dépassée : $places places pour $capacite";
        }
        if ($erreurs) {
            return $erreurs;
        }

        if (!$s->checkSejourMin($demande['arrivee'], $demande['depart'])) {
            $erreurs[] = 'Séjour minimal : ' . $s->getSejourMinimal($demande['arrivee'], $demande['depart']) . ' nuits';
        }
        if ($this->reservationModel->compterConflits(Base::ouvrir(), $demande['id_bungalow'], $demande['arrivee'], $demande['depart']) > 0) {
            $erreurs[] = 'Bungalow occupé sur cette période';
        }
        return $erreurs;
    }

    /**
     * Lignes du devis pour la vue : 'lignes' (libellé, valeur) et 'detail' (nuit, prix).
     * Les montants sont des int (la vue les affiche en Ar) ; les autres valeurs sont des chaînes.
     * R10 : en cas d'égalité de pourcentage, la remise de longue durée est retenue.
     */
    private function lignesDevis(array $demande, string $jour): array
    {
        $t = $this->tarifService;
        $base = $this->bungalowModel->getPrixByBaseById($demande['id_bungalow']);
        $detail = [];
        foreach (Dates::nuits($demande['arrivee'], $demande['depart']) as $nuit) {
            $detail[] = [$nuit, $t->prixNuit($base, $nuit)];
        }

        $duree = (int) round($t->getReductionDuree($demande) * 100);
        $fidelite = (int) round($t->getReductionFidelite($demande, $jour) * 100);
        if ($duree === 0 && $fidelite === 0) {
            $typeRemise = 'Remise : aucune';
        } elseif ($duree >= $fidelite) {
            $typeRemise = "Remise : longue durée $duree %";
        } else {
            $typeRemise = "Remise : fidélité $fidelite %";
        }

        $net = $t->getNet($demande, $jour);
        $taxe = $t->getTaxe($demande);
        return [
            'lignes' => [
                ['Nuits', (string) count($detail)],
                ['Sous-total', $t->calculerPrixTotal($demande['id_bungalow'], $demande['arrivee'], $demande['depart'])],
                [$typeRemise, $t->getRemise($demande, $jour)],
                ['Net (hors taxe)', $net],
                ['Taxe de séjour (payée sur place)', $taxe],
                ['Total', $net + $taxe],
                ['Acompte à verser en ligne', $t->getAcompte($demande, $jour)],
            ],
            'detail' => $detail,
        ];
    }

    /**
     * Affiche la page. Variables transmises à la vue (toutes facultatives) :
     *   saisie    : tableau des champs du formulaire, pour les réafficher
     *   resultat  : ['erreurs' => [textes], 'lignes' => [[libellé, valeur], ...],
     *                'detail' => [[nuit, prix], ...], 'reservable' => true|false]
     *   message   : ['type' => 'ok' | 'erreur', 'texte' => '...']
     */
    private function page(array $extra = []): void
    {
        Flight::render('accueil', $extra + [
            'bungalows' => $this->bungalowModel->getAll(),
            'reservations' => $this->reservationModel->getAllAvecBungalow(),
            'jour' => $this->jour(),
            'saisie' => [],
            'resultat' => null,
            'message' => null,
        ]);
    }

    /** Lit les champs du formulaire de demande de séjour. */
    private function demande(): array
    {
        $d = Flight::request()->data;
        return [
            'id_bungalow' => (int) $d->id_bungalow,
            'nom_client' => trim((string) $d->nom_client),
            'email' => trim((string) $d->email),
            'arrivee' => (string) $d->arrivee,
            'depart' => (string) $d->depart,
            'adultes' => (int) $d->adultes,
            'enfants' => (int) $d->enfants,
        ];
    }

    /** Date du jour du formulaire (simulation). Par défaut : la vraie date du jour. */
    private function jour(): string
    {
        $jour = (string) (Flight::request()->data->jour ?: Flight::request()->query->jour);
        return $jour !== '' ? $jour : date('Y-m-d');
    }

    private function erreur(string $texte): array
    {
        return ['type' => 'erreur', 'texte' => $texte];
    }

    private static function ariary(int $n): string
    {
        return number_format($n, 0, ',', ' ') . ' Ar';
    }
}
