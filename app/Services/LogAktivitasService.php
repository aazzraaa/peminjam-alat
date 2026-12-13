<?php

namespace App\Services;

use App\Models\LogAktivitas;
use Illuminate\Support\Facades\Auth;

class LogAktivitasService
{
    public static function catat(string $aktivitas): void
    {
        $user = Auth::user();

        if (!$user) {
            return;
        }

        LogAktivitas::create([
            'id_user' => $user->id_user,
            'aktivitas' => $aktivitas,
            'waktu' => now(),
        ]);
    }
}