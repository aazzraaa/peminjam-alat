<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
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
        $pengembalian = Pengembalian::with([
            'peminjaman.user',
            'peminjaman.alat',
        ])
            ->orderByDesc('id_pengembalian')
            ->get();

        return Inertia::render('Admin/Pengembalian/Index', [
            'pengembalian' => $pengembalian,
        ]);
    }

    public function updateDenda(
        Request $request,
        Pengembalian $pengembalian
    ): RedirectResponse {
        $validated = $request->validate([
            'denda' => [
                'required',
                'numeric',
                'min:0',
            ],
        ]);

        DB::transaction(function () use ($validated, $pengembalian) {
            $pengembalian->update([
                'denda' => $validated['denda'],
            ]);
        });

        return back()->with(
            'success',
            'Denda berhasil ditetapkan.'
        );
    }
}