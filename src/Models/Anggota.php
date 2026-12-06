<?php

declare(strict_types=1);

namespace App\Models;

use App\Traits\Timestampable;

class Anggota
{
    use Timestampable;

    public function __construct(
        public string $nama,
        public string $nim = '24.24.032832'
    ) {
        $this->touch();
    }

    public function info(): string
    {
        $waktu = $this->getCreatedAt() ?? '-';

        return "{$this->nama} (NIM: {$this->nim}) - Terdaftar: {$waktu}";
    }
}
