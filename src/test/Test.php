<!-- ICI ON RUN LE CODE DES CLASSES DE TEST  -->
<?php

require __DIR__ . '/../../vendor/autoload.php';

use Bungalows\test\ReservationTest;
use Bungalows\test\DatesTest;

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

/**
 * Cas de test pour les remises, repris des exemples du devis de l'énoncé (A à H).
 * Les séjours terminés sont lus dans data/bungalows.sqlite, à la date 'aujourdhui' du cas.
 * Taux attendus : 0, 0.05, 0.08, 0.10 ou 0.15.
 */
$testReductions = [
    'A : 3 nuits, inconnu' => [
        'reservation' => ['email' => 'inconnu@exemple.mg', 'arrivee' => '2027-02-04', 'depart' => '2027-02-07'],
        'aujourdhui' => '2026-12-18',
        'duree_attendu' => 0, 'fidelite_attendu' => 0, 'total_attendu' => 0,
    ],
    'B : 7 nuits, inconnu' => [
        'reservation' => ['email' => 'inconnu@exemple.mg', 'arrivee' => '2027-02-08', 'depart' => '2027-02-15'],
        'aujourdhui' => '2026-12-18',
        'duree_attendu' => 0.10, 'fidelite_attendu' => 0, 'total_attendu' => 0.10,
    ],
    'C : 7 nuits, Faly (durée l\'emporte)' => [
        'reservation' => ['email' => 'faly@exemple.mg', 'arrivee' => '2027-02-08', 'depart' => '2027-02-15'],
        'aujourdhui' => '2026-12-18',
        'duree_attendu' => 0.10, 'fidelite_attendu' => 0.08, 'total_attendu' => 0.10,
    ],
    'D : 5 nuits, Faly' => [
        'reservation' => ['email' => 'faly@exemple.mg', 'arrivee' => '2027-02-08', 'depart' => '2027-02-13'],
        'aujourdhui' => '2026-12-18',
        'duree_attendu' => 0, 'fidelite_attendu' => 0.08, 'total_attendu' => 0.08,
    ],
    'D2 : 5 nuits, Rakoto' => [
        'reservation' => ['email' => 'rakoto@exemple.mg', 'arrivee' => '2027-02-08', 'depart' => '2027-02-13'],
        'aujourdhui' => '2026-12-18',
        'duree_attendu' => 0, 'fidelite_attendu' => 0.05, 'total_attendu' => 0.05,
    ],
    'E : 5 nuits en juillet, Faly (haute saison)' => [
        'reservation' => ['email' => 'faly@exemple.mg', 'arrivee' => '2027-07-13', 'depart' => '2027-07-18'],
        'aujourdhui' => '2026-12-18',
        'duree_attendu' => 0, 'fidelite_attendu' => 0, 'total_attendu' => 0,
    ],
    'D2 en juillet : Rakoto (haute saison)' => [
        'reservation' => ['email' => 'rakoto@exemple.mg', 'arrivee' => '2027-07-13', 'depart' => '2027-07-18'],
        'aujourdhui' => '2026-12-18',
        'duree_attendu' => 0, 'fidelite_attendu' => 0, 'total_attendu' => 0,
    ],
    'F : 14 nuits, inconnu' => [
        'reservation' => ['email' => 'inconnu@exemple.mg', 'arrivee' => '2027-03-01', 'depart' => '2027-03-15'],
        'aujourdhui' => '2026-12-18',
        'duree_attendu' => 0.15, 'fidelite_attendu' => 0, 'total_attendu' => 0.15,
    ],
    'H : 6 nuits à Noël, inconnu' => [
        'reservation' => ['email' => 'inconnu@exemple.mg', 'arrivee' => '2027-12-28', 'depart' => '2028-01-03'],
        'aujourdhui' => '2026-12-18',
        'duree_attendu' => 0, 'fidelite_attendu' => 0, 'total_attendu' => 0,
    ],
    'D2 au 1er janvier 2026 : Rakoto sans séjour terminé' => [
        'reservation' => ['email' => 'rakoto@exemple.mg', 'arrivee' => '2027-02-08', 'depart' => '2027-02-13'],
        'aujourdhui' => '2026-01-01',
        'duree_attendu' => 0, 'fidelite_attendu' => 0, 'total_attendu' => 0,
    ],
];

/*
 * Chaque test renvoie ['titre' => ..., 'colonnes' => [...], 'lignes' => [[...], ...]].
 * La première case de chaque ligne vaut 'OK' ou 'ECHEC'.
 * Les taux sont comparés avec == et non === : 0 (int) et 0.0 (float) doivent être égaux.
 */

function testChevauvement($testData): array
{
    $tester = new ReservationTest();
    $lignes = [];
    foreach ($testData as $nom => $data) {
        try {
            $tester->testChevauchement($data['r1'], $data['r2']);
            $obtenu = false;
        } catch (\Exception $e) {
            $obtenu = true;
        }
        $lignes[] = [
            $obtenu === $data['chevauchable'] ? 'OK' : 'ECHEC', $nom,
            $data['r1']['arrivee'] . ' → ' . $data['r1']['depart'],
            $data['r2']['arrivee'] . ' → ' . $data['r2']['depart'],
            var_export($data['chevauchable'], true), var_export($obtenu, true),
        ];
    }
    return ['titre' => 'Chevauchement', 'colonnes' => ['Résultat', 'Cas', 'r1', 'r2', 'Attendu', 'Obtenu'], 'lignes' => $lignes];
}

function testReductionDuree($testData): array
{
    $tester = new ReservationTest();
    $lignes = [];
    foreach ($testData as $nom => $data) {
        $obtenu = $tester->testReductionDuree($data['r1']);
        $lignes[] = [
            $obtenu == $data['reduction_duree_attendu'] ? 'OK' : 'ECHEC', $nom,
            $data['r1']['arrivee'] . ' → ' . $data['r1']['depart'],
            $data['reduction_duree_attendu'], $obtenu,
        ];
    }
    return ['titre' => 'Remise de durée (R8)', 'colonnes' => ['Résultat', 'Cas', 'Séjour', 'Attendu', 'Obtenu'], 'lignes' => $lignes];
}

function testReductionFidelite($testData): array
{
    $tester = new ReservationTest();
    $lignes = [];
    foreach ($testData as $nom => $data) {
        $obtenu = $tester->testReductionFidelite($data['reservation'], $data['aujourdhui']);
        $lignes[] = [
            $obtenu == $data['fidelite_attendu'] ? 'OK' : 'ECHEC', $nom,
            $data['reservation']['email'],
            $data['reservation']['arrivee'] . ' → ' . $data['reservation']['depart'], $data['aujourdhui'],
            $data['fidelite_attendu'], $obtenu,
        ];
    }
    return ['titre' => 'Remise de fidélité (R9)', 'colonnes' => ['Résultat', 'Cas', 'Client', 'Séjour', 'Date du jour', 'Attendu', 'Obtenu'], 'lignes' => $lignes];
}

function testTotalReduction($testData): array
{
    $tester = new ReservationTest();
    $lignes = [];
    foreach ($testData as $nom => $data) {
        $obtenu = $tester->testTotalReduction($data['reservation'], $data['aujourdhui']);
        $lignes[] = [
            $obtenu == $data['total_attendu'] ? 'OK' : 'ECHEC', $nom,
            $data['reservation']['email'],
            $data['reservation']['arrivee'] . ' → ' . $data['reservation']['depart'], $data['aujourdhui'],
            $data['total_attendu'], $obtenu,
        ];
    }
    return ['titre' => 'Remise retenue (R10)', 'colonnes' => ['Résultat', 'Cas', 'Client', 'Séjour', 'Date du jour', 'Attendu', 'Obtenu'], 'lignes' => $lignes];
}

/**
 * Écrit tous les résultats en tableaux Markdown dans $fichier.
 * Dans le terminal, n'affiche que les tests qui ont des échecs : « x/z passés » et les lignes en échec.
 */
function rapporter(array $resultats, string $fichier): void
{
    $md = "# Résultats des tests\n\nLancés le " . date('Y-m-d H:i') . "\n";
    foreach ($resultats as $test) {
        $total = count($test['lignes']);
        $echecs = array_filter($test['lignes'], fn($ligne) => $ligne[0] !== 'OK');
        $passes = $total - count($echecs);

        $md .= "\n## {$test['titre']} : $passes/$total passés\n\n";
        $md .= '| ' . implode(' | ', $test['colonnes']) . " |\n";
        $md .= '|' . str_repeat('---|', count($test['colonnes'])) . "\n";
        foreach ($test['lignes'] as $ligne) {
            $md .= '| ' . implode(' | ', $ligne) . " |\n";
        }

        if ($echecs) {
            echo "{$test['titre']} : $passes/$total passés\n";
            foreach ($echecs as $ligne) {
                echo '  ' . implode(', ', $ligne) . "\n";
            }
        }
    }
    file_put_contents($fichier, $md);
}

/**
 * Haute saison (R5), bornes incluses : 15 juillet → 15 septembre, 15 décembre → 5 janvier.
 * Chaque borne est testée avec le jour d'avant ou d'après.
 */
$testDatesChaudes = [
    '2027-07-14' => false, '2027-07-15' => true, '2027-08-01' => true,
    '2027-09-15' => true, '2027-09-16' => false,
    '2027-12-14' => false, '2027-12-15' => true, '2027-12-31' => true,
    '2028-01-01' => true, '2028-01-05' => true, '2028-01-06' => false,
    '2027-03-10' => false, '2027-05-01' => false,
];

/**
 * Séjours : au moins une nuit en haute saison ? Le départ n'est pas une nuit.
 * Les séjours terminés des clients du seed sont inclus, car R9 boucle dessus.
 */
$testSejoursChauds = [
    'A : 4 → 7 février 2027' => ['debut' => '2027-02-04', 'fin' => '2027-02-07', 'attendu' => false],
    'E : 13 → 18 juillet 2027' => ['debut' => '2027-07-13', 'fin' => '2027-07-18', 'attendu' => true],
    'départ le 15 juillet (nuit du 15 exclue)' => ['debut' => '2027-07-12', 'fin' => '2027-07-15', 'attendu' => false],
    'arrivée le 15 septembre' => ['debut' => '2027-09-15', 'fin' => '2027-09-18', 'attendu' => true],
    'arrivée le 16 septembre' => ['debut' => '2027-09-16', 'fin' => '2027-09-19', 'attendu' => false],
    'H : 28 décembre → 3 janvier' => ['debut' => '2027-12-28', 'fin' => '2028-01-03', 'attendu' => true],
    'Faly : 5 → 9 août 2025' => ['debut' => '2025-08-05', 'fin' => '2025-08-09', 'attendu' => true],
    'Faly : 7 → 10 septembre 2026' => ['debut' => '2026-09-07', 'fin' => '2026-09-10', 'attendu' => true],
    'Faly : 3 → 6 novembre 2025' => ['debut' => '2025-11-03', 'fin' => '2025-11-06', 'attendu' => false],
    'Rakoto : 2 → 5 mars 2026' => ['debut' => '2026-03-02', 'fin' => '2026-03-05', 'attendu' => false],
    'Rakoto : 10 → 13 juin 2026' => ['debut' => '2026-06-10', 'fin' => '2026-06-13', 'attendu' => false],
];

function testIsDateChaude($testData): array
{
    $tester = new DatesTest();
    $lignes = [];
    foreach ($testData as $date => $attendu) {
        $obtenu = $tester->testIsDateChaude($date);
        $lignes[] = [$obtenu === $attendu ? 'OK' : 'ECHEC', $date, var_export($attendu, true), var_export($obtenu, true)];
    }
    return ['titre' => 'Nuit en haute saison (isDateChaude)', 'colonnes' => ['Résultat', 'Nuit', 'Attendu', 'Obtenu'], 'lignes' => $lignes];
}

function testIsDateChaudeArray($testData): array
{
    $tester = new DatesTest();
    $lignes = [];
    foreach ($testData as $nom => $data) {
        $obtenu = $tester->testIsDateChaudeArray($data['debut'], $data['fin']);
        $lignes[] = [
            $obtenu === $data['attendu'] ? 'OK' : 'ECHEC', $nom,
            $data['debut'] . ' → ' . $data['fin'],
            var_export($data['attendu'], true), var_export($obtenu, true),
        ];
    }
    return ['titre' => 'Séjour avec une nuit en haute saison (isDateChaudeArray)', 'colonnes' => ['Résultat', 'Cas', 'Séjour', 'Attendu', 'Obtenu'], 'lignes' => $lignes];
}

/**
 * Taxe de séjour (R11) : 2 000 Ar par adulte et par nuit, 7 premières nuits seulement, enfants exonérés.
 * A à H : exemples du devis de l'énoncé. Le nombre d'adultes de A, B, E et F n'y est pas écrit :
 * il est déduit de la taxe affichée.
 */
$testTaxes = [
    'A : 3 nuits, 2 adultes' => ['reservation' => ['arrivee' => '2027-02-04', 'depart' => '2027-02-07', 'adultes' => 2, 'enfants' => 0], 'attendu' => 12000],
    'B : 7 nuits, 2 adultes' => ['reservation' => ['arrivee' => '2027-02-08', 'depart' => '2027-02-15', 'adultes' => 2, 'enfants' => 0], 'attendu' => 28000],
    'D : 5 nuits, 3 adultes + 1 enfant' => ['reservation' => ['arrivee' => '2027-02-08', 'depart' => '2027-02-13', 'adultes' => 3, 'enfants' => 1], 'attendu' => 30000],
    'E : 5 nuits, 2 adultes' => ['reservation' => ['arrivee' => '2027-07-13', 'depart' => '2027-07-18', 'adultes' => 2, 'enfants' => 0], 'attendu' => 20000],
    'F : 14 nuits, 2 adultes (7 taxées)' => ['reservation' => ['arrivee' => '2027-03-01', 'depart' => '2027-03-15', 'adultes' => 2, 'enfants' => 0], 'attendu' => 28000],
    'H : 6 nuits, 2 adultes + 2 enfants' => ['reservation' => ['arrivee' => '2027-12-28', 'depart' => '2028-01-03', 'adultes' => 2, 'enfants' => 2], 'attendu' => 24000],
    '1 nuit, 1 adulte' => ['reservation' => ['arrivee' => '2027-03-01', 'depart' => '2027-03-02', 'adultes' => 1, 'enfants' => 0], 'attendu' => 2000],
    '8 nuits, 1 adulte (7 taxées)' => ['reservation' => ['arrivee' => '2027-03-01', 'depart' => '2027-03-09', 'adultes' => 1, 'enfants' => 0], 'attendu' => 14000],
    '3 nuits, 1 adulte + 3 enfants' => ['reservation' => ['arrivee' => '2027-03-01', 'depart' => '2027-03-04', 'adultes' => 1, 'enfants' => 3], 'attendu' => 6000],
];

function testTaxe($testData): array
{
    $tester = new ReservationTest();
    $lignes = [];
    foreach ($testData as $nom => $data) {
        $r = $data['reservation'];
        $obtenu = $tester->testTaxe($r);
        $lignes[] = [
            $obtenu === $data['attendu'] ? 'OK' : 'ECHEC', $nom,
            $r['arrivee'] . ' → ' . $r['depart'], $r['adultes'], $r['enfants'],
            $data['attendu'], $obtenu,
        ];
    }
    return ['titre' => 'Taxe de séjour (R11)', 'colonnes' => ['Résultat', 'Cas', 'Séjour', 'Adultes', 'Enfants', 'Attendu (Ar)', 'Obtenu (Ar)'], 'lignes' => $lignes];
}

/**
 * Remise, net et acompte (R10, R12) : exemples A à H du devis de l'énoncé.
 * Bungalows : 2 = Vanille, 3 = Baobab. Date du jour 2026-12-18, sauf G (2027-02-26).
 * Les deux derniers cas testent la limite des 7 jours avant l'arrivée.
 * Lit les prix, les majorations et les séjours terminés dans data/bungalows.sqlite.
 */
$testPrix = [
    'A : Vanille 3 nuits, inconnu' => ['reservation' => ['id_bungalow' => 2, 'email' => 'inconnu@exemple.mg', 'arrivee' => '2027-02-04', 'depart' => '2027-02-07'], 'aujourdhui' => '2026-12-18', 'remise' => 0, 'net' => 612000, 'acompte' => 184000],
    'B : Vanille 7 nuits, inconnu' => ['reservation' => ['id_bungalow' => 2, 'email' => 'inconnu@exemple.mg', 'arrivee' => '2027-02-08', 'depart' => '2027-02-15'], 'aujourdhui' => '2026-12-18', 'remise' => 133200, 'net' => 1198800, 'acompte' => 360000],
    'C : Vanille 7 nuits, Faly' => ['reservation' => ['id_bungalow' => 2, 'email' => 'faly@exemple.mg', 'arrivee' => '2027-02-08', 'depart' => '2027-02-15'], 'aujourdhui' => '2026-12-18', 'remise' => 133200, 'net' => 1198800, 'acompte' => 360000],
    'D : Vanille 5 nuits, Faly' => ['reservation' => ['id_bungalow' => 2, 'email' => 'faly@exemple.mg', 'arrivee' => '2027-02-08', 'depart' => '2027-02-13'], 'aujourdhui' => '2026-12-18', 'remise' => 74880, 'net' => 861120, 'acompte' => 259000],
    'D2 : Vanille 5 nuits, Rakoto' => ['reservation' => ['id_bungalow' => 2, 'email' => 'rakoto@exemple.mg', 'arrivee' => '2027-02-08', 'depart' => '2027-02-13'], 'aujourdhui' => '2026-12-18', 'remise' => 46800, 'net' => 889200, 'acompte' => 267000],
    'E : Vanille 5 nuits en juillet, Faly' => ['reservation' => ['id_bungalow' => 2, 'email' => 'faly@exemple.mg', 'arrivee' => '2027-07-13', 'depart' => '2027-07-18'], 'aujourdhui' => '2026-12-18', 'remise' => 0, 'net' => 1350000, 'acompte' => 405000],
    'F : Baobab 14 nuits, inconnu' => ['reservation' => ['id_bungalow' => 3, 'email' => 'inconnu@exemple.mg', 'arrivee' => '2027-03-01', 'depart' => '2027-03-15'], 'aujourdhui' => '2026-12-18', 'remise' => 555000, 'net' => 3145000, 'acompte' => 944000],
    'G : Baobab 10 nuits, arrivée dans 3 jours' => ['reservation' => ['id_bungalow' => 3, 'email' => 'inconnu@exemple.mg', 'arrivee' => '2027-03-01', 'depart' => '2027-03-11'], 'aujourdhui' => '2027-02-26', 'remise' => 260000, 'net' => 2340000, 'acompte' => 2340000],
    'H : Vanille 6 nuits à Noël, inconnu' => ['reservation' => ['id_bungalow' => 2, 'email' => 'inconnu@exemple.mg', 'arrivee' => '2027-12-28', 'depart' => '2028-01-03'], 'aujourdhui' => '2026-12-18', 'remise' => 0, 'net' => 1728000, 'acompte' => 519000],
    'A réservé 7 jours avant (30 %)' => ['reservation' => ['id_bungalow' => 2, 'email' => 'inconnu@exemple.mg', 'arrivee' => '2027-02-04', 'depart' => '2027-02-07'], 'aujourdhui' => '2027-01-28', 'remise' => 0, 'net' => 612000, 'acompte' => 184000],
    'A réservé 6 jours avant (net entier)' => ['reservation' => ['id_bungalow' => 2, 'email' => 'inconnu@exemple.mg', 'arrivee' => '2027-02-04', 'depart' => '2027-02-07'], 'aujourdhui' => '2027-01-29', 'remise' => 0, 'net' => 612000, 'acompte' => 612000],
];

function testRemise($testData): array
{
    $tester = new ReservationTest();
    $lignes = [];
    foreach ($testData as $cas => $data) {
        $r = $data['reservation'];
        $obtenu = $tester->testRemise($r, $data['aujourdhui']);
        $lignes[] = [
            $obtenu === $data['remise'] ? 'OK' : 'ECHEC', $cas, $r['email'],
            $r['arrivee'] . ' → ' . $r['depart'], $data['aujourdhui'],
            $data['remise'], $obtenu,
        ];
    }
    return ['titre' => 'Remise en ariary (R10)', 'colonnes' => ['Résultat', 'Cas', 'Client', 'Séjour', 'Date du jour', 'Attendu (Ar)', 'Obtenu (Ar)'], 'lignes' => $lignes];
}

function testNet($testData): array
{
    $tester = new ReservationTest();
    $lignes = [];
    foreach ($testData as $cas => $data) {
        $r = $data['reservation'];
        $obtenu = $tester->testNet($r, $data['aujourdhui']);
        $lignes[] = [
            $obtenu === $data['net'] ? 'OK' : 'ECHEC', $cas, $r['email'],
            $r['arrivee'] . ' → ' . $r['depart'], $data['aujourdhui'],
            $data['net'], $obtenu,
        ];
    }
    return ['titre' => 'Net (sous-total − remise)', 'colonnes' => ['Résultat', 'Cas', 'Client', 'Séjour', 'Date du jour', 'Attendu (Ar)', 'Obtenu (Ar)'], 'lignes' => $lignes];
}

function testAcompte($testData): array
{
    $tester = new ReservationTest();
    $lignes = [];
    foreach ($testData as $cas => $data) {
        $r = $data['reservation'];
        $obtenu = $tester->testAcompte($r, $data['aujourdhui']);
        $lignes[] = [
            $obtenu === $data['acompte'] ? 'OK' : 'ECHEC', $cas, $r['email'],
            $r['arrivee'] . ' → ' . $r['depart'], $data['aujourdhui'],
            $data['acompte'], $obtenu,
        ];
    }
    return ['titre' => 'Acompte (R12)', 'colonnes' => ['Résultat', 'Cas', 'Client', 'Séjour', 'Date du jour', 'Attendu (Ar)', 'Obtenu (Ar)'], 'lignes' => $lignes];
}

/**
 * Réservation (R15) : jeux d'essai de disponibilité du niveau 1 et de réservation du niveau 3.
 * Les cas s'enchaînent sur la même base : le dernier réserve un séjour déjà pris par l'avant-dernier.
 * Bungalows : 1 = Ylang, 2 = Vanille. Date du jour 2026-12-18.
 * 'attendu' : 'refus', ou les montants enregistrés [net, taxe, verse] (null = accepté, montants non vérifiés).
 */
$testReservations = [
    'Ylang 14 → 16 janvier : séjour de Rasoa' => ['demande' => ['id_bungalow' => 1, 'arrivee' => '2027-01-14', 'depart' => '2027-01-16'], 'attendu' => 'refus'],
    'Ylang 13 → 15 janvier : une nuit en commun' => ['demande' => ['id_bungalow' => 1, 'arrivee' => '2027-01-13', 'depart' => '2027-01-15'], 'attendu' => 'refus'],
    'Ylang 12 → 16 janvier' => ['demande' => ['id_bungalow' => 1, 'arrivee' => '2027-01-12', 'depart' => '2027-01-16'], 'attendu' => 'refus'],
    'Ylang 16 → 18 janvier : arrivée le jour d\'un départ' => ['demande' => ['id_bungalow' => 1, 'arrivee' => '2027-01-16', 'depart' => '2027-01-18'], 'attendu' => null],
    'Vanille 2 → 4 mars : fermeture' => ['demande' => ['id_bungalow' => 2, 'arrivee' => '2027-03-02', 'depart' => '2027-03-04'], 'attendu' => 'refus'],
    'Vanille 27 février → 1er mars : départ le jour de la fermeture' => ['demande' => ['id_bungalow' => 2, 'arrivee' => '2027-02-27', 'depart' => '2027-03-01'], 'attendu' => null],
    'Vanille 8 → 10 mars : arrivée le jour de la réouverture' => ['demande' => ['id_bungalow' => 2, 'arrivee' => '2027-03-08', 'depart' => '2027-03-10'], 'attendu' => null],
    'Vanille 10 → 15 août, inconnu' => ['demande' => ['id_bungalow' => 2, 'arrivee' => '2027-08-10', 'depart' => '2027-08-15'], 'attendu' => [1458000, 20000, 438000]],
    'Vanille 10 → 15 août, une 2e fois' => ['demande' => ['id_bungalow' => 2, 'arrivee' => '2027-08-10', 'depart' => '2027-08-15'], 'attendu' => 'refus'],
];

function testReserver($testData): array
{
    $tester = new ReservationTest();
    // Base neuve en mémoire : les tests n'écrivent jamais dans data/bungalows.sqlite.
    $db = \Bungalows\Base::enMemoire();
    $db->exec(file_get_contents(__DIR__ . '/../../seed.sql'));
    $client = ['nom_client' => 'Client Test', 'email' => 'inconnu@exemple.mg', 'adultes' => 2, 'enfants' => 0];

    $lignes = [];
    foreach ($testData as $cas => $data) {
        $d = $data['demande'] + $client;
        $obtenu = $tester->testReserver($d, '2026-12-18', $db);
        if ($obtenu !== 'refus') {
            $ligne = (new \Bungalows\model\Reservation())->getById($obtenu, $db);
            $obtenu = [$ligne['net'], $ligne['taxe'], $ligne['verse']];
        }
        $ok = $data['attendu'] === null ? $obtenu !== 'refus' : $obtenu === $data['attendu'];
        $affiche = fn($v) => $v === null ? 'accepté' : (is_array($v) ? 'net ' . implode(', taxe ', array_slice($v, 0, 2)) . ', versé ' . $v[2] : $v);
        $lignes[] = [
            $ok ? 'OK' : 'ECHEC', $cas, $d['arrivee'] . ' → ' . $d['depart'],
            $affiche($data['attendu']), $obtenu === 'refus' ? 'refus' : $affiche($obtenu),
        ];
    }
    return ['titre' => 'Réservation (R15)', 'colonnes' => ['Résultat', 'Cas', 'Séjour', 'Attendu', 'Obtenu'], 'lignes' => $lignes];
}

rapporter([
    testChevauvement($testChevauchement),
    testReductionDuree($testChevauchement),
    testReductionFidelite($testReductions),
    testTotalReduction($testReductions),
    testIsDateChaude($testDatesChaudes),
    testIsDateChaudeArray($testSejoursChauds),
    testTaxe($testTaxes),
    testRemise($testPrix),
    testNet($testPrix),
    testAcompte($testPrix),
    testReserver($testReservations),
], __DIR__ . '/resultats.md');
