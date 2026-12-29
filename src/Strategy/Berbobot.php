<?php

declare(strict_types=1);

namespace App\Strategy;

final class Berbobot implements StrategiNilai
{
    public function hitung(array $n): float
    {
        $tugas = (float) ($n['tugas'] ?? $n[0] ?? 0);
        $uts   = (float) ($n['uts']   ?? $n[1] ?? 0);
        $uas   = (float) ($n['uas']   ?? $n[2] ?? 0);

        return ($tugas * 0.30) + ($uts * 0.30) + ($uas * 0.40);
    }
}
