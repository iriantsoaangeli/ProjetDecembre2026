<?php

namespace Bungalows\service;

class ReservationService
{

    private \Bungalows\model\Reservation $reservationModel;
    public function __construct(\Bungalows\model\Reservation $reservationModel)
    {
        $this->reservationModel = $reservationModel;
    }
    function checkSuperposition(array $r1, array $r2): void {}

    function checkSuperpositionById(int $r1, int $r2): void
    {
        $array1 = $this->reservationModel->getById($r1);
        $array2 = $this->reservationModel->getById($r2);
        $this->checkSuperposition($array1,$array2);
    }
}
