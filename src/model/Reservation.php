<?php

namespace Bungalows\model;

use Bungalows\Base;
use PDO;

class Reservation
{
    public function getAll(?PDO $db = null): array|null
    {
        $db = $db ?? Base::ouvrir();
        return $db->query('SELECT * FROM reservation')->fetchAll();
    }

    /** Toutes les réservations avec le nom du bungalow, pour la liste de la page. */
    public function getAllAvecBungalow(?PDO $db = null): array
    {
        $db = $db ?? Base::ouvrir();
        return $db->query(
            'SELECT r.*, b.nom AS bungalow FROM reservation r
             JOIN bungalow b ON b.id = r.id_bungalow
             ORDER BY r.arrivee, r.id'
        )->fetchAll();
    }

    public function getById(int $id, ?PDO $db = null): ?array
    {
        $db = $db ?? Base::ouvrir();
        $stmt = $db->prepare('SELECT * FROM reservation WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    /**
     * Séjours terminés du client (R9) : réservations CONFIRMEE dont le départ est
     * à la date du jour ou avant. Le courriel est comparé sans majuscules ni espaces autour.
     * La date du jour est un paramètre (« AAAA-MM-JJ ») pour pouvoir la simuler.
     */
    public function getSejourByEmail(string $email, string $aujourdhui, ?PDO $db = null): array
    {
        $db = $db ?? Base::ouvrir();
        $stmt = $db->prepare(
            "SELECT * FROM reservation
             WHERE LOWER(TRIM(email)) = LOWER(TRIM(:email))
               AND statut = 'CONFIRMEE'
               AND depart <= :aujourdhui
             ORDER BY arrivee DESC"
        );
        $stmt->execute([':email' => $email, ':aujourdhui' => $aujourdhui]);
        return $stmt->fetchAll();
    }

    /**
     * Annulation logique (R13) : la ligne reste, le statut passe à ANNULEE,
     * et la pénalité, le remboursement et la date d'annulation sont enregistrés.
     * Renvoie false si aucune réservation CONFIRMEE ne porte cet id.
     */
    public function annuler(int $id, int $penalite, int $remboursement, string $dateAnnulation, ?PDO $db = null): bool
    {
        $db = $db ?? Base::ouvrir();
        $stmt = $db->prepare(
            "UPDATE reservation
             SET statut = 'ANNULEE', penalite = :penalite, remboursement = :remboursement, annulee_le = :date
             WHERE id = :id AND statut = 'CONFIRMEE'"
        );
        $stmt->execute([
            ':penalite' => $penalite,
            ':remboursement' => $remboursement,
            ':date' => $dateAnnulation,
            ':id' => $id,
        ]);
        return $stmt->rowCount() === 1;
    }

    /**
     * R2 : nombre de réservations CONFIRMEE et de fermetures du bungalow qui ont au moins
     * une nuit en commun avec [arrivee, depart[ (le départ n'est pas une nuit).
     * $idIgnore : réservation à ne pas compter (utile pour modifier un séjour existant).
     * $db est obligatoire : la fonction sert dans la transaction de reserver().
     */
    public function compterConflits(PDO $db, int $idBungalow, string $arrivee, string $depart, ?int $idIgnore = null): int
    {
        $stmt = $db->prepare(
            "SELECT
                (SELECT COUNT(*) FROM reservation
                  WHERE id_bungalow = :bungalow
                    AND statut = 'CONFIRMEE'
                    AND arrivee < :depart AND depart > :arrivee
                    AND id IS NOT :ignore)
              + (SELECT COUNT(*) FROM fermeture
                  WHERE id_bungalow = :bungalow
                    AND debut < :depart AND fin > :arrivee)"
        );
        $stmt->execute([
            ':bungalow' => $idBungalow,
            ':arrivee' => $arrivee,
            ':depart' => $depart,
            ':ignore' => $idIgnore,
        ]);
        return (int) $stmt->fetchColumn();
    }

    /**
     * Enregistre une réservation CONFIRMEE et renvoie son id.
     * $reservation : id_bungalow, nom_client, email, arrivee, depart, adultes, enfants, net, taxe, verse, cree_le.
     */
    public function inserer(PDO $db, array $reservation): int
    {
        $stmt = $db->prepare(
            "INSERT INTO reservation
                (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants, statut, net, taxe, verse, cree_le)
             VALUES
                (:id_bungalow, :nom_client, :email, :arrivee, :depart, :adultes, :enfants, 'CONFIRMEE', :net, :taxe, :verse, :cree_le)"
        );
        $stmt->execute([
            ':id_bungalow' => $reservation['id_bungalow'],
            ':nom_client' => $reservation['nom_client'],
            ':email' => $reservation['email'],
            ':arrivee' => $reservation['arrivee'],
            ':depart' => $reservation['depart'],
            ':adultes' => $reservation['adultes'],
            ':enfants' => $reservation['enfants'],
            ':net' => $reservation['net'],
            ':taxe' => $reservation['taxe'],
            ':verse' => $reservation['verse'],
            ':cree_le' => $reservation['cree_le'],
        ]);
        return (int) $db->lastInsertId();
    }

}
