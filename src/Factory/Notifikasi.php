<?php

declare(strict_types=1);

namespace App\Factory;

interface Notifikasi
{
    public function kirim(string $pesan): string;
}
