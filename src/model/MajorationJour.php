<?php

namespace Bungalows\model;
use Bungalows\Base;
use PDO;

class MajorationJour {
    public function getMajorationByJour(string $jour, ?PDO $db = null): int
    {
        $db = $db ?? Base::ouvrir();
        $stmt = $db->prepare('SELECT pourcentage FROM majoration_jour WHERE jour = :jour');
        $stmt->execute([':jour' => $jour]);
        return (float) $stmt->fetchColumn();
    }
}