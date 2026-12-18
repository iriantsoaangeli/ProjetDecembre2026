<?php
declare(strict_types=1);

namespace Bungalows;

use DateTimeImmutable;

/**
 * Outils de dates fournis aux étudiants. Toutes les dates sont des chaînes « AAAA-MM-JJ ».
 */
final class Dates
{
    /** Retourne la date, ou null si le texte n'est pas une vraie date (ex. 2027-02-30). */
    public static function lire(string $texte): ?DateTimeImmutable
    {
        $d = DateTimeImmutable::createFromFormat('!Y-m-d', $texte);
        if ($d === false || $d->format('Y-m-d') !== $texte) {
            return null;
        }
        return $d;
    }

    /** Nombre de jours de $de à $a (négatif si $a est avant $de). */
    public static function ecartJours(string $de, string $a): int
    {
        return (int) self::lire($de)->diff(self::lire($a))->format('%r%a');
    }

    /** Ajoute (ou retire) des jours à une date. */
    public static function ajouter(string $date, int $jours): string
    {
        return self::lire($date)->modify(($jours >= 0 ? '+' : '') . $jours . ' day')->format('Y-m-d');
    }

    /**
     * Liste des nuits d'un séjour : de l'arrivée (incluse) au départ (exclu).
     * nuits('2027-01-10', '2027-01-12') donne ['2027-01-10', '2027-01-11'].
     */
    public static function nuits(string $arrivee, string $depart): array
    {
        $liste = [];
        for ($n = $arrivee; $n < $depart; $n = self::ajouter($n, 1)) {
            $liste[] = $n;
        }
        return $liste;
    }

    /**
     * Verifie si la date n'est pas dans le passé (aujourd'hui inclus).
     */
    public static function isPasDansLePasse(string $date, ?string $aujourdhui = null): bool
    {
        // $aujourdhui : date du jour simulée (« AAAA-MM-JJ ») ; par défaut, la vraie date du jour.
        $jour = $aujourdhui !== null ? self::lire($aujourdhui) : new DateTimeImmutable('today');
        return self::lire($date) >= $jour;
    }

    /**
     * Verifie si les deux dates sont le même jour.
     */
    public static function isMemeJour(string $date1, string $date2): bool
    {
        $t1 = strtotime($date1);
        $t2 = strtotime($date2);
        if ($t1 === false || $t2 === false) {
            return false;
        }
        return date('Y-m-d', $t1) === date('Y-m-d', $t2);
    }

    /**
     * Verifie si la date est valide (ex. 2027-02-30 n'est pas valide).
     */
    public static function isDateValide(string $date): bool
    {
        return self::lire($date) !== null;
    }

    /**
     * Verifie si la date de départ est avant la date d'arrivée.
     */
    public static function isDepartAvantArrivee(string $arrivee, string $depart): bool
    {
        return self::lire($depart) < self::lire($arrivee);
    }

    /**
     * Verifie si la nuit est en haute saison (R5, bornes incluses) :
     * du 15 juillet au 15 septembre, et du 15 décembre au 5 janvier.
     * On compare « MM-JJ » comme des chaînes, l'année ne compte pas.
     */
    public static function isDateChaude(string $date): bool
    {
        $moisJour = substr($date, 5);
        $ete = $moisJour >= '07-15' && $moisJour <= '09-15';
        // Cette période passe d'une année à l'autre : c'est un « ou », pas un « et ».
        $noel = $moisJour >= '12-15' || $moisJour <= '01-05';
        return $ete || $noel;
    }
    public static function isDateChaudeArray(string $debut , string $fin): bool
    {
        for ($date = $debut; $date < $fin; $date = self::ajouter($date, 1)) {
            if (self::isDateChaude($date)) {
                return true;
            }
        }
        return false;
    }
}
