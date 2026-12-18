<?php

namespace Bungalows\service;

use Bungalows\model\Bungalow;
use Bungalows\model\Reservation;
class ReservationService
{

    private Reservation $reservationModel;
    private Bungalow $bungalowModel;
    public function __construct(Reservation $reservationModel, Bungalow $bungalowModel)
    {
        $this->reservationModel = $reservationModel;
        $this->bungalowModel = $bungalowModel;
    }
    public function checkSuperposition(array $r1, array $r2): void
    {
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
        $places = $adultes + ceil($enfants/2);

        return $places <= $capacite;
    }
}
