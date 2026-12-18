# R1 , R3 ,R4 

## R1: Les deux dates sont de vraies dates au format AAAA-MM-JJ (le 30 février n'existe pas). L'arrivée n'est pas dans le passé (arriver le jour même est permis). Le départ est strictement après l'arrivée.
**Dates**
- [x] isDateValide(String date): bool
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

Ajouter la fonction du prix totale
- [ ] getPrixTotale(): double
  - [ ] retourne le prix totale apres avoir appliquer majoration et reducation

## R6: **Week-end** : les nuits du **vendredi** et du **samedi** sont majorées de 20 %. La majoration se **multiplie** avec la saison. Prix d'une nuit = `base × saison% × week-end% / 10 000`, arrondi à l'ariary le plus proche (0,5 vers le haut).
**Base**
- [x] table majoration_jour (jour 1-7, pourcentage) dans schema.sql
- [x] données dans seed.sql : vendredi (5) et samedi (6) à 120, le reste à 100
**Modeles**
- [ ] MajorationJour::getPourcentage(int jour): int
**Service**
- [ ] weekEndPourcentage(string nuit): int
  - [ ] jour = date('N') de la nuit, puis lecture en base
- [ ] arrondir(int numerateur, int diviseur): int
  - [ ] arrondi à l'ariary le plus proche, 0,5 vers le haut : intdiv(n + diviseur/2, diviseur)
- [ ] prixNuit(int base, string nuit): int
  - [ ] arrondir(base × saison% × week-end%, 10 000)
- [ ] sousTotal(int base, string arrivee, string depart): int
  - [ ] somme des prixNuit sur Dates::nuits()
**Tests**



## R7: **Séjour minimal** : **5 nuits** si au moins une nuit tombe entre le 24 décembre et le 1er janvier (inclus). Sinon **3 nuits** si au moins une nuit est de haute saison. Sinon 1 nuit. L'exigence la plus forte s'applique.
- [ ]



## Tests:
- [ ] tester les fonctions de format, heure, depart
- [ ] tester les fonctions de capacite
- [ ] tester la fonction de sejour: test enfant seulement et sejour moins de 30 nuit
- [x] Vanille : jeudi 04/02/2027 = 180 000 ; vendredi 05/02/2027 = 216 000 ; vendredi 16/07/2027 = 324 000
- [x] Vanille 4 → 7 février 2027 : sous-total 612 000