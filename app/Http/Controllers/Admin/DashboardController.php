<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use App\Models\Kategori;
use App\Models\LogAktivitas;
use App\Models\Peminjaman;
use App\Models\User;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Dashboard', [
            'stats' => [
                'totalUser' => User::count(),
                'totalAlat' => Alat::count(),
                'totalKategori' => Kategori::count(),
                'peminjamanAktif' => Peminjaman::whereIn('status', [
                    'menunggu',
                    'disetujui',
                    'dipinjam',
                ])->count(),
            ],

            'aktivitasTerbaru' => LogAktivitas::with('user')
                ->latest('waktu')
                ->take(5)
                ->get(),
        ]);
    }
}