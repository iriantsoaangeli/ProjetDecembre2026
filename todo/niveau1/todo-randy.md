# R1 , R3 ,R4 

## R1: Les deux dates sont de vraies dates au format AAAA-MM-JJ (le 30 février n'existe pas). L'arrivée n'est pas dans le passé (arriver le jour même est permis). Le départ est strictement après l'arrivée.
**Dates**
- [x] isDateValide(String date): bool
- [x] isPasDansLePasse(string date): bool
- [x] isMemeJour(string date1,string date2): book
  - [x] pour voir si l'heure est ok et une arrive au meme jour permis
- [x] isDepartAvantArriver(string date1, string dadte2): bool
  - [x] pour voir si la date de depart est bien avant l'arriver

## R3: Capacité : adultes + enfants/2 (arrondi à l'entier supérieur) ne dépasse pas la capacité du bungalow. Deux enfants (moins de 12 ans) occupent une place.
**Modeles**
- [x] getAll(): array|null
- [x] getById(): array|null
- [x] getCapaciteById(): int
  - [x] rend la capacite du bungalow
**Service**
- [x] checkCapacite(int idBungalow, int adultes, int enfants): bool
  - [x] arrondissement 0.5 haut
  - [x] 2 enfants -> 1 place

## R4: Un séjour dure 30 nuits au plus. Il faut au moins un adulte.
- [x] hasAdulte(): bool
  - [x] verifie au moins 1 adulte dans la reservation
- [x] checkDureeSejour(): bool
  - [x] calcule intervalle sur date depart et arriver

## R5: **Saison**, selon la date de chaque nuit : 
• **haute (150 %)** : du 15 juillet au 15 septembre, et du 15 décembre au 5 janvier ; 
• **moyenne (120 %)** : du 1er mai au 14 juillet, et du 16 septembre au 30 novembre ; 
• **basse (100 %)** : le reste (6 janvier au 30 avril, 1er au 14 décembre). Bornes incluses.
- [x] saisonPourcentage(string nuit): int
  - [x] on compare le mois et jour (m-d) de la nuit si -> 150/120/100
  - [x] gerer le cas d'une intervalle de date qui passe d'une annee a l'autre

## R6: **Week-end** : les nuits du **vendredi** et du **samedi** sont majorées de 20 %. La majoration se **multiplie** avec la saison. Prix d'une nuit = `base × saison% × week-end% / 10 000`, arrondi à l'ariary le plus proche (0,5 vers le haut).
**Base**
- [x] table majoration_jour (jour 1-7, pourcentage) dans schema.sql
- [x] données dans seed.sql : vendredi (5) et samedi (6) à 120, le reste à 100
**Modeles**
- [x] MajorationJour::getPourcentage(int jour): int
**Service**
- [x] weekEndPourcentage(string nuit): int
  - [x] jour = date('N') de la nuit, puis lecture en base
- [x] prixNuit(int base, string nuit): int
  - [x] arrondir(base × saison% × week-end%, 10 000)
- [x] calculerPrixTotal(int base, string arrivee, string depart): int
  - [x] somme des prixNuit sur Dates::nuits()

## R7: **Séjour minimal** : **5 nuits** si au moins une nuit tombe entre le 24 décembre et le 1er janvier (inclus). Sinon **3 nuits** si au moins une nuit est de haute saison. Sinon 1 nuit. L'exigence la plus forte s'applique.
**Service**
- [x] getSejourMinimal(string arrivee, string depart): int
  - [x] parcourt Dates::nuits() de la demande (pas d'id de réservation)
  - [x] une nuit entre le 24/12 et le 01/01 inclus ('m-d' >= '12-24' || <= '01-01') -> 5
  - [x] sinon une nuit de haute saison (saisonPourcentage === 150) -> 3
  - [x] sinon -> 1
- [x] checkSejourMinimal(string arrivee, string depart): bool
  - [x] nombre de nuits >= getSejourMinimal

## R13: **Pénalité d'annulation**, en pourcentage du **net**, selon le nombre de jours entre la date d'annulation et l'arrivée (tableau ci-dessous). Pénalité arrondie à l'ariary le plus proche (0,5 vers le haut). `remboursement = max(0, versé − pénalité)`. `reste dû = max(0, pénalité − versé)`.
**Service**
- [x] pourcentagePenalite(int jours, bool hauteSaison): int
  - [x] seuils 14 / 7 / 2 -> 0 / 30 / 70 / 100 (seuils doublés si hauteSaison, voir R14)
  - [x] jours négatifs (arrivée dépassée) -> 100
- [x] calculerAnnulation(array reservation, string dateAnnulation): array
  - [x] jours = Dates::ecartJours(dateAnnulation, arrivee)  (jusqu'à l'ARRIVÉE, pas la fin)
  - [x] penalite = intdiv(net × pct + 50, 100)  (arrondi 0,5 vers le haut)
  - [x] remboursement = max(0, verse − penalite)
  - [x] resteDu = max(0, penalite − verse)
- [x] refus : réservation inconnue / déjà ANNULEE / dateAnnulation >= depart
**Modele**
- [x] Reservation::annuler(id, penalite, remboursement, date)
  - [x] UPDATE statut = 'ANNULEE', penalite, remboursement, annulee_le (suppression logique)

## R14: **Haute saison** : si la **nuit d'arrivée** est de haute saison (coefficient 150), les seuils de jours sont **doublés** (tableau ci-dessous). Seule la nuit d'arrivée compte, pas le reste du séjour.
- [x] hauteSaison = Dates::isDateChaude(arrivee)  (déjà dans Dates, nuit d'arrivée seulement)
- [x] seuils doublés : 14 -> 28, 7 -> 14, 2 -> 4

## Refacto: 
- [x] cree la classe de service TarifService pour tous les calculs de tarifs de prix
- [x] cree la classe de service AnnulationService pour les services d'annulation d'une reservation

**NOTES.md**
- [ ] table de décision : une ligne par palier, pour les deux saisons

## Tests:
- [x] tester les fonctions de format, heure, depart
- [x] tester les fonctions de capacite
- [x] tester la fonction de sejour: test enfant seulement et sejour moins de 30 nuit
- [x] Vanille : jeudi 04/02/2027 = 180 000 ; vendredi 05/02/2027 = 216 000 ; vendredi 16/07/2027 = 324 000
- [x] Vanille 4 → 7 février 2027 : sous-total 612 000
- [x] 24 -> 27/12/2027 : refus (5 nuits minimum)
- [x] 14 -> 16/07/2027 : refus (3 nuits minimum, nuit du 15 en haute saison)
- [x] 20 -> 23/12/2027 : accepté (3 nuits, haute saison sans Noël)
- [x] Rakoto (net 456 000, versé 137 000) : 27/12 -> 0 / 137 000 / 0 ; 03/01 -> 136 800 / 200 / 0 ; 05/01 -> 319 200 / 0 / 182 200
- [x] annuler une réservation déjà annulée : refus
- [x] annuler à la date du départ ou après : refus
- [x] Vanille 10 -> 15/08/2027 (net 1 458 000, versé 438 000) : 13/07 -> 0 ; 28/07 -> 70 % (13 jours) ; 06/08 -> 70 % ; 07/08 -> 100 %