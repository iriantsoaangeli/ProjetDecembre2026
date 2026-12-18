<?php

namespace Bungalows\service;

use Bungalows\model\Bungalow;
use Bungalows\model\MajorationJour;
use Bungalows\model\Reservation;
use Bungalows\Dates;
use PDO;

/**
 * Tarification (niveau 2) : prix des nuits (R5, R6), remises (R8 à R10), taxe (R11), acompte (R12).
 */
class TarifService
{
    private Reservation $reservationModel;
    private Bungalow $bungalowModel;
    private MajorationJour $majorationModel;

    public function __construct(Reservation $reservationModel, Bungalow $bungalowModel, MajorationJour $majorationModel)
    {
        $this->reservationModel = $reservationModel;
        $this->bungalowModel = $bungalowModel;
        $this->majorationModel = $majorationModel;
    }

    /** R5 : 150, 120 ou 100 selon la date de la nuit. Bornes incluses. */
    public static function saisonPourcentage(string $nuit): int
    {
        $md = substr($nuit, 5);
        //haute 15/07 → 15/09, et 15/12 → 05/01 (passe d'une année à l'autre)
        if (($md >= '07-15' && $md <= '09-15') || $md >= '12-15' || $md <= '01-05') {
            return 150;
        }
        //moyenne 01/05 → 14/07, et 16/09 → 30/11
        if (($md >= '05-01' && $md <= '07-14') || ($md >= '09-16' && $md <= '11-30')) {
            return 120;
        }
        // tout le reste
        return 100;
    }

    /** R6 : majoration du jour de la nuit, lue dans la table majoration_jour. */
    public function weekEndPourcentage(string $nuit, ?PDO $db = null): int
    {
        $jour = (int) date('N', strtotime($nuit));
        return $this->majorationModel->getMajorationByJour($jour, $db);
    }

    public function prixNuit(int $base, string $nuit, ?PDO $db = null): int
    {
        $brut = $base * self::saisonPourcentage($nuit) * $this->weekEndPourcentage($nuit, $db);
        return intdiv($brut + 5000, 10000); // diviser par 10000 et arrondir 0,5 plus haut
    }

    /** Sous-total : somme des prix des nuits, sans remise ni taxe. */
    public function calculerPrixTotal(int $idBungalow, string $arrivee, string $depart, ?PDO $db = null): int
    {
        $base = $this->bungalowModel->getPrixByBaseById($idBungalow, $db);
        $prixTotal = 0;
        foreach (Dates::nuits($arrivee, $depart) as $nuit) {
            $prixTotal += $this->prixNuit($base, $nuit, $db);
        }
        return $prixTotal;
    }

    public function getReductionDuree(array $reservation)
    {
        $intervalles = Dates::ecartJours($reservation['arrivee'], $reservation['depart']);
        if ($intervalles >= 7 && $intervalles < 14)
            return 0.10;
        if ($intervalles >= 14)
            return 0.15;
        return 0;
    }

    /**
     * R9 : 5 % à partir de 2 séjours terminés, 8 % à partir de 5.
     * Pas de remise si une nuit du séjour DEMANDÉ est en haute saison ;
     * les anciens séjours servent seulement à compter.
     * $aujourdhui (« AAAA-MM-JJ ») : date du jour, en paramètre pour pouvoir la simuler.
     */
    public function getReductionFidelite(array $reservation, string $aujourdhui, ?PDO $db = null)
    {
        if (Dates::isDateChaudeArray($reservation['arrivee'], $reservation['depart'])) {
            return 0;
        }
        $sejours = $this->reservationModel->getSejourByEmail($reservation['email'], $aujourdhui, $db);
        // Le plus grand seuil d'abord : sinon 5 séjours tomberaient dans « >= 2 ».
        if (count($sejours) >= 5)
            return 0.08;
        if (count($sejours) >= 2)
            return 0.05;
        return 0;
    }

    public function getTotalReduction(array $reservation, string $aujourdhui, ?PDO $db = null)
    {
        $reduction = [];
        $reduction[] = $this->getReductionDuree($reservation);
        $reduction[] = $this->getReductionFidelite($reservation, $aujourdhui, $db);
        $final = $reduction[1];
        foreach ($reduction as $key => $val) {
            if ($val > $final)
                $final = $val;
        }
        return $final;
    }

    /**
     * R10 : remise en ariary = sous_total × pourcentage / 100, arrondie à l'ariary le plus proche (0,5 vers le haut).
     * Le taux (ex. 0.10) est ramené en pourcentage entier pour calculer sans erreur d'arrondi des floats.
     */
    public function getRemise(array $reservation, string $aujourdhui, ?PDO $db = null): int
    {
        $sousTotal = $this->calculerPrixTotal($reservation['id_bungalow'], $reservation['arrivee'], $reservation['depart'], $db);
        $pourcentage = (int) round($this->getTotalReduction($reservation, $aujourdhui, $db) * 100);
        return intdiv($sousTotal * $pourcentage + 50, 100);
    }

    /** Net = sous-total (somme des nuits) − remise, hors taxe. */
    public function getNet(array $reservation, string $aujourdhui, ?PDO $db = null): int
    {
        $sousTotal = $this->calculerPrixTotal($reservation['id_bungalow'], $reservation['arrivee'], $reservation['depart'], $db);
        return $sousTotal - $this->getRemise($reservation, $aujourdhui, $db);
    }

    /**
     * R11 : taxe de séjour, 2 000 Ar par adulte et par nuit, sur les 7 premières nuits.
     * Les enfants ne paient pas. La taxe n'est jamais remisée.
     */
    public function getTaxe(array $reservation): int
    {
        $nuits = Dates::ecartJours($reservation['arrivee'], $reservation['depart']);
        $nuitsTaxees = min($nuits, 7);
        $taxeParAdulte = 2000 * $nuitsTaxees;
        return $taxeParAdulte * $reservation['adultes'];
    }

    /**
     * R12 : acompte payé en ligne = 30 % du net, arrondi au millier d'ariary supérieur, sans dépasser le net.
     * Si l'arrivée est dans moins de 7 jours après $aujourdhui, le net entier est exigé.
     * $aujourdhui (« AAAA-MM-JJ ») est un paramètre pour pouvoir simuler la date du jour.
     */
    public function getAcompte(array $reservation, string $aujourdhui, ?PDO $db = null): int
    {
        $net = $this->getNet($reservation, $aujourdhui, $db);
        if (Dates::ecartJours($aujourdhui, $reservation['arrivee']) < 7) {
            return $net;
        }
        $trentePourcent = $net * 30 / 100;
        // Arrondi au millier supérieur : 183 600 → 183,6 milliers → 184 milliers → 184 000.
        $acompte = (int) ceil($trentePourcent / 1000) * 1000;
        return min($acompte, $net);
    }

    /**
     * Devis affiché par la page : 'lignes' (libellé, valeur) et 'detail' (nuit, prix).
     * Les montants sont des int (la page les affiche en Ar) ; les autres valeurs sont des chaînes.
     * R10 : en cas d'égalité de pourcentage, la remise de longue durée est retenue.
     */
    public function devis(array $demande, string $aujourdhui, ?PDO $db = null): array
    {
        $base = $this->bungalowModel->getPrixByBaseById($demande['id_bungalow'], $db);
        $detail = [];
        foreach (Dates::nuits($demande['arrivee'], $demande['depart']) as $nuit) {
            $detail[] = [$nuit, $this->prixNuit($base, $nuit, $db)];
        }

        $duree = (int) round($this->getReductionDuree($demande) * 100);
        $fidelite = (int) round($this->getReductionFidelite($demande, $aujourdhui, $db) * 100);
        if ($duree === 0 && $fidelite === 0) {
            $typeRemise = 'Remise : aucune';
        } elseif ($duree >= $fidelite) {
            $typeRemise = "Remise : longue durée $duree %";
        } else {
            $typeRemise = "Remise : fidélité $fidelite %";
        }

        $net = $this->getNet($demande, $aujourdhui, $db);
        $taxe = $this->getTaxe($demande);

        return [
            'lignes' => [
                ['Nuits', (string) count($detail)],
                ['Sous-total', $this->calculerPrixTotal($demande['id_bungalow'], $demande['arrivee'], $demande['depart'], $db)],
                [$typeRemise, $this->getRemise($demande, $aujourdhui, $db)],
                ['Net (hors taxe)', $net],
                ['Taxe de séjour (payée sur place)', $taxe],
                ['Total', $net + $taxe],
                ['Acompte à verser en ligne', $this->getAcompte($demande, $aujourdhui, $db)],
            ],
            'detail' => $detail,
        ];
    }
}
