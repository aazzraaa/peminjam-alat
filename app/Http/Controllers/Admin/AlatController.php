<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use App\Models\Kategori;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class AlatController extends Controller
{
    public function index(): Response
    {
        $alat = Alat::with('kategori')
            ->orderBy('id_alat', 'desc')
            ->get();

        $kategori = Kategori::orderBy('nama_kategori')->get();

        return Inertia::render('Admin/Alat/Index', [
            'alat' => $alat,
            'kategori' => $kategori,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id_kategori' => ['required', 'exists:kategori,id_kategori'],
            'kode_alat' => ['required', 'string', 'max:50', 'unique:alat,kode_alat'],
            'nama_alat' => ['required', 'string', 'max:100'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'kondisi' => ['required', 'in:baik,rusak_ringan,rusak_berat'],
            'deskripsi' => ['nullable', 'string', 'max:255'],

            'gambar_url' => ['nullable', 'url', 'max:2048'],
            'gambar_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $gambar = null;

        if ($request->hasFile('gambar_file')) {
            $gambar = $request->file('gambar_file')->store('alat', 'public');
        } elseif (!empty($validated['gambar_url'])) {
            $gambar = $validated['gambar_url'];
        }

        Alat::create([
            'id_kategori' => $validated['id_kategori'],
            'kode_alat' => $validated['kode_alat'],
            'nama_alat' => $validated['nama_alat'],
            'jumlah' => $validated['jumlah'],
            'tersedia' => $validated['jumlah'],
            'kondisi' => $validated['kondisi'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'gambar' => $gambar,
        ]);

        return redirect()
            ->route('admin.alat.index')
            ->with('success', 'Data alat berhasil ditambahkan.');
    }

    public function update(Request $request, Alat $alat): RedirectResponse
    {
        $validated = $request->validate([
            'id_kategori' => ['required', 'exists:kategori,id_kategori'],

            'kode_alat' => [
                'required',
                'string',
                'max:50',
                'unique:alat,kode_alat,' . $alat->id_alat . ',id_alat',
            ],

            'nama_alat' => ['required', 'string', 'max:100'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'kondisi' => ['required', 'in:baik,rusak_ringan,rusak_berat'],
            'deskripsi' => ['nullable', 'string', 'max:255'],

            'gambar_url' => ['nullable', 'url', 'max:2048'],
            'gambar_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $jumlahLama = $alat->jumlah;
        $tersediaLama = $alat->tersedia;
        $jumlahBaru = $validated['jumlah'];

        $selisihJumlah = $jumlahBaru - $jumlahLama;
        $tersediaBaru = $tersediaLama + $selisihJumlah;

        if ($tersediaBaru < 0) {
            return back()->with(
                'error',
                'Jumlah alat tidak dapat dikurangi karena sebagian alat sedang dipinjam.'
            );
        }

        if ($tersediaBaru > $jumlahBaru) {
            $tersediaBaru = $jumlahBaru;
        }

        $data = [
            'id_kategori' => $validated['id_kategori'],
            'kode_alat' => $validated['kode_alat'],
            'nama_alat' => $validated['nama_alat'],
            'jumlah' => $jumlahBaru,
            'tersedia' => $tersediaBaru,
            'kondisi' => $validated['kondisi'],
            'deskripsi' => $validated['deskripsi'] ?? null,
        ];

        /*
        |--------------------------------------------------------------------------
        | GAMBAR
        |--------------------------------------------------------------------------
        */

        // Jika upload gambar baru
        if ($request->hasFile('gambar_file')) {

            // Hapus gambar lokal lama jika ada
            if (
                $alat->gambar &&
                !filter_var($alat->gambar, FILTER_VALIDATE_URL)
            ) {
                Storage::disk('public')->delete($alat->gambar);
            }

            $data['gambar'] = $request
                ->file('gambar_file')
                ->store('alat', 'public');
        }

        // Jika memasukkan URL gambar baru
        elseif (!empty($validated['gambar_url'])) {

            // Hapus file lokal lama jika sebelumnya menggunakan upload
            if (
                $alat->gambar &&
                !filter_var($alat->gambar, FILTER_VALIDATE_URL)
            ) {
                Storage::disk('public')->delete($alat->gambar);
            }

            $data['gambar'] = $validated['gambar_url'];
        }

        // Jika tidak mengirim gambar baru,
        // gambar lama TETAP dipertahankan.

        $alat->update($data);

        return redirect()
            ->route('admin.alat.index')
            ->with('success', 'Data alat berhasil diperbarui.');
    }

    public function destroy(Alat $alat): RedirectResponse
    {
        if ($alat->peminjaman()->exists()) {
            return back()->with(
                'error',
                'Data alat tidak dapat dihapus karena sudah memiliki riwayat peminjaman.'
            );
        }

        if (
            $alat->gambar &&
            !filter_var($alat->gambar, FILTER_VALIDATE_URL)
        ) {
            Storage::disk('public')->delete($alat->gambar);
        }

        $alat->delete();

        return redirect()
            ->route('admin.alat.index')
            ->with('success', 'Data alat berhasil dihapus.');
    }
}