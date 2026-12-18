<?php

namespace Bungalows\test;

use Bungalows\Dates;

class DatesTest
{
    /** Vrai si la nuit est en haute saison (R5). */
    public function testIsDateChaude(string $date): bool
    {
        return Dates::isDateChaude($date);
    }

    /** Vrai si au moins une nuit de $debut (inclus) à $fin (exclu) est en haute saison. */
    public function testIsDateChaudeArray(string $debut, string $fin): bool
    {
        return Dates::isDateChaudeArray($debut, $fin);
    }
}
