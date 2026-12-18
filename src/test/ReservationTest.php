<?php

namespace Bungalows\test;

use \Bungalows\service\ReservationService;
class ReservationTest {
    private ReservationService $reservationService;
    private \Bungalows\model\Reservation $reservationModel;
    public function __construct()
    {
        $this->reservationModel = new \Bungalows\model\Reservation();
        $this->reservationService = new ReservationService($this->reservationModel);
    }
    
}
