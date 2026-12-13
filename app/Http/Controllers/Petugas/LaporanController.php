<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Inertia\Inertia;
use Inertia\Response;

class LaporanController extends Controller
{
    public function index(): Response
    {
        $peminjaman = Peminjaman::with([
            'user',
            'alat.kategori',
            'pengembalian',
        ])
            ->orderByDesc('id_peminjaman')
            ->get();

        $totalPeminjaman = $peminjaman->count();

        $totalDisetujui = $peminjaman
            ->where('status', 'disetujui')
            ->count();

        $totalDipinjam = $peminjaman
            ->where('status', 'dipinjam')
            ->count();

        $totalSelesai = $peminjaman
            ->where('status', 'selesai')
            ->count();

        $totalDitolak = $peminjaman
            ->where('status', 'ditolak')
            ->count();

        $totalDenda = $peminjaman->sum(function ($item) {
            return $item->pengembalian?->denda ?? 0;
        });

        return Inertia::render('Petugas/Laporan', [
            'peminjaman' => $peminjaman,
            'stats' => [
                'totalPeminjaman' => $totalPeminjaman,
                'totalDisetujui' => $totalDisetujui,
                'totalDipinjam' => $totalDipinjam,
                'totalSelesai' => $totalSelesai,
                'totalDitolak' => $totalDitolak,
                'totalDenda' => $totalDenda,
            ],
        ]);
    }
}