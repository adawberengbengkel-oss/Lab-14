<?php

declare(strict_types=1);

namespace App\Strategy;

final class RataRata implements StrategiNilai
{
    public function hitung(array $n): float
    {
        if ($n === []) {
            return 0.0;
        }

        $nilai = array_map(static fn($v): float => (float) $v, array_values($n));
        return array_sum($nilai) / count($nilai);
    }
}
