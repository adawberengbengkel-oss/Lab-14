<?php

declare(strict_types=1);

require_once __DIR__ . '/src/autoload.php';

use App\Factory\NotifikasiFactory;
use App\Strategy\Berbobot;
use App\Strategy\Rapor;
use App\Strategy\RataRata;

$wa = NotifikasiFactory::buat('wa');
echo $wa->kirim('Nilai siap') . PHP_EOL;

try {
    NotifikasiFactory::buat('sms');
} catch (InvalidArgumentException $e) {
    echo 'Error: ' . $e->getMessage() . PHP_EOL;
}

$raporRata = new Rapor(new RataRata());
echo 'Rata-rata [80, 90, 100] = ' . $raporRata->nilaiAkhir([80, 90, 100]) . PHP_EOL;

$raporBobot = new Rapor(new Berbobot());
echo 'Berbobot (80, 70, 90) = ' . $raporBobot->nilaiAkhir([
    'tugas' => 80,
    'uts' => 70,
    'uas' => 90,
]) . PHP_EOL;
