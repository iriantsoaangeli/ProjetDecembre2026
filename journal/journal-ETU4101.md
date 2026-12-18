# Journal de bord individuel

**Nom et prénom :** LAM HINE YAN Randy Harry Narovana
**Numéro étudiant :** ETU4101
**Binôme avec :** RAZAFINDRAVONONA Angeli Iriantsoa (ETU3964)

## Mode d'emploi

1. Copiez ce modèle sous le nom `journal-ETU` suivi de **votre** numéro, par exemple `journal/journal-ETU1234.md`. Chaque personne du binôme tient **son propre** journal : deux fichiers, aucun conflit à la fusion.
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du dépôt public.

Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : `Ajout du contrôle de capacité`.

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 0 | *(exemple)* 18/12 10h50 | 1 | Contrôle de capacité (R3) | `a1b2c3d` | Vanille 2/5 : refus | Oubli de l'arrondi supérieur, corrigé |
| 1 | 18/12 11h32 | 1 | Todo R1, R3, R4 | `19e7d0a` | — | |
| 2 | 18/12 12h09 | 1 | Dates valides (R1) | `0ea1744` | 30/02 : refus | |
| 3 | 18/12 12h31 | 1 | Modèle Bungalow | `7bad8de` | — | |
| 4 | 18/12 12h35 | 1 | Capacité (R3) | `7864308` | Ylang 2/1 : refus ; Vanille 2/4 : ok ; 2/5 : refus | |
| 5 | 18/12 12h57 | 1 | Arrivée pas dans le passé (R1) | `b30d67c` | À tester | |
| 6 | 18/12 13h11 | 1 | Requêtes préparées | `bb54462` | Capacité Ylang = 2 | `:id` ignoré avant |
| 7 | 18/12 13h12 | 1 | Durée et adulte (R4) | `f836efd` | 31 nuits : refus | |
| 8 | 18/12 14h20 | 2 | Table majoration_jour | `cbf8c85` | 7 lignes, ven/sam = 120 | |
| 9 | 18/12 14h29 | 2 | Saisons (R5) | `e117547` | 25/12 et 02/01 = 150 | Hiver corrigé ensuite |
| 10 | 18/12 14h45 | 2 | Modèle MajorationJour | `f555f11` | — | |
| 11 | 18/12 14h56 | 2 | Week-end et prix total (R6) | `b10665e` | Vanille ven. 05/02/2027 = 216 000 ; A = 612 000 | |
| 12 | 18/12 15h05 | 2 | Correctifs nom de fonction et colonne | `dac42e6` | Prix total OK | |
| 13 | 18/12 15h26 | 2 | Séjour minimal (R7) | `9fd45ad` | 24→27/12 : refus ; 14→16/07 : refus ; 20→23/12 : ok | |
| 14 | 18/12 16h01 | 3 | TarifService (découpage du service) | `bb2047b` | 10 groupes de tests OK | Borne 01-05 corrigée |
| 15 | 18/12 16h01 | 3 | Annulation (R13, R14) et refus | `cbfeb40` | 7 jeux d'essai d'annulation ; 4 refus | |
| 16 | 18/12 16h01 | 3 | Tests adaptés aux nouveaux services | `d933f39` | 10 groupes de tests OK | |
| 17 | 18/12 16h02 | 3 | Allègement de ReservationService | `b0ebd43` | R3, R7 OK | |
| 18 | 18/12 16h02 | 3 | Requête d'annulation (`Reservation::annuler`) | `bc786da` | Rés. 3 le 03/01 : ANNULEE, 136 800 / 200 | |

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | `80bbcd5` | Fermetures et statut oubliés | |
| 2 | `081fdbc` | Taux en float, fragile | |
| 3 | `d009c34` | Connexion partagée, bonne idée | |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | `508ef2f` |
| 2 | `niveau-2` | `7454fc1` |
| 3 | `niveau-3` | `44d9e83` |
