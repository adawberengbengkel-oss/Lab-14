<?php

declare(strict_types=1);

namespace App\Strategy;

interface StrategiNilai
{
    /**
     * @param array<string|int, float|int> $n
     */
    public function hitung(array $n): float;
}
