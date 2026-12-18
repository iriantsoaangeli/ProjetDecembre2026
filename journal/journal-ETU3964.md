# Journal de bord individuel

**Nom et prénom :** RAZAFINDRAVONONA Angeli Iriantsoa
**Numéro étudiant :** ETU3964
**Binôme avec :** LAM HINE YAN Randy Harry Narovana (ETU4101)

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
| 1 | 18/12 12h41 | 1 | Chevauchement de deux réservations sur un même bungalow (R2) | `80bbcd5` | `$testChevauchement` : 9 cas sur 9 | Reste à gérer : seules les réservations CONFIRMEE comptent, et les périodes de fermeture |
| 2 | 18/12 14h01 | 2 | Remise de longue durée (R8) | `23da1ba` | 6, 7, 13, 14 et 20 nuits : 0, 10, 10, 15, 15 % | `$` en trop corrigé dans `07b3c1c` (14 nuits donnait 0) |
| 3 | 18/12 14h41 | 2 | Haute saison d'une nuit et d'un séjour (R5, pour R9) | `d72bce3` | 13 bornes de dates et 11 séjours : tous OK | La période de Noël passe d'une année à l'autre : un « ou », pas un « et » |
| 4 | 18/12 14h55 | 2 | Séjours terminés d'un client par courriel (R9) | `efbdc14` | Rakoto : 2 séjours ; Faly : 5 ; majuscules et espaces ignorés | `NOW()` n'existe pas en SQLite : date du jour en paramètre |
| 5 | 18/12 15h04 | 2 | Remise retenue : la plus forte des deux (R10) | `990eb28` | Exemples B, C, D, D2 de l'énoncé | La boucle copiait le tableau au lieu de la valeur, corrigé aussi dans `7fff18b` |
| 6 | 18/12 15h25 | 2 | Fidélité sur le séjour demandé, pas les anciens (R9) | `ebd8800` | D : 8 % ; E (juillet) : 0 ; fidélité 9/9 | Je vérifiais la haute saison sur les anciens séjours ; seuil 5 testé avant 2 |
| 7 | 18/12 15h29 | 2 | Taxe de séjour (R11) | `bf93b77` | Exemples A à H ; F : 14 nuits → 28 000 ; 9/9 | Plafond à 7 nuits, enfants exonérés |
| 8 | 18/12 15h39 | 2 | Remise en ariary et net (R10) | `081fdbc` | Exemples A à H : sous-total, remise et net justes | Calcul en entiers pour l'arrondi |
| 9 | 18/12 15h46 | 2 | Acompte (R12) | `56c858d` | A à H ; G (arrivée dans 3 jours) : net entier ; 7 jours : 30 %, 6 jours : 100 % | L'acompte n'est pas une remise : seul le moment du paiement change |
| 10 | 18/12 15h53 | 3 | Connexion base passée en paramètre aux modèles (pour R15) | `d009c34` | Une base en mémoire passée en paramètre est bien celle lue | Paramètre facultatif : les appels existants ne changent pas |
| 11 | 18/12 16h10 | 3 | Réservation dans une transaction BEGIN IMMEDIATE (R15), disponibilité en SQL (R2) | `cc06a5b` | Vanille 10 → 15 août : net 1 458 000, taxe 20 000, versé 438 000 ; 2e fois : refus ; 2e connexion bloquée pendant la transaction | Fusion avec le TarifService de Randy : devis calculé par TarifService |
| 12 | 18/12 16h10 | 3 | Tests de la réservation sur une base en mémoire | `a4caf1a` | 9 cas : séjour de Rasoa, fermeture de Vanille, arrivée le jour d'un départ | `data/bungalows.sqlite` jamais modifié par les tests |

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | `508ef2f`|  Son claude dit du mal mon code puis le casse  | |
| 2 |`7454fc1` |On a fait la meme fonction pour la periode chaude ,pas tres grave | |
| 3 | `44d9e83`|Le controller est pas lisible | |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | `815d9ea` |
| 2 | `niveau-2` | `7454fc1` |
| 3 | `niveau-3` | `e3f1196` |
