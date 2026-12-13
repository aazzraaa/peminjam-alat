<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class PengembalianController extends Controller
{
    public function index(): Response
    {
        $peminjaman = Peminjaman::with([
            'user',
            'alat.kategori',
            'pengembalian',
        ])
            ->where('status', 'dipinjam')
            ->orderByDesc('id_peminjaman')
            ->get();

        $riwayat = Pengembalian::with([
            'peminjaman.user',
            'peminjaman.alat',
        ])
            ->orderByDesc('id_pengembalian')
            ->take(20)
            ->get();

        return Inertia::render('Petugas/Pengembalian', [
            'peminjaman' => $peminjaman,
            'riwayat' => $riwayat,
        ]);
    }

    public function store(
        Request $request,
        Peminjaman $peminjaman
    ): RedirectResponse {
        $validated = $request->validate([
            'tanggal_kembali' => [
                'required',
                'date',
            ],

            'kondisi_kembali' => [
                'required',
                'in:baik,rusak_ringan,rusak_berat,hilang',
            ],

            'keterangan' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        if ($peminjaman->status !== 'dipinjam') {
            return back()->with(
                'error',
                'Peminjaman ini tidak dapat diproses karena statusnya bukan sedang dipinjam.'
            );
        }

        if ($peminjaman->pengembalian) {
            return back()->with(
                'error',
                'Peminjaman ini sudah memiliki data pengembalian.'
            );
        }

        DB::transaction(function () use ($validated, $peminjaman) {

            /*
             * Petugas hanya mencatat proses pengembalian.
             *
             * Denda TIDAK dihitung di sini.
             * Denda akan ditentukan oleh Admin.
             */
            Pengembalian::create([
                'id_peminjaman' => $peminjaman->id_peminjaman,
                'tanggal_kembali' => $validated['tanggal_kembali'],
                'kondisi_kembali' => $validated['kondisi_kembali'],
                'denda' => 0,
                'keterangan' => $validated['keterangan'] ?? null,
            ]);

            $peminjaman->update([
                'status' => 'selesai',
            ]);

            $alat = Alat::find($peminjaman->id_alat);

            if ($alat) {
                $alat->increment(
                    'tersedia',
                    $peminjaman->jumlah
                );
            }
        });

        return back()->with(
            'success',
            'Pengembalian berhasil dicatat. Denda akan ditentukan oleh Admin.'
        );
    }
}