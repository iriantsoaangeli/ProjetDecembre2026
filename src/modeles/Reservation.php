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

    public function getById(int $id): array|null
    {
        $db = Base::ouvrir();
        return $db->query('SELECT * FROM reservation WHERE id = :id', null ,$id)->fetch();
    }
}
