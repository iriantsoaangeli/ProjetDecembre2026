# Résultats des tests

Lancés le 2026-12-18 13:18

## Chevauchement : 14/14 passés

| Résultat | Cas | r1 | r2 | Attendu | Obtenu |
|---|---|---|---|---|---|
| OK | meme dates | 2026-03-02 → 2026-03-05 | 2026-03-02 → 2026-03-05 | true | true |
| OK | r2 commence pendant r1 | 2026-03-02 → 2026-03-05 | 2026-03-04 → 2026-03-07 | true | true |
| OK | r2 finit pendant r1 | 2026-03-02 → 2026-03-05 | 2026-02-28 → 2026-03-03 | true | true |
| OK | r2 contenue dans r1 | 2026-03-02 → 2026-03-10 | 2026-03-04 → 2026-03-06 | true | true |
| OK | r2 contient r1 | 2026-03-04 → 2026-03-06 | 2026-03-02 → 2026-03-10 | true | true |
| OK | r2 arrive le jour du depart de r1 | 2026-03-02 → 2026-03-05 | 2026-03-05 → 2026-03-08 | false | false |
| OK | r2 part le jour d'arrivee de r1 | 2026-03-05 → 2026-03-08 | 2026-03-02 → 2026-03-05 | false | false |
| OK | dates eloignees | 2026-03-02 → 2026-03-05 | 2026-04-10 → 2026-04-12 | false | false |
| OK | memes dates mais autre bungalow | 2026-03-02 → 2026-03-05 | 2026-03-02 → 2026-03-05 | false | false |
| OK | r1 de 6 nuits : pas de remise | 2026-03-01 → 2026-03-07 | 2026-04-01 → 2026-04-03 | false | false |
| OK | r1 de 7 nuits : 10 % | 2026-03-01 → 2026-03-08 | 2026-04-01 → 2026-04-03 | false | false |
| OK | r1 de 13 nuits : 10 % | 2026-03-01 → 2026-03-14 | 2026-04-01 → 2026-04-03 | false | false |
| OK | r1 de 14 nuits : 15 % | 2026-03-01 → 2026-03-15 | 2026-04-01 → 2026-04-03 | false | false |
| OK | r1 de 20 nuits chevauche r2 : 15 % | 2026-03-01 → 2026-03-21 | 2026-03-10 → 2026-03-12 | true | true |

## Remise de durée (R8) : 14/14 passés

| Résultat | Cas | Séjour | Attendu | Obtenu |
|---|---|---|---|---|
| OK | meme dates | 2026-03-02 → 2026-03-05 | 0 | 0 |
| OK | r2 commence pendant r1 | 2026-03-02 → 2026-03-05 | 0 | 0 |
| OK | r2 finit pendant r1 | 2026-03-02 → 2026-03-05 | 0 | 0 |
| OK | r2 contenue dans r1 | 2026-03-02 → 2026-03-10 | 0.1 | 0.1 |
| OK | r2 contient r1 | 2026-03-04 → 2026-03-06 | 0 | 0 |
| OK | r2 arrive le jour du depart de r1 | 2026-03-02 → 2026-03-05 | 0 | 0 |
| OK | r2 part le jour d'arrivee de r1 | 2026-03-05 → 2026-03-08 | 0 | 0 |
| OK | dates eloignees | 2026-03-02 → 2026-03-05 | 0 | 0 |
| OK | memes dates mais autre bungalow | 2026-03-02 → 2026-03-05 | 0 | 0 |
| OK | r1 de 6 nuits : pas de remise | 2026-03-01 → 2026-03-07 | 0 | 0 |
| OK | r1 de 7 nuits : 10 % | 2026-03-01 → 2026-03-08 | 0.1 | 0.1 |
| OK | r1 de 13 nuits : 10 % | 2026-03-01 → 2026-03-14 | 0.1 | 0.1 |
| OK | r1 de 14 nuits : 15 % | 2026-03-01 → 2026-03-15 | 0.15 | 0.15 |
| OK | r1 de 20 nuits chevauche r2 : 15 % | 2026-03-01 → 2026-03-21 | 0.15 | 0.15 |

## Remise de fidélité (R9) : 10/10 passés

| Résultat | Cas | Client | Séjour | Date du jour | Attendu | Obtenu |
|---|---|---|---|---|---|---|
| OK | A : 3 nuits, inconnu | inconnu@exemple.mg | 2027-02-04 → 2027-02-07 | 2026-12-18 | 0 | 0 |
| OK | B : 7 nuits, inconnu | inconnu@exemple.mg | 2027-02-08 → 2027-02-15 | 2026-12-18 | 0 | 0 |
| OK | C : 7 nuits, Faly (durée l'emporte) | faly@exemple.mg | 2027-02-08 → 2027-02-15 | 2026-12-18 | 0.08 | 0.08 |
| OK | D : 5 nuits, Faly | faly@exemple.mg | 2027-02-08 → 2027-02-13 | 2026-12-18 | 0.08 | 0.08 |
| OK | D2 : 5 nuits, Rakoto | rakoto@exemple.mg | 2027-02-08 → 2027-02-13 | 2026-12-18 | 0.05 | 0.05 |
| OK | E : 5 nuits en juillet, Faly (haute saison) | faly@exemple.mg | 2027-07-13 → 2027-07-18 | 2026-12-18 | 0 | 0 |
| OK | D2 en juillet : Rakoto (haute saison) | rakoto@exemple.mg | 2027-07-13 → 2027-07-18 | 2026-12-18 | 0 | 0 |
| OK | F : 14 nuits, inconnu | inconnu@exemple.mg | 2027-03-01 → 2027-03-15 | 2026-12-18 | 0 | 0 |
| OK | H : 6 nuits à Noël, inconnu | inconnu@exemple.mg | 2027-12-28 → 2028-01-03 | 2026-12-18 | 0 | 0 |
| OK | D2 au 1er janvier 2026 : Rakoto sans séjour terminé | rakoto@exemple.mg | 2027-02-08 → 2027-02-13 | 2026-01-01 | 0 | 0 |

## Remise retenue (R10) : 10/10 passés

| Résultat | Cas | Client | Séjour | Date du jour | Attendu | Obtenu |
|---|---|---|---|---|---|---|
| OK | A : 3 nuits, inconnu | inconnu@exemple.mg | 2027-02-04 → 2027-02-07 | 2026-12-18 | 0 | 0 |
| OK | B : 7 nuits, inconnu | inconnu@exemple.mg | 2027-02-08 → 2027-02-15 | 2026-12-18 | 0.1 | 0.1 |
| OK | C : 7 nuits, Faly (durée l'emporte) | faly@exemple.mg | 2027-02-08 → 2027-02-15 | 2026-12-18 | 0.1 | 0.1 |
| OK | D : 5 nuits, Faly | faly@exemple.mg | 2027-02-08 → 2027-02-13 | 2026-12-18 | 0.08 | 0.08 |
| OK | D2 : 5 nuits, Rakoto | rakoto@exemple.mg | 2027-02-08 → 2027-02-13 | 2026-12-18 | 0.05 | 0.05 |
| OK | E : 5 nuits en juillet, Faly (haute saison) | faly@exemple.mg | 2027-07-13 → 2027-07-18 | 2026-12-18 | 0 | 0 |
| OK | D2 en juillet : Rakoto (haute saison) | rakoto@exemple.mg | 2027-07-13 → 2027-07-18 | 2026-12-18 | 0 | 0 |
| OK | F : 14 nuits, inconnu | inconnu@exemple.mg | 2027-03-01 → 2027-03-15 | 2026-12-18 | 0.15 | 0.15 |
| OK | H : 6 nuits à Noël, inconnu | inconnu@exemple.mg | 2027-12-28 → 2028-01-03 | 2026-12-18 | 0 | 0 |
| OK | D2 au 1er janvier 2026 : Rakoto sans séjour terminé | rakoto@exemple.mg | 2027-02-08 → 2027-02-13 | 2026-01-01 | 0 | 0 |

## Nuit en haute saison (isDateChaude) : 13/13 passés

| Résultat | Nuit | Attendu | Obtenu |
|---|---|---|---|
| OK | 2027-07-14 | false | false |
| OK | 2027-07-15 | true | true |
| OK | 2027-08-01 | true | true |
| OK | 2027-09-15 | true | true |
| OK | 2027-09-16 | false | false |
| OK | 2027-12-14 | false | false |
| OK | 2027-12-15 | true | true |
| OK | 2027-12-31 | true | true |
| OK | 2028-01-01 | true | true |
| OK | 2028-01-05 | true | true |
| OK | 2028-01-06 | false | false |
| OK | 2027-03-10 | false | false |
| OK | 2027-05-01 | false | false |

## Séjour avec une nuit en haute saison (isDateChaudeArray) : 11/11 passés

| Résultat | Cas | Séjour | Attendu | Obtenu |
|---|---|---|---|---|
| OK | A : 4 → 7 février 2027 | 2027-02-04 → 2027-02-07 | false | false |
| OK | E : 13 → 18 juillet 2027 | 2027-07-13 → 2027-07-18 | true | true |
| OK | départ le 15 juillet (nuit du 15 exclue) | 2027-07-12 → 2027-07-15 | false | false |
| OK | arrivée le 15 septembre | 2027-09-15 → 2027-09-18 | true | true |
| OK | arrivée le 16 septembre | 2027-09-16 → 2027-09-19 | false | false |
| OK | H : 28 décembre → 3 janvier | 2027-12-28 → 2028-01-03 | true | true |
| OK | Faly : 5 → 9 août 2025 | 2025-08-05 → 2025-08-09 | true | true |
| OK | Faly : 7 → 10 septembre 2026 | 2026-09-07 → 2026-09-10 | true | true |
| OK | Faly : 3 → 6 novembre 2025 | 2025-11-03 → 2025-11-06 | false | false |
| OK | Rakoto : 2 → 5 mars 2026 | 2026-03-02 → 2026-03-05 | false | false |
| OK | Rakoto : 10 → 13 juin 2026 | 2026-06-10 → 2026-06-13 | false | false |

## Taxe de séjour (R11) : 9/9 passés

| Résultat | Cas | Séjour | Adultes | Enfants | Attendu (Ar) | Obtenu (Ar) |
|---|---|---|---|---|---|---|
| OK | A : 3 nuits, 2 adultes | 2027-02-04 → 2027-02-07 | 2 | 0 | 12000 | 12000 |
| OK | B : 7 nuits, 2 adultes | 2027-02-08 → 2027-02-15 | 2 | 0 | 28000 | 28000 |
| OK | D : 5 nuits, 3 adultes + 1 enfant | 2027-02-08 → 2027-02-13 | 3 | 1 | 30000 | 30000 |
| OK | E : 5 nuits, 2 adultes | 2027-07-13 → 2027-07-18 | 2 | 0 | 20000 | 20000 |
| OK | F : 14 nuits, 2 adultes (7 taxées) | 2027-03-01 → 2027-03-15 | 2 | 0 | 28000 | 28000 |
| OK | H : 6 nuits, 2 adultes + 2 enfants | 2027-12-28 → 2028-01-03 | 2 | 2 | 24000 | 24000 |
| OK | 1 nuit, 1 adulte | 2027-03-01 → 2027-03-02 | 1 | 0 | 2000 | 2000 |
| OK | 8 nuits, 1 adulte (7 taxées) | 2027-03-01 → 2027-03-09 | 1 | 0 | 14000 | 14000 |
| OK | 3 nuits, 1 adulte + 3 enfants | 2027-03-01 → 2027-03-04 | 1 | 3 | 6000 | 6000 |

## Remise en ariary (R10) : 11/11 passés

| Résultat | Cas | Client | Séjour | Date du jour | Attendu (Ar) | Obtenu (Ar) |
|---|---|---|---|---|---|---|
| OK | A : Vanille 3 nuits, inconnu | inconnu@exemple.mg | 2027-02-04 → 2027-02-07 | 2026-12-18 | 0 | 0 |
| OK | B : Vanille 7 nuits, inconnu | inconnu@exemple.mg | 2027-02-08 → 2027-02-15 | 2026-12-18 | 133200 | 133200 |
| OK | C : Vanille 7 nuits, Faly | faly@exemple.mg | 2027-02-08 → 2027-02-15 | 2026-12-18 | 133200 | 133200 |
| OK | D : Vanille 5 nuits, Faly | faly@exemple.mg | 2027-02-08 → 2027-02-13 | 2026-12-18 | 74880 | 74880 |
| OK | D2 : Vanille 5 nuits, Rakoto | rakoto@exemple.mg | 2027-02-08 → 2027-02-13 | 2026-12-18 | 46800 | 46800 |
| OK | E : Vanille 5 nuits en juillet, Faly | faly@exemple.mg | 2027-07-13 → 2027-07-18 | 2026-12-18 | 0 | 0 |
| OK | F : Baobab 14 nuits, inconnu | inconnu@exemple.mg | 2027-03-01 → 2027-03-15 | 2026-12-18 | 555000 | 555000 |
| OK | G : Baobab 10 nuits, arrivée dans 3 jours | inconnu@exemple.mg | 2027-03-01 → 2027-03-11 | 2027-02-26 | 260000 | 260000 |
| OK | H : Vanille 6 nuits à Noël, inconnu | inconnu@exemple.mg | 2027-12-28 → 2028-01-03 | 2026-12-18 | 0 | 0 |
| OK | A réservé 7 jours avant (30 %) | inconnu@exemple.mg | 2027-02-04 → 2027-02-07 | 2027-01-28 | 0 | 0 |
| OK | A réservé 6 jours avant (net entier) | inconnu@exemple.mg | 2027-02-04 → 2027-02-07 | 2027-01-29 | 0 | 0 |

## Net (sous-total − remise) : 11/11 passés

| Résultat | Cas | Client | Séjour | Date du jour | Attendu (Ar) | Obtenu (Ar) |
|---|---|---|---|---|---|---|
| OK | A : Vanille 3 nuits, inconnu | inconnu@exemple.mg | 2027-02-04 → 2027-02-07 | 2026-12-18 | 612000 | 612000 |
| OK | B : Vanille 7 nuits, inconnu | inconnu@exemple.mg | 2027-02-08 → 2027-02-15 | 2026-12-18 | 1198800 | 1198800 |
| OK | C : Vanille 7 nuits, Faly | faly@exemple.mg | 2027-02-08 → 2027-02-15 | 2026-12-18 | 1198800 | 1198800 |
| OK | D : Vanille 5 nuits, Faly | faly@exemple.mg | 2027-02-08 → 2027-02-13 | 2026-12-18 | 861120 | 861120 |
| OK | D2 : Vanille 5 nuits, Rakoto | rakoto@exemple.mg | 2027-02-08 → 2027-02-13 | 2026-12-18 | 889200 | 889200 |
| OK | E : Vanille 5 nuits en juillet, Faly | faly@exemple.mg | 2027-07-13 → 2027-07-18 | 2026-12-18 | 1350000 | 1350000 |
| OK | F : Baobab 14 nuits, inconnu | inconnu@exemple.mg | 2027-03-01 → 2027-03-15 | 2026-12-18 | 3145000 | 3145000 |
| OK | G : Baobab 10 nuits, arrivée dans 3 jours | inconnu@exemple.mg | 2027-03-01 → 2027-03-11 | 2027-02-26 | 2340000 | 2340000 |
| OK | H : Vanille 6 nuits à Noël, inconnu | inconnu@exemple.mg | 2027-12-28 → 2028-01-03 | 2026-12-18 | 1728000 | 1728000 |
| OK | A réservé 7 jours avant (30 %) | inconnu@exemple.mg | 2027-02-04 → 2027-02-07 | 2027-01-28 | 612000 | 612000 |
| OK | A réservé 6 jours avant (net entier) | inconnu@exemple.mg | 2027-02-04 → 2027-02-07 | 2027-01-29 | 612000 | 612000 |

## Acompte (R12) : 11/11 passés

| Résultat | Cas | Client | Séjour | Date du jour | Attendu (Ar) | Obtenu (Ar) |
|---|---|---|---|---|---|---|
| OK | A : Vanille 3 nuits, inconnu | inconnu@exemple.mg | 2027-02-04 → 2027-02-07 | 2026-12-18 | 184000 | 184000 |
| OK | B : Vanille 7 nuits, inconnu | inconnu@exemple.mg | 2027-02-08 → 2027-02-15 | 2026-12-18 | 360000 | 360000 |
| OK | C : Vanille 7 nuits, Faly | faly@exemple.mg | 2027-02-08 → 2027-02-15 | 2026-12-18 | 360000 | 360000 |
| OK | D : Vanille 5 nuits, Faly | faly@exemple.mg | 2027-02-08 → 2027-02-13 | 2026-12-18 | 259000 | 259000 |
| OK | D2 : Vanille 5 nuits, Rakoto | rakoto@exemple.mg | 2027-02-08 → 2027-02-13 | 2026-12-18 | 267000 | 267000 |
| OK | E : Vanille 5 nuits en juillet, Faly | faly@exemple.mg | 2027-07-13 → 2027-07-18 | 2026-12-18 | 405000 | 405000 |
| OK | F : Baobab 14 nuits, inconnu | inconnu@exemple.mg | 2027-03-01 → 2027-03-15 | 2026-12-18 | 944000 | 944000 |
| OK | G : Baobab 10 nuits, arrivée dans 3 jours | inconnu@exemple.mg | 2027-03-01 → 2027-03-11 | 2027-02-26 | 2340000 | 2340000 |
| OK | H : Vanille 6 nuits à Noël, inconnu | inconnu@exemple.mg | 2027-12-28 → 2028-01-03 | 2026-12-18 | 519000 | 519000 |
| OK | A réservé 7 jours avant (30 %) | inconnu@exemple.mg | 2027-02-04 → 2027-02-07 | 2027-01-28 | 184000 | 184000 |
| OK | A réservé 6 jours avant (net entier) | inconnu@exemple.mg | 2027-02-04 → 2027-02-07 | 2027-01-29 | 612000 | 612000 |

## Réservation (R15) : 9/9 passés

| Résultat | Cas | Séjour | Attendu | Obtenu |
|---|---|---|---|---|
| OK | Ylang 14 → 16 janvier : séjour de Rasoa | 2027-01-14 → 2027-01-16 | refus | refus |
| OK | Ylang 13 → 15 janvier : une nuit en commun | 2027-01-13 → 2027-01-15 | refus | refus |
| OK | Ylang 12 → 16 janvier | 2027-01-12 → 2027-01-16 | refus | refus |
| OK | Ylang 16 → 18 janvier : arrivée le jour d'un départ | 2027-01-16 → 2027-01-18 | accepté | net 264000, taxe 8000, versé 80000 |
| OK | Vanille 2 → 4 mars : fermeture | 2027-03-02 → 2027-03-04 | refus | refus |
| OK | Vanille 27 février → 1er mars : départ le jour de la fermeture | 2027-02-27 → 2027-03-01 | accepté | net 396000, taxe 8000, versé 119000 |
| OK | Vanille 8 → 10 mars : arrivée le jour de la réouverture | 2027-03-08 → 2027-03-10 | accepté | net 360000, taxe 8000, versé 108000 |
| OK | Vanille 10 → 15 août, inconnu | 2027-08-10 → 2027-08-15 | net 1458000, taxe 20000, versé 438000 | net 1458000, taxe 20000, versé 438000 |
| OK | Vanille 10 → 15 août, une 2e fois | 2027-08-10 → 2027-08-15 | refus | refus |
