# Journal d'usage de l'IA individuel

**Nom et prénom :** LAM HINE YAN Randy Harry Narovana
**Numéro étudiant :** ETU4101
**Binôme avec :** RAZAFINDRAVONONA Angeli Iriantsoa (ETU3964)

## Règle

L'usage d'un assistant IA est **autorisé, à condition de le déclarer** dans ce journal. Vous restez responsable du code livré : vous devez pouvoir l'expliquer et le modifier en séance.

À déclarer : chaque échange qui a influencé le code, les jeux d'essai, la table de décision, les notes ou les réponses aux questions. Une ligne par échange important (pas par message). Si vous n'avez pas utilisé d'IA, écrivez-le en une phrase dans la section « Journal ».

## Mode d'emploi

Copiez ce modèle sous le nom `journal-ia-ETU` suivi de **votre** numéro, par exemple `journal/journal-ia-ETU1234.md`. Chaque personne du binôme tient son propre fichier. Validez-le et poussez-le avec le reste (`git push`) : il fait partie du dépôt public.

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 0 | *(exemple)* 11h10 | Assistant X, modèle Y | Condition de chevauchement de deux périodes | Modifiée | `<=` remplacé par `<` après le tableau à la main | Tableau de l'énoncé : 4 cas sur 4 | `a1b2c3d` |
| 1 | ~12h00 | Claude Code, Claude Opus 5.5 | Sens de `createFromFormat('!Y-m-d')` et comment refuser le 30 février | Gardée | `isDateValide` réécrite avec `lire() !== null` | `2027-02-30` → refusée | `0ea1744` |
| 2 | ~12h30 | Claude Code, Claude Opus 5.5 | Écrire `checkCapacite` (arrondi supérieur des enfants) | Modifiée | Écrite moi-même avec 3 paramètres (bungalow, adultes, enfants) | Jeux d'essai de l'énoncé : 3 cas sur 3 | `7864308` |
| 3 | ~12h50 | Claude Code, Claude Opus 5.5 | Arrivée pas dans le passé | Modifiée | `new DateTimeImmutable('today')` au lieu de passer la date du jour en paramètre | Pas encore testée | `b30d67c` |
| 4 | ~14h15 | Claude Code, Claude Opus 5.5 | Mettre la majoration week-end en base | Gardée | — | 7 lignes en base | `cbf8c85` |
| 5 | ~14h25 | Claude Code, Claude Opus 5.5 | Saison haute/moyenne avec le cas 15/12 → 05/01 | Modifiée | Condition d'hiver corrigée après relecture | 14 bornes testées | `e117547` |
| 6 | ~14h50 | Claude Code, Claude Opus 5.5 | Calcul du prix total (R6) | Modifiée | Noms de fonctions changés | Jeu d'essai A : 612 000 | `b10665e` |
| 7 | ~15h20 | Claude Code, Claude Opus 5.5 | Séjour minimal (R7) | Gardée | `checkSejourMin` renommée | 3 cas de l'énoncé | `9fd45ad` |
| 8 | ~15h55 | Claude Code, Claude Opus 5.5 | Pénalité d'annulation avec seuils doublés (R13, R14) | Gardée (code écrit par l'IA) | — | 7 jeux d'essai + question 5 | `cbfeb40` |
| 9 | ~16h00 | Claude Code, Claude Opus 5.5 | Refus d'annulation et `Reservation::annuler` | Gardée (code écrit par l'IA) | — | 4 refus ; ligne ANNULEE en base | `bc786da` |
| 10 | ~16h00 | Claude Code, Claude Opus 5.5 | Découpage en TarifService et AnnulationService | Gardée (code écrit par l'IA) | — | 10 groupes de tests OK | `bb2047b` |
| 11 | ~16h15 | Claude Code, Claude Opus 5.5 | Rédaction de NOTES.md (cas limites, table de décision, questions 1 à 7) | À relire | — | Table de décision comparée au code | — |

## Bilan personnel (trois à cinq lignes)

1. Un cas où l'IA s'est trompée, et comment vous l'avez repéré :
- il m'a montre un truc faux et j'ai du l'ecrire moi meme, ca m'a montre un truc sauvage sans rapport a la base.
2. Une chose comprise grâce à elle :
- comment marche une majoration et la penalite
3. Une règle (R1 à R15) que vous savez maintenant expliquer sans elle :
- R7

## Déclaration

- [x] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [x] Je peux expliquer l'ensemble du code livré.
