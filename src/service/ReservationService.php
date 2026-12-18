<?php

namespace Bungalows\service;

use Bungalows\exceptions\ReservationException;
use Bungalows\model\Bungalow;
use Bungalows\model\Reservation;
use Bungalows\Dates;
use Bungalows\Base;
use PDO;

/**
 * Contrôles d'une demande de réservation : chevauchement (R2), capacité (R3),
 * durée et adulte (R4), séjour minimal (R7), et la réservation dans une transaction (R15).
 * Les prix sont dans TarifService, l'annulation dans AnnulationService.
 */
class ReservationService
{

    private Reservation $reservationModel;
    private Bungalow $bungalowModel;
    private TarifService $tarifService;
    public function __construct(Reservation $reservationModel, Bungalow $bungalowModel, TarifService $tarifService)
    {
        $this->reservationModel = $reservationModel;
        $this->bungalowModel = $bungalowModel;
        $this->tarifService = $tarifService;
    }
    /**
     * Lance une exception si r1 et r2 occupent le même bungalow pour au moins une nuit.
     * Le départ est exclu : arriver le jour où l'autre part n'est pas un chevauchement.
     * Les dates « AAAA-MM-JJ » se comparent correctement comme des chaînes.
     */
    public function checkSuperposition(array $r1, array $r2): void
    {
        if ($r1['id_bungalow'] !== $r2['id_bungalow']) {
            return;
        }
        if ($r1['arrivee'] < $r2['depart'] && $r2['arrivee'] < $r1['depart']) {
            throw new ReservationException(
                "La réservation {$r1['id']} chevauche la réservation {$r2['id']} sur le bungalow {$r1['id_bungalow']}"
            );
        }
    }

    public function checkSuperpositionById(int $r1, int $r2, ?PDO $db = null): void
    {
        $array1 = $this->reservationModel->getById($r1, $db);
        $array2 = $this->reservationModel->getById($r2, $db);
        $this->checkSuperposition($array1, $array2);
    }

    public function checkCapacite(int $idBungalow, int $adultes, int $enfants, ?PDO $db = null): bool
    {
        $capacite = $this->bungalowModel->getCapaciteById($idBungalow, $db);
        $places = $adultes + (int) ceil($enfants / 2);

        return $places <= $capacite;
    }

    public function hasAdultes(int $adultes): bool
    {
        return $adultes >= 1;
    }

    public function checkDureeSejour(string $arrivee, string $depart): bool
    {
        return Dates::ecartJours($arrivee, $depart) <= 30;
    }

    public function getSejourMinimal(string $arrivee, string $depart): int
    {
        $haute = false;
        foreach (Dates::nuits($arrivee, $depart) as $nuit) {
            $md = substr($nuit, 5);
            if ($md >= '12-24' || $md <= '01-01') {
                return 5;
            }
            if (TarifService::saisonPourcentage($nuit) === 150) {
                $haute = true;
            }
        }
        return $haute ? 3 : 1;
    }
    public function checkSejourMin(string $arrivee, string $depart): bool
    {
        return Dates::ecartJours($arrivee, $depart) >= $this->getSejourMinimal($arrivee, $depart);
    }
    /**
     * R15 : vérifie la disponibilité et enregistre dans la même transaction, verrouillée dès le début
     * (BEGIN IMMEDIATE) : deux clients simultanés ne peuvent pas obtenir le même bungalow.
     * $demande : id_bungalow, nom_client, email, arrivee, depart, adultes, enfants.
     * Renvoie l'id de la réservation ; lance ReservationException si le bungalow est occupé.
     * $db : connexion à utiliser (tests, concurrence.php) ; par défaut, la base de l'application.
     */
    public function reserver(array $demande, string $aujourdhui, ?PDO $db = null): int
    {
        $db = $db ?? Base::ouvrir();
        // Devis calculé sur la même base, avant le verrou : ce sont des lectures, inutile de bloquer les autres clients.
        $reservation = $demande + [
            'net' => $this->tarifService->getNet($demande, $aujourdhui, $db),
            'taxe' => $this->tarifService->getTaxe($demande),
            'verse' => $this->tarifService->getAcompte($demande, $aujourdhui, $db),
            'cree_le' => $aujourdhui,
        ];

        $db->exec('BEGIN IMMEDIATE');
        try {
            $conflits = $this->reservationModel->compterConflits($db, $demande['id_bungalow'], $demande['arrivee'], $demande['depart']);
            if ($conflits > 0) {
                throw new ReservationException('Bungalow occupé sur cette période');
            }
            $id = $this->reservationModel->inserer($db, $reservation);
            $db->exec('COMMIT');
            return $id;
        } catch (\Throwable $e) {
            // Toute sortie en erreur ferme la transaction, sinon le verrou bloque les clients suivants.
            $db->exec('ROLLBACK');
            throw $e;
        }
    }
}
