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
- [x] checkCapacite(int idBungalow, int adultes, int enfants): int
  - [x] arrondissement 0.5 haut
  - [x] 2 enfants -> 1 place

## R4: Un séjour dure 30 nuits au plus. Il faut au moins un adulte.
- [ ] prendreSejour(): reservation
- [ ] hasAdulte(): bool
- [ ] compterNuit(): int

## Tests:
- [ ] tester les fonctions de format, heure, depart
- [ ] tester les fonctions de capacite
- [ ] tester la fonction de sejour: test enfant seulement et sejour moins de 30 nuit