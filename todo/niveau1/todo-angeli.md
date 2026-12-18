# R2

## R2 : Deux séjours se chevauchent s'ils ont au moins une nuit en commun. Un départ le jour J et une arrivée le jour J ne se chevauchent pas. Seules les réservations CONFIRMEE comptent. Les périodes de fermeture bloquent comme des réservations (mêmes bornes).

- [ ] Creer le modele Reservation
- [ ] Creer l'exception ReservationException
- [ ] Creer la classe ReservationService
    - [ ] Faire une fonction checkSuperposition($reservation1 : reservation, $reservation2 : reservation):void throw new ReservationException
- [ ] Creer la classe ReservationTest()
  - [ ] Tester la fonction checkSuperposition avec un resultat attendu et dire si c'est faux ou non 
  