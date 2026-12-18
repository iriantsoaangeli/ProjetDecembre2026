<?php

namespace Bungalows\model;

use Bungalows\Base;

class Reservation
{
    public function getAll(): array|null
    {
        $db = Base::ouvrir();
        return $db->query('SELECT * FROM reservation')->fetchAll();
    }

    public function getById(int $id): ?array
    {
        $db = Base::ouvrir();
        $stmt = $db->prepare('SELECT * FROM reservation WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }
}
