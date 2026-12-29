<?php

declare(strict_types=1);

namespace App\Strategy;

final class Rapor
{
    public function __construct(private StrategiNilai $strategi)
    {
    }

    public function setStrategi(StrategiNilai $strategi): void
    {
        $this->strategi = $strategi;
    }

    /**
     * @param array<string|int, float|int> $n
     */
    public function nilaiAkhir(array $n): float
    {
        return $this->strategi->hitung($n);
    }
}
