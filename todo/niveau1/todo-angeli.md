# R2

## R2 : Deux séjours se chevauchent s'ils ont au moins une nuit en commun. Un départ le jour J et une arrivée le jour J ne se chevauchent pas. Seules les réservations CONFIRMEE comptent. Les périodes de fermeture bloquent comme des réservations (mêmes bornes).

- [x] Creer le modele Reservation
  - [x] Implementer la fonction getAll()
  - [x] Implementer la fonciton getById(int $id)
- [x] Creer l'exception ReservationException
- [x] Creer la classe ReservationService
    - [x] Implementer la fonction checkSuperposition($reservation1 : array, $reservation2 : array):void throw new ReservationException
- [x] Creer la classe ReservationTest() INDEPENDANT DE L'APP
    - [x] fonction testerSuperposition()  
    - [x] Demander des donnees test a claude dans un array  
- [x] Creer la classe ReservationTest

## R8 : Remise de longue durée sur le total des nuits : 10 % à partir de 7 nuits, 15 % à partir de 14 nuits
- [ ] Dans ReservationService()
  - [ ] Creer la fonction getReductionDuree avec un switch 
  - [ ] Creer la fonctioin getRedctionTotale
- [ ] Faire une table reduction_duree
  - [ ] Inserer reduction 7 a 14 et 14+
- [ ] Creer la classe  reductionService 