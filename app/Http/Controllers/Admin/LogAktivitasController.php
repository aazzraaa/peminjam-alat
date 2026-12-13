<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LogAktivitas;
use Inertia\Inertia;
use Inertia\Response;

class LogAktivitasController extends Controller
{
    public function index(): Response
    {
        $logAktivitas = LogAktivitas::with('user')
            ->orderBy('waktu', 'desc')
            ->get();

        return Inertia::render('Admin/LogAktivitas/Index', [
            'logAktivitas' => $logAktivitas,
        ]);
    }
}