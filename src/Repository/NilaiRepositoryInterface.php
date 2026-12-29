<?php

declare(strict_types=1);

namespace App\Repository;

interface NilaiRepositoryInterface
{
    /**
     * @return array<string, float>
     */
    public function cariByNim(string $nim): array;
}
