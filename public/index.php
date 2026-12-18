<?php
declare(strict_types=1);

// Lancer : php -S localhost:8000 -t public   (depuis le dossier du projet)
require __DIR__ . '/../vendor/autoload.php';

use Bungalows\controller\ReservationController;
use Bungalows\model\Bungalow;
use Bungalows\model\MajorationJour;
use Bungalows\model\Reservation;
use Bungalows\service\AnnulationService;
use Bungalows\service\ReservationService;
use Bungalows\service\TarifService;

Flight::set('flight.views.path', __DIR__ . '/../app/views');

$reservationModel = new Reservation();
$bungalowModel = new Bungalow();
$tarifService = new TarifService($reservationModel, $bungalowModel, new MajorationJour());
$controller = new ReservationController(
    $reservationModel,
    $bungalowModel,
    new ReservationService($reservationModel, $bungalowModel, $tarifService),
    $tarifService,
    new AnnulationService($reservationModel)
);

Flight::route('GET /', [$controller, 'accueil']);
Flight::route('POST /devis', [$controller, 'devis']);
Flight::route('POST /reserver', [$controller, 'reserver']);
Flight::route('POST /annuler/@id', [$controller, 'annuler']);

Flight::start();
