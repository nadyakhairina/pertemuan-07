<?php

declare(strict_types=1);

require_once __DIR__ . '/vendor/autoload.php';

use App\Models\Anggota;
use App\Models\Buku;
use App\Services\Peminjaman;

$anggota = new Anggota('Nadya Khairina', '24.24.032832');
$buku1 = new Buku('Pemrograman Berorientasi Objek PHP', 'Tim PTI UMP', true);
$buku2 = new Buku('Struktur Data dan Algoritma', 'Dosen PTI', true);

$layananPinjam = new Peminjaman();

echo $anggota->info() . "\n";
echo $buku1->info() . "\n";
echo $layananPinjam->pinjam($anggota, $buku1) . "\n";
echo $layananPinjam->pinjam($anggota, $buku1) . "\n";
echo $buku1->info() . "\n";
