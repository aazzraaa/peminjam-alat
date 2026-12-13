<?php
namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $peminjaman = Peminjaman::with(['alat.kategori'])
            ->where('id_user', $request->user()->id_user)
            ->latest()
            ->paginate(10);

        return Inertia::render('Peminjam/Peminjaman/Index', [
            'peminjaman' => $peminjaman,
        ]);
    }

    public function create()
    {
        $alat = Alat::with('kategori')
            ->where('tersedia', '>', 0)
            ->orderBy('nama_alat')
            ->get();

        return Inertia::render('Peminjam/Peminjaman/Create', [
            'daftarAlat' => $alat,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_alat' => ['required', 'integer', 'exists:alat,id_alat'],
            'tanggal_pinjam' => ['required', 'date', 'after_or_equal:today'],
            'tanggal_rencana_kembali' => [
                'required',
                'date',
                'after_or_equal:tanggal_pinjam',
            ],
            'jumlah' => ['required', 'integer', 'min:1'],
        ]);

        DB::transaction(function () use ($validated, $request) {
            $alat = Alat::where('id_alat', $validated['id_alat'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($alat->tersedia < $validated['jumlah']) {
                throw ValidationException::withMessages([
                    'jumlah' => 'Stok tersedia hanya ' . $alat->tersedia . ' unit.',
                ]);
            }

            Peminjaman::create([
                'id_user' => $request->user()->id_user,
                'id_alat' => $alat->id_alat,
                'tanggal_pinjam' => $validated['tanggal_pinjam'],
                'tanggal_rencana_kembali' => $validated['tanggal_rencana_kembali'],
                'jumlah' => $validated['jumlah'],
                'status' => 'menunggu',
            ]);
        });

        return redirect()
            ->route('peminjam.peminjaman.index')
            ->with('success', 'Pengajuan peminjaman berhasil dikirim.');
    }
}