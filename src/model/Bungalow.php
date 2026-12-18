<?php

namespace Bungalows\model;

use Bungalows\Base;

class Bungalow
{
    public function getAll(): array|null
    {
        $db = Base::ouvrir();
        return $db->query('SELECT * FROM bungalow')->fetchAll();
    }

    public function getById(int $id): ?array
    {
        $db = Base::ouvrir();
        $stmt = $db->prepare('SELECT * FROM bungalow WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function getCapaciteById(int $id): int
    {
        $db = Base::ouvrir();
        $stmt = $db->prepare('SELECT capacite FROM bungalow WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return (int) $stmt->fetchColumn();
    }

    public function getPrixByBaseById(int $id): int
    {
        $db = Base::ouvrir();
        $stmt = $db->prepare('SELECT prix_base FROM bungalow WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return (float) $stmt->fetchColumn();
    }
}