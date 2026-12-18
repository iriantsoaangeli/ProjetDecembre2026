<?php

namespace Bungalows\test;

use \Bungalows\service\ReservationService;
use \Bungalows\service\TarifService;

class ReservationTest
{
    private ReservationService $reservationService;
    private TarifService $tarifService;
    private \Bungalows\model\Reservation $reservationModel;
    public function __construct()
    {
        $this->reservationModel = new \Bungalows\model\Reservation();
        $bungalowModel = new \Bungalows\model\Bungalow();
        $this->reservationService = new ReservationService($this->reservationModel, $bungalowModel);
        $this->tarifService = new TarifService($this->reservationModel, $bungalowModel, new \Bungalows\model\MajorationJour());
    }
    /** Une ligne de `reservation` telle que la renvoie fetch() en FETCH_ASSOC (copie de la 1re ligne de seed.sql). */
    function getDataSet(): array
    {
        return [
            'id' => 1,
            'id_bungalow' => 1,
            'arrivee' => '2026-03-02',
            'depart' => '2026-03-05'
        ];
    }

    public function testChevauchement(array $r1, array $r2): void
    {
        $this->reservationService->checkSuperposition($r1, $r2);
    }

    /** Taux de remise de longue durée (R8) de la réservation, ex. 0.10 pour 10 %. */
    public function testReductionDuree(array $reservation): int|float
    {
        return $this->tarifService->getReductionDuree($reservation);
    }

    /** Taux de remise de fidélité (R9) du client, ex. 0.05 pour 5 %. Lit la base. */
    public function testReductionFidelite(array $reservation): int|float
    {
        return $this->tarifService->getReductionFidelite($reservation);
    }

    /** Taux de remise retenu (R10) : la plus forte des deux. Lit la base. */
    public function testTotalReduction(array $reservation): int|float
    {
        return $this->tarifService->getTotalReduction($reservation);
    }

    /** Taxe de séjour (R11) en ariary. */
    public function testTaxe(array $reservation): int
    {
        return $this->tarifService->getTaxe($reservation);
    }

    /** Remise en ariary (R10). Lit la base. */
    public function testRemise(array $reservation): int
    {
        return $this->tarifService->getRemise($reservation);
    }

    /** Net = sous-total − remise, hors taxe. Lit la base. */
    public function testNet(array $reservation): int
    {
        return $this->tarifService->getNet($reservation);
    }

    /** Acompte payé en ligne (R12). Lit la base. */
    public function testAcompte(array $reservation, string $aujourdhui): int
    {
        return $this->tarifService->getAcompte($reservation, $aujourdhui);
    }
}
