<?php

namespace App\Support;

use App\Models\Permintaan;

class KodePermintaan
{
    public static function baru(): string
    {
        $nomor = (int) Permintaan::max('id') + 1;

        do {
            $kode = sprintf('KS%02d', $nomor++);
        } while (Permintaan::where('kode', $kode)->exists());

        return $kode;
    }
}