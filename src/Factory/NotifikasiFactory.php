<?php

declare(strict_types=1);

namespace App\Factory;

use InvalidArgumentException;

final class NotifikasiFactory
{
    public static function buat(string $jenis): Notifikasi
    {
        return match (strtolower(trim($jenis))) {
            'email' => new EmailNotifikasi(),
            'wa' => new WhatsappNotifikasi(),
            default => throw new InvalidArgumentException("Jenis notifikasi tidak dikenal: {$jenis}"),
        };
    }
}
