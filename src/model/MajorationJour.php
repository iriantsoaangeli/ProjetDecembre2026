<?php

namespace Bungalows\model;
use Bungalows\Base;

class MajorationJour {
    public function getMajorationByJour(string $jour): int
    {
        $db = Base::ouvrir();
        $stmt = $db->prepare('SELECT pourcentage FROM majoration_jour WHERE jour = :jour');
        $stmt->execute([':jour' => $jour]);
        return (float) $stmt->fetchColumn();
    }
}