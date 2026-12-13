<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use App\Models\Peminjaman;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PeminjamanController extends Controller
{
    public function index(): Response
    {
        $peminjaman = Peminjaman::with([
            'user',
            'alat.kategori',
        ])
            ->orderByRaw("
                CASE
                    WHEN status = 'menunggu' THEN 1
                    WHEN status = 'disetujui' THEN 2
                    WHEN status = 'dipinjam' THEN 3
                    WHEN status = 'selesai' THEN 4
                    WHEN status = 'ditolak' THEN 5
                    ELSE 6
                END
            ")
            ->orderByDesc('id_peminjaman')
            ->get();

        return Inertia::render('Petugas/Peminjaman', [
            'peminjaman' => $peminjaman,
        ]);
    }

    public function approve(Peminjaman $peminjaman): RedirectResponse
    {
        if ($peminjaman->status !== 'menunggu') {
            return back()->with(
                'error',
                'Peminjaman ini sudah diproses.'
            );
        }

        $alat = Alat::find($peminjaman->id_alat);

        if (!$alat) {
            return back()->with(
                'error',
                'Data alat tidak ditemukan.'
            );
        }

        if ($alat->tersedia < $peminjaman->jumlah) {
            return back()->with(
                'error',
                'Stok alat tidak mencukupi.'
            );
        }

        $peminjaman->update([
            'status' => 'disetujui',
        ]);

        return back()->with(
            'success',
            'Pengajuan peminjaman berhasil disetujui.'
        );
    }

    public function reject(
        Request $request,
        Peminjaman $peminjaman
    ): RedirectResponse {
        if ($peminjaman->status !== 'menunggu') {
            return back()->with(
                'error',
                'Peminjaman ini sudah diproses.'
            );
        }

        $peminjaman->update([
            'status' => 'ditolak',
        ]);

        return back()->with(
            'success',
            'Pengajuan peminjaman berhasil ditolak.'
        );
    }
}