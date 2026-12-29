<?php

declare(strict_types=1);

namespace App\Factory;

final class EmailNotifikasi implements Notifikasi
{
    public function kirim(string $pesan): string
    {
        return "Email terkirim: {$pesan}";
    }
}
