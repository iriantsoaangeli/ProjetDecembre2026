<?php

namespace Bungalows\model;

use Bungalows\Base;
use PDO;

class Bungalow
{
    public function getAll(?PDO $db = null): array|null
    {
        $db = $db ?? Base::ouvrir();
        return $db->query('SELECT * FROM bungalow')->fetchAll();
    }

    public function getById(int $id, ?PDO $db = null): ?array
    {
        $db = $db ?? Base::ouvrir();
        $stmt = $db->prepare('SELECT * FROM bungalow WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function getCapaciteById(int $id, ?PDO $db = null): int
    {
        $db = $db ?? Base::ouvrir();
        $stmt = $db->prepare('SELECT capacite FROM bungalow WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return (int) $stmt->fetchColumn();
    }

    public function getPrixByBaseById(int $id, ?PDO $db = null): int
    {
        $db = $db ?? Base::ouvrir();
        $stmt = $db->prepare('SELECT prix_base FROM bungalow WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return (float) $stmt->fetchColumn();
    }
}