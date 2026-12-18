<?php

namespace Bungalows\model;

use Bungalows\Base;

class Bungalow {
    public function getAll(): array|null
    {
        $db = Base::ouvrir();
        return $db->query('SELECT * FROM bungalow')->fetchAll();
    }

    public function getById(int $id): array|null
    {
        $db = Base::ouvrir();
        return $db->query('SELECT * FROM bungalow WHERE id = :id', null ,$id)->fetch();
    }

    public function getCapaciteById(int $id): int
    {
        $db = Base::ouvrir();
        return (int) $db->query('SELECT capacite FROM bungalow WHERE id = :id', null ,$id)->fetchColumn();
    }
}

?>