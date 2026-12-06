<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Anggota;
use App\Models\Buku;

class Peminjaman
{
    /** @var array<int, array{anggota: Anggota, buku: Buku, dipinjamPada: string}> */
    private array $riwayat = [];

    public function pinjam(Anggota $anggota, Buku $buku): string
    {
        if (!$buku->tersedia) {
            return "Gagal: Buku \"{$buku->judul}\" sedang dipinjam.";
        }

        $buku->tersedia = false;
        $waktuPinjam = date('Y-m-d H:i:s');

        $this->riwayat[] = [
            'anggota' => $anggota,
            'buku' => $buku,
            'dipinjamPada' => $waktuPinjam,
        ];

        return "Berhasil: {$anggota->nama} meminjam \"{$buku->judul}\" pada {$waktuPinjam}.";
    }

    /** @return array<int, array{anggota: Anggota, buku: Buku, dipinjamPada: string}> */
    public function getRiwayat(): array
    {
        return $this->riwayat;
    }
}
