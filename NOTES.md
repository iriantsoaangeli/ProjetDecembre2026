# Notes du binôme

**Binôme :** Randy LAM HINE YAN (A, ETU4101) et Angeli RAZAFINDRAVONONA (B, ETU3964)
**Groupe / classe :**

## Répartition du travail

| Niveau | Personne A (Randy) | Personne B (Angeli) |
|---|---|---|
| 1 | R1 (dates), R3 (capacité), R4 (durée, adulte), modèle Bungalow | R2 (chevauchement), modèle Reservation, exception, script de tests |
| 2 | R5 (saisons), R6 (week-end, prix des nuits), R7 (séjour minimal), table `majoration_jour` | R8 à R10 (remises), R11 (taxe), R12 (acompte), tests du niveau 2 |
| 3 | R13 (pénalité), R14 (haute saison), refus d'annulation, découpage en services | R15 (transaction), connexion partagée `$db` |

## Architecture choisie

Classes créées dans `src/` et rôle de chacune (une ligne par classe).

| Classe | Rôle |
|---|---|
| `Base` (fournie) | Ouvre la base SQLite (fichier ou mémoire). |
| `Dates` (fournie, complétée) | Outils de dates : lecture stricte, écart en jours, nuits d'un séjour, dates valides, haute saison. |
| `model\Bungalow` | Lecture des bungalows : capacité, prix de base. |
| `model\Reservation` | Lecture des réservations, séjours terminés d'un client (R9), annulation logique (`UPDATE`). |
| `model\MajorationJour` | Lecture de la majoration d'un jour de la semaine (table `majoration_jour`, R6). |
| `service\ReservationService` | Contrôles d'une demande : chevauchement (R2), capacité (R3), durée et adulte (R4), séjour minimal (R7). |
| `service\TarifService` | Prix : saison (R5), week-end et prix d'une nuit (R6), remises (R8 à R10), taxe (R11), acompte (R12). |
| `service\AnnulationService` | Pénalité (R13, R14), refus d'annulation, enregistrement de l'annulation. |
| `exceptions\ReservationException` | Erreur métier (chevauchement, refus d'annulation), avec un message lisible. |
| `test\ReservationTest`, `test\DatesTest`, `test/Test.php` | Jeux d'essai lancés en ligne de commande, résultats écrits dans `test/resultats.md`. |

Choix : les modèles ne font que des requêtes, les règles sont dans les services. Les services reçoivent les valeurs de la **demande** (dates, adultes, enfants), pas un id de réservation : la réservation n'existe pas encore au moment du contrôle. Les montants sont des entiers en ariary ; les arrondis se font avec `intdiv(... + diviseur / 2, diviseur)`, sans float.

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | R1 | 30 février 2027 | `createFromFormat` décale au 2 mars : on relit la date et on la compare au texte saisi | `isDateValide('2027-02-30')` → false |
| 2 | R2 | Arrivée le jour d'un départ | Pas de chevauchement : condition `a1 < d2 && a2 < d1` (inégalités strictes) | Tests chevauchement : 14/14 |
| 3 | R3 | 1 enfant seul | `ceil(1 / 2)` = 1 place, pas 0 | Ylang 2 adultes + 1 enfant → refus |
| 4 | R4 | Exactement 30 nuits | Accepté (« au plus 30 ») ; 31 nuits refusé | 10/02 → 12/03/2027 ok ; → 13/03 refus |
| 5 | R5 | Haute saison du 15/12 au 05/01 (change d'année) | Condition en « ou » sur « MM-JJ » : `>= '12-15' \|\| <= '01-05'` | 25/12 et 02/01 → 150 ; 06/01 → 100 |
| 6 | R7 | 20 → 23/12 : haute saison sans nuit de Noël | Minimum 3 nuits, pas 5 : séjour accepté | `checkSejourMin` → true |
| 7 | R13 | Annulation après l'arrivée (jours négatifs) | 100 % | `pourcentagePenalite(-1, false)` → 100 |
| 8 | R14 | 13 jours avant une arrivée en haute saison | Seuils doublés : 70 % et non 30 % | Vanille, annulation le 28/07/2027 → 1 020 600 |
| 9 | 2.4 | Annulation le jour du départ | Refus (séjour terminé) | Réservation 4 le 16/01/2027 → refus |

## Table de décision de l'annulation

Jours = date d'arrivée − date d'annulation. Seule la nuit d'arrivée décide de la saison (R14).

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| 28 ou plus | 0 % | 0 % |
| 14 à 27 | 0 % | 30 % |
| 7 à 13 | 30 % | 70 % |
| 4 à 6 | 70 % | 70 % |
| 2 ou 3 | 70 % | 100 % |
| 0 ou 1, ou arrivée dépassée (négatif) | 100 % | 100 % |

Code : `AnnulationService::pourcentagePenalite` teste les seuils 14 / 7 / 2, multipliés par 2 en haute saison.

## Réponses aux questions

1. `arrivée1 < départ2 ET arrivée2 < départ1`. Deux segments se touchent seulement si chacun commence avant la fin de l'autre ; les inégalités strictes excluent le cas « départ le jour J, arrivée le jour J ».
2. Le départ libère le bungalow le matin et la nouvelle arrivée se fait l'après-midi : la nuit du jour J n'appartient qu'au second séjour. Exemple : un client part le 16/01 à 10 h, le suivant arrive le 16/01 à 14 h, comme dans un hôtel.
3. Dans C, les deux remises s'appliquent (10 % de durée, 8 % de fidélité), mais on ne garde que la plus forte : la fidélité est **écartée** (non cumulable, R10). Dans E, une nuit est en haute saison, donc la fidélité **n'existe pas** (non applicable, R9) : elle n'entre même pas dans la comparaison.
4. La taxe ne compte que les 7 premières nuits : 2 adultes × 2 000 Ar × 7 nuits = 28 000 Ar, même pour un séjour de 14 nuits.
5. Seule la nuit d'arrivée décide de la saison (R14). Le 14/07 est en saison moyenne : seuils normaux, 13 jours est dans la tranche 7 à 13, donc 30 %. Le 15/07 est en haute saison : seuils doublés, 13 jours est dans la tranche 4 à 13, donc 70 %.
6. Un `DELETE` effacerait la trace de l'argent : la pénalité encaissée et le remboursement dû au client, ainsi que la date d'annulation. La gérante ne pourrait plus justifier ses comptes ni répondre à un client qui conteste.
7. Sans verrou : A vérifie (libre) → B vérifie (libre) → A insère → B insère → deux réservations sur les mêmes nuits. `BEGIN IMMEDIATE` prend le verrou d'écriture **dès le début** de la transaction : B ne peut pas commencer la sienne tant que A n'a pas fait `COMMIT`. B vérifie donc après l'insertion de A, voit le bungalow occupé et est refusé.

## Bogue le plus instructif

Symptôme : `checkCapacite` refusait tout, même 1 adulte seul ; `getCapaciteById` renvoyait toujours 0.
Cause : `$db->query('... WHERE id = :id', null, $id)` : le 3e argument de `PDO::query()` n'est pas une valeur de paramètre, `:id` restait vide et la requête ne trouvait aucune ligne, sans aucune erreur.
Correction : `prepare()` puis `execute([':id' => $id])` dans toutes les requêtes avec paramètre (commit `bb54462`).
Leçon : une requête qui ne renvoie « rien » n'est pas forcément juste ; tester sur la vraie base avec un id connu.
