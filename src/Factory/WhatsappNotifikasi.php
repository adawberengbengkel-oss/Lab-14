<?php

declare(strict_types=1);

namespace App\Factory;

final class WhatsappNotifikasi implements Notifikasi
{
    public function kirim(string $pesan): string
    {
        return "WA terkirim: {$pesan}";
    }
}
