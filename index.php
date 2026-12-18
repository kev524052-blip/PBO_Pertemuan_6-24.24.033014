
<?php

require_once __DIR__ . '/SRC/BangunDatar.php';
require_once __DIR__ . '/SRC/Lingkaran.php';
require_once __DIR__ . '/SRC/Persegi.php';
require_once __DIR__ . '/SRC/Segitiga.php';
require_once __DIR__ . '/SRC/PersegiPanjang.php';

require_once __DIR__ . '/SRC/Notifikasi.php';
require_once __DIR__ . '/SRC/Email.php';
require_once __DIR__ . '/SRC/WhatsApp.php';
require_once __DIR__ . '/SRC/SMS.php';

// Polymorphism bangun datar
function tampilkanBangun(array $bangun): void
{
    foreach ($bangun as $b) {
        echo $b->deskripsi() . PHP_EOL;
    }
}

// Polymorphism notifikasi
function kirimSemua(array $notifikasi, string $pesan): void
{
    foreach ($notifikasi as $n) {
        echo $n->kirim($pesan) . PHP_EOL;
    }
}

echo "====================================" . PHP_EOL;
echo "    PROGRAM PBO PERTEMUAN 6" . PHP_EOL;
echo "    ABSTRACTION & POLYMORPHISM" . PHP_EOL;
echo "====================================" . PHP_EOL;

echo PHP_EOL . "=== DATA BANGUN DATAR ===" . PHP_EOL;

$bangun = [
    new Lingkaran(7),
    new Persegi(4),
    new Segitiga(6, 4, 5, 5, 6),
    new PersegiPanjang(8, 5)
];

tampilkanBangun($bangun);

echo PHP_EOL . "=== SISTEM NOTIFIKASI ===" . PHP_EOL;

$notifikasi = [
    new Email(),
    new WhatsApp(),
    new SMS()
];

kirimSemua(
    $notifikasi,
    "Selamat! Tugas PBO Pertemuan 6 telah selesai."
);

echo PHP_EOL . "=== CEK INTERFACE ===" . PHP_EOL;

$email = new Email();

var_dump($email instanceof Notifikasi);

echo "====================================" . PHP_EOL;
