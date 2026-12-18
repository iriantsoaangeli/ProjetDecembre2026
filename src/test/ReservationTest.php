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
        $this->tarifService = new TarifService($this->reservationModel, $bungalowModel, new \Bungalows\model\MajorationJour());
        $this->reservationService = new ReservationService($this->reservationModel, $bungalowModel, $this->tarifService);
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
    public function testReductionFidelite(array $reservation, string $aujourdhui): int|float
    {
        return $this->tarifService->getReductionFidelite($reservation, $aujourdhui);
    }

    /** Taux de remise retenu (R10) : la plus forte des deux. Lit la base. */
    public function testTotalReduction(array $reservation, string $aujourdhui): int|float
    {
        return $this->tarifService->getTotalReduction($reservation, $aujourdhui);
    }

    /** Taxe de séjour (R11) en ariary. */
    public function testTaxe(array $reservation): int
    {
        return $this->tarifService->getTaxe($reservation);
    }

    /** Remise en ariary (R10). Lit la base. */
    public function testRemise(array $reservation, string $aujourdhui): int
    {
        return $this->tarifService->getRemise($reservation, $aujourdhui);
    }

    /** Net = sous-total − remise, hors taxe. Lit la base. */
    public function testNet(array $reservation, string $aujourdhui): int
    {
        return $this->tarifService->getNet($reservation, $aujourdhui);
    }

    /** Acompte payé en ligne (R12). Lit la base. */
    public function testAcompte(array $reservation, string $aujourdhui): int
    {
        return $this->tarifService->getAcompte($reservation, $aujourdhui);
    }

    /** Réservation (R15) sur la base $db : renvoie l'id créé, ou 'refus' si le bungalow est occupé. */
    public function testReserver(array $demande, string $aujourdhui, \PDO $db): int|string
    {
        try {
            return $this->reservationService->reserver($demande, $aujourdhui, $db);
        } catch (\Bungalows\exceptions\ReservationException $e) {
            return 'refus';
        }
    }
}
