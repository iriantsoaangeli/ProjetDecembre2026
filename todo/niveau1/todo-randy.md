# R1 , R3 ,R4 

## R1: Les deux dates sont de vraies dates au format AAAA-MM-JJ (le 30 février n'existe pas). L'arrivée n'est pas dans le passé (arriver le jour même est permis). Le départ est strictement après l'arrivée.
**Dates**
- [ ] verifierFormat(String date): bool
- [ ] checkHeureArriver(date1, date2): book
- [ ] checkDepart(date1): bool

## R3: Capacité : adultes + enfants/2 (arrondi à l'entier supérieur) ne dépasse pas la capacité du bungalow. Deux enfants (moins de 12 ans) occupent une place.
- [ ] getCapacite(int nbr): int
  - [ ] arrondissement 0.5 haut
  - [ ] 2 enfants (- de 12 ans) 1 place

## R4: Un séjour dure 30 nuits au plus. Il faut au moins un adulte.
- [ ] prendreSejour(): reservation
- [ ] hasAdulte(): bool