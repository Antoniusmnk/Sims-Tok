<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Pengguna;

class AuditLogger
{
    public static function catat(?Pengguna $pengguna, string $aktivitas, ?string $dataRef = null): void
    {
        if (! $pengguna) {
            return;
        }

        AuditLog::create([
            'id_pengguna' => $pengguna->id_pengguna,
            'waktu' => now(),
            'aktivitas' => $aktivitas,
            'data_ref' => $dataRef,
        ]);
    }
}
