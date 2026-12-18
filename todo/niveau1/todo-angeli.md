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
- [x] Dans ReservationService()
  - [x] Creer la fonction getReductionDuree avec un switch 
  - [x] Creer la fonction getRedctionTotale

## R9 :Remise de fidélité : 5 % pour un client ayant au moins 2 séjours terminés, 8 % à partir de 5 séjours terminés. Elle ne s'applique pas si au moins une nuit du séjour est de haute saison. Un séjour terminé est une réservation CONFIRMEE dont le départ est à la date du jour ou avant. Le courriel identifie le client (majuscules et espaces autour ignorés).

- [ ] Modifier date pour pouvoir check le jour chauds
- [ ] Dan reservationService 
  - [ ] getReductionFidelite(int $id):array
- [ ] Model Reservation 
  - [ ] Fonction getSejoursHautesSaison($id):array