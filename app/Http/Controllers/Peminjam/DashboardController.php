<?php

namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $peminjaman = Peminjaman::with(['alat', 'pengembalian'])
            ->where('id_user', $user->id_user);

        $stats = [
            'menunggu' => (clone $peminjaman)->where('status', 'menunggu')->count(),
            'dipinjam' => (clone $peminjaman)->where('status', 'disetujui')->count(),
            'selesai' => (clone $peminjaman)->where('status', 'selesai')->count(),
            'ditolak' => (clone $peminjaman)->where('status', 'ditolak')->count(),
        ];

        $alatTersedia = Alat::where('tersedia', '>', 0)->count();

        $aktivitasTerbaru = (clone $peminjaman)
            ->latest('tanggal_pinjam')
            ->take(5)
            ->get();

        return Inertia::render('Peminjam/Dashboard', [
            'stats' => $stats,
            'alatTersedia' => $alatTersedia,
            'aktivitasTerbaru' => $aktivitasTerbaru,
            'namaUser' => $user->nama,
        ]);
    }
}