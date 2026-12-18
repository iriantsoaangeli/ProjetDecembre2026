# R2

## R2 : Deux séjours se chevauchent s'ils ont au moins une nuit en commun. Un départ le jour J et une arrivée le jour J ne se chevauchent pas. Seules les réservations CONFIRMEE comptent. Les périodes de fermeture bloquent comme des réservations (mêmes bornes).

- [x] Creer le modele Reservation
  - [x] Implementer la fonction getAll()
  - [x] Implementer la fonciton getById(int $id)
- [x] Creer l'exception ReservationException
- [x] Creer la classe ReservationService
    - [ ] Implementer la fonction checkSuperposition($reservation1 : array, $reservation2 : array):void throw new ReservationException
- [ ] Creer la classe ReservationTest() INDEPENDANT DE L'APP
  - [ ] Tester la fonction checkSuperposition avec un resultat attendu et dire si c'est faux ou non 
  
 - [ ] Demander des donnees test a claude  