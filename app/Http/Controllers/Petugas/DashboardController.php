<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Carbon\Carbon;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(): Response
    {
        $pengajuanMenunggu = Peminjaman::where(
            'status',
            'menunggu'
        )->count();

        $sedangDipinjam = Peminjaman::where(
            'status',
            'dipinjam'
        )->count();

        $pengembalianHariIni = Peminjaman::where(
            'status',
            'selesai'
        )
            ->whereHas('pengembalian', function ($query) {
                $query->whereDate(
                    'tanggal_kembali',
                    Carbon::today()
                );
            })
            ->count();

        $aktivitasTerbaru = Peminjaman::with([
            'user',
            'alat',
        ])
            ->orderBy('id_peminjaman', 'desc')
            ->take(5)
            ->get();

        return Inertia::render('Petugas/Dashboard', [
            'stats' => [
                'pengajuanMenunggu' => $pengajuanMenunggu,
                'sedangDipinjam' => $sedangDipinjam,
                'pengembalianHariIni' => $pengembalianHariIni,
            ],

            'aktivitasTerbaru' => $aktivitasTerbaru,
        ]);
    }
}