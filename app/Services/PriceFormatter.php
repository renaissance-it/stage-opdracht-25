<?php

namespace App\Services;

class PriceFormatter
{
    /**
     * Formatteer een bedrag in centen naar euro's
     */
    public static function format(int $cents, bool $withSymbol = true): string
    {
        $formatted = number_format($cents / 100, 2, ',', '.');

        return $withSymbol ? '€ ' . $formatted : $formatted;
    }
}
