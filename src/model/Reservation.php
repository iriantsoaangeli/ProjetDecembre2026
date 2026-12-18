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

}
