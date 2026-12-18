<!-- ICI ON RUN LE CODE DES CLASSES DE TEST  -->
<?php

require __DIR__ . '/../../vendor/autoload.php';

use Bungalows\test\ReservationTest;

/**
 * Cas de test pour la superposition de deux réservations.
 * Le départ est exclu (dernière nuit = depart - 1) : un départ le jour d'une arrivée ne chevauche pas.
 * 'chevauchable' = true si les deux réservations se chevauchent.
 * 'reduction_duree_attendu' = taux de remise de longue durée (R8) de r1 : 0, 0.10 ou 0.15.
 */
$testChevauchement = [
    'meme dates' => [
        'r1' => ['id' => 1, 'id_bungalow' => 1, 'arrivee' => '2026-03-02', 'depart' => '2026-03-05'],
        'r2' => ['id' => 2, 'id_bungalow' => 1, 'arrivee' => '2026-03-02', 'depart' => '2026-03-05'],
        'chevauchable' => true,
        'reduction_duree_attendu' => 0,
    ],
    'r2 commence pendant r1' => [
        'r1' => ['id' => 1, 'id_bungalow' => 1, 'arrivee' => '2026-03-02', 'depart' => '2026-03-05'],
        'r2' => ['id' => 2, 'id_bungalow' => 1, 'arrivee' => '2026-03-04', 'depart' => '2026-03-07'],
        'chevauchable' => true,
        'reduction_duree_attendu' => 0,
    ],
    'r2 finit pendant r1' => [
        'r1' => ['id' => 1, 'id_bungalow' => 1, 'arrivee' => '2026-03-02', 'depart' => '2026-03-05'],
        'r2' => ['id' => 2, 'id_bungalow' => 1, 'arrivee' => '2026-02-28', 'depart' => '2026-03-03'],
        'chevauchable' => true,
        'reduction_duree_attendu' => 0,
    ],
    'r2 contenue dans r1' => [
        'r1' => ['id' => 1, 'id_bungalow' => 1, 'arrivee' => '2026-03-02', 'depart' => '2026-03-10'],
        'r2' => ['id' => 2, 'id_bungalow' => 1, 'arrivee' => '2026-03-04', 'depart' => '2026-03-06'],
        'chevauchable' => true,
        'reduction_duree_attendu' => 0.10,
    ],
    'r2 contient r1' => [
        'r1' => ['id' => 1, 'id_bungalow' => 1, 'arrivee' => '2026-03-04', 'depart' => '2026-03-06'],
        'r2' => ['id' => 2, 'id_bungalow' => 1, 'arrivee' => '2026-03-02', 'depart' => '2026-03-10'],
        'chevauchable' => true,
        'reduction_duree_attendu' => 0,
    ],
    'r2 arrive le jour du depart de r1' => [
        'r1' => ['id' => 1, 'id_bungalow' => 1, 'arrivee' => '2026-03-02', 'depart' => '2026-03-05'],
        'r2' => ['id' => 2, 'id_bungalow' => 1, 'arrivee' => '2026-03-05', 'depart' => '2026-03-08'],
        'chevauchable' => false,
        'reduction_duree_attendu' => 0,
    ],
    'r2 part le jour d\'arrivee de r1' => [
        'r1' => ['id' => 1, 'id_bungalow' => 1, 'arrivee' => '2026-03-05', 'depart' => '2026-03-08'],
        'r2' => ['id' => 2, 'id_bungalow' => 1, 'arrivee' => '2026-03-02', 'depart' => '2026-03-05'],
        'chevauchable' => false,
        'reduction_duree_attendu' => 0,
    ],
    'dates eloignees' => [
        'r1' => ['id' => 1, 'id_bungalow' => 1, 'arrivee' => '2026-03-02', 'depart' => '2026-03-05'],
        'r2' => ['id' => 2, 'id_bungalow' => 1, 'arrivee' => '2026-04-10', 'depart' => '2026-04-12'],
        'chevauchable' => false,
        'reduction_duree_attendu' => 0,
    ],
    'memes dates mais autre bungalow' => [
        'r1' => ['id' => 1, 'id_bungalow' => 1, 'arrivee' => '2026-03-02', 'depart' => '2026-03-05'],
        'r2' => ['id' => 2, 'id_bungalow' => 3, 'arrivee' => '2026-03-02', 'depart' => '2026-03-05'],
        'chevauchable' => false,
        'reduction_duree_attendu' => 0,
    ],
    'r1 de 6 nuits : pas de remise' => [
        'r1' => ['id' => 1, 'id_bungalow' => 1, 'arrivee' => '2026-03-01', 'depart' => '2026-03-07'],
        'r2' => ['id' => 2, 'id_bungalow' => 1, 'arrivee' => '2026-04-01', 'depart' => '2026-04-03'],
        'chevauchable' => false,
        'reduction_duree_attendu' => 0,
    ],
    'r1 de 7 nuits : 10 %' => [
        'r1' => ['id' => 1, 'id_bungalow' => 1, 'arrivee' => '2026-03-01', 'depart' => '2026-03-08'],
        'r2' => ['id' => 2, 'id_bungalow' => 1, 'arrivee' => '2026-04-01', 'depart' => '2026-04-03'],
        'chevauchable' => false,
        'reduction_duree_attendu' => 0.10,
    ],
    'r1 de 13 nuits : 10 %' => [
        'r1' => ['id' => 1, 'id_bungalow' => 1, 'arrivee' => '2026-03-01', 'depart' => '2026-03-14'],
        'r2' => ['id' => 2, 'id_bungalow' => 1, 'arrivee' => '2026-04-01', 'depart' => '2026-04-03'],
        'chevauchable' => false,
        'reduction_duree_attendu' => 0.10,
    ],
    'r1 de 14 nuits : 15 %' => [
        'r1' => ['id' => 1, 'id_bungalow' => 1, 'arrivee' => '2026-03-01', 'depart' => '2026-03-15'],
        'r2' => ['id' => 2, 'id_bungalow' => 1, 'arrivee' => '2026-04-01', 'depart' => '2026-04-03'],
        'chevauchable' => false,
        'reduction_duree_attendu' => 0.15,
    ],
    'r1 de 20 nuits chevauche r2 : 15 %' => [
        'r1' => ['id' => 1, 'id_bungalow' => 1, 'arrivee' => '2026-03-01', 'depart' => '2026-03-21'],
        'r2' => ['id' => 2, 'id_bungalow' => 1, 'arrivee' => '2026-03-10', 'depart' => '2026-03-12'],
        'chevauchable' => true,
        'reduction_duree_attendu' => 0.15,
    ],
];

function testChevauvement($testData)
{
    $tester = new ReservationTest();
    echo "resultat,r1_arrivee,r1_depart,r2_arrivee,r2_depart,chevauchable\n";
    foreach ($testData as $data) {
        try {
            $tester->testChevauchement($data['r1'], $data['r2']);
            $chevauchable = false;
        } catch (\Exception $e) {
            $chevauchable = true;
        }
        $ok = $chevauchable === $data['chevauchable'] ? 'OK' : 'ECHEC';
        echo $ok . ',' . $data['r1']['arrivee'] . ',' . $data['r1']['depart'] . ','
            . $data['r2']['arrivee'] . ',' . $data['r2']['depart'] . ','
            . var_export($chevauchable, true) . "\n";
    }
}

function testReductionDuree($testData)
{
    $tester = new ReservationTest();
    echo "resultat,arrivee,depart,reduction\n";
    foreach ($testData as $data) {
        $reduction = $tester->testReductionDuree($data['r1']);
        // == et non === : 0 (int) et 0.0 (float) doivent être égaux.
        $ok = $reduction == $data['reduction_duree_attendu'] ? 'OK' : 'ECHEC';
        echo $ok . ',' . $data['r1']['arrivee'] . ',' . $data['r1']['depart'] . ',' . $reduction . "\n";
    }
}

testChevauvement($testChevauchement);
echo "\n";
testReductionDuree($testChevauchement);
