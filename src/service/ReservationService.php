<?php

namespace Bungalows\service;

use Bungalows\exceptions\ReservationException;
use Bungalows\model\Bungalow;
use Bungalows\model\Reservation;
use Bungalows\Dates;

/**
 * Contrôles d'une demande de réservation : chevauchement (R2), capacité (R3),
 * durée et adulte (R4), séjour minimal (R7).
 * Les prix sont dans TarifService, l'annulation dans AnnulationService.
 */
class ReservationService
{

    private Reservation $reservationModel;
    private Bungalow $bungalowModel;
    public function __construct(Reservation $reservationModel, Bungalow $bungalowModel)
    {
        $this->reservationModel = $reservationModel;
        $this->bungalowModel = $bungalowModel;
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

    public function checkSuperpositionById(int $r1, int $r2): void
    {
        $array1 = $this->reservationModel->getById($r1);
        $array2 = $this->reservationModel->getById($r2);
        $this->checkSuperposition($array1, $array2);
    }

    public function checkCapacite(int $idBungalow, int $adultes, int $enfants): bool
    {
        $capacite = $this->bungalowModel->getCapaciteById(($idBungalow));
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
}
