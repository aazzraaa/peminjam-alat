<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class PeminjamanController extends Controller
{
    public function index(): Response
    {
        $peminjaman = Peminjaman::with(['user', 'alat'])
            ->orderBy('id_peminjaman', 'desc')
            ->get();

        $users = User::where('role', 'peminjam')
            ->where('status', 'aktif')
            ->orderBy('nama')
            ->get();

        $alat = Alat::where('tersedia', '>', 0)
            ->orderBy('nama_alat')
            ->get();

        return Inertia::render('Admin/Peminjaman/Index', [
            'peminjaman' => $peminjaman,
            'users' => $users,
            'alat' => $alat,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id_user' => ['required', 'exists:user,id_user'],
            'id_alat' => ['required', 'exists:alat,id_alat'],
            'tanggal_pinjam' => ['required', 'date'],
            'tanggal_rencana_kembali' => ['required', 'date', 'after_or_equal:tanggal_pinjam'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'status' => ['required', 'in:menunggu,disetujui,ditolak,dipinjam,selesai'],
        ]);

        $alat = Alat::findOrFail($validated['id_alat']);

        if ($validated['jumlah'] > $alat->tersedia) {
            return back()->with('error', 'Jumlah alat yang tersedia tidak mencukupi.');
        }

        DB::transaction(function () use ($validated, $alat) {
            Peminjaman::create($validated);

            if (in_array($validated['status'], ['disetujui', 'dipinjam'])) {
                $alat->decrement('tersedia', $validated['jumlah']);
            }
        });

        return redirect()
            ->route('admin.peminjaman.index')
            ->with('success', 'Data peminjaman berhasil ditambahkan.');
    }

    public function update(Request $request, Peminjaman $peminjaman): RedirectResponse
    {
        $validated = $request->validate([
            'id_user' => ['required', 'exists:user,id_user'],
            'id_alat' => ['required', 'exists:alat,id_alat'],
            'tanggal_pinjam' => ['required', 'date'],
            'tanggal_rencana_kembali' => ['required', 'date', 'after_or_equal:tanggal_pinjam'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'status' => ['required', 'in:menunggu,disetujui,ditolak,dipinjam,selesai'],
        ]);

        DB::transaction(function () use ($validated, $peminjaman) {
            $alatLama = Alat::findOrFail($peminjaman->id_alat);

            $statusAktifLama = in_array(
                $peminjaman->status,
                ['disetujui', 'dipinjam']
            );

            $statusAktifBaru = in_array(
                $validated['status'],
                ['disetujui', 'dipinjam']
            );

            if ($statusAktifLama) {
                $alatLama->increment('tersedia', $peminjaman->jumlah);
            }

            $alatBaru = Alat::findOrFail($validated['id_alat']);

            if ($statusAktifBaru) {
                if ($alatBaru->tersedia < $validated['jumlah']) {
                    throw new \Exception(
                        'Jumlah alat yang tersedia tidak mencukupi.'
                    );
                }

                $alatBaru->decrement('tersedia', $validated['jumlah']);
            }

            $peminjaman->update($validated);
        });

        return redirect()
            ->route('admin.peminjaman.index')
            ->with('success', 'Data peminjaman berhasil diperbarui.');
    }

    public function destroy(Peminjaman $peminjaman): RedirectResponse
    {
        DB::transaction(function () use ($peminjaman) {
            if (in_array($peminjaman->status, ['disetujui', 'dipinjam'])) {
                $alat = Alat::findOrFail($peminjaman->id_alat);

                $alat->increment('tersedia', $peminjaman->jumlah);
            }

            $peminjaman->delete();
        });

        return redirect()
            ->route('admin.peminjaman.index')
            ->with('success', 'Data peminjaman berhasil dihapus.');
    }
}