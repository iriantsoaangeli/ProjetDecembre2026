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

- [x] Modifier date pour pouvoir check le jour chauds
- [x] Dans reservationService 
  - [x] getReductionFidelite(string $email):array
- [x] Model Reservation 
  - [x] Fonction getAllSejour(email)

## R10 :  Les remises ne se cumulent pas : on applique la plus forte. En cas d'égalité de pourcentage, la remise de longue durée est retenue. Remise en ariary = sous_total × pourcentage / 100, arrondie à l'ariary le plus proche (0,5 vers le haut).

- [x] Modifier getReductionTotale pour prendre le plus gros 
ATRETO MBOLA TSISY DUREE FA SUR SEJOUR DAHOLO



- [x] Ecrire le test pour Les reductions
- [x] Mettre les resultat dans un log si il n'y a pas d'erreur 
- [x] Modifier le jeu de donnees

## R11 : Taxe de séjour : 2 000 Ar par adulte et par nuit, comptée sur les 7 premières nuits seulement. Les enfants sont exonérés. La taxe n'est jamais remisée et se paie sur place.
- [x] getTaxe($reservation) dans ReservationService
- [x] Tests

## R12 : Acompte (payé en ligne) : 30 % du net (total des nuits après remise, hors taxe), arrondi au millier d'ariary supérieur, sans dépasser le net. Si l'arrivée est dans moins de 7 jours (à la date du jour), le net entier est exigé.

- [x] Fonction getAcompte($reservation)


## R15 : Transactionner les reservation

- [x] Modifier les fonctions qui utilisent un acces base pour prendre un $db ou pas
- [x] Model Reservation : compterConflits($db, idBungalow, arrivee, depart, idIgnore) en SQL (reservations CONFIRMEE + fermetures)
- [x] Model Reservation : inserer($db, reservation) qui renvoie l'id
- [x] Service : reserver($demande, $aujourdhui, $db)
  - [x] Calcul du devis avant la transaction (net, taxe, acompte)
  - [x] BEGIN IMMEDIATE → compterConflits → refus (ReservationException) ou inserer → COMMIT
  - [x] ROLLBACK dans tous les cas d'erreur, puis on relance l'exception
- [x] Tests reserver dans Test.php (base temporaire, jamais data/bungalows.sqlite)
- [ ] Plus tard : route POST /reserver, script concurrence.php