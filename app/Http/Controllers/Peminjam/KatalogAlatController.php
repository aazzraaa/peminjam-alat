<?php

namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use Illuminate\Http\Request;
use Inertia\Inertia;

class KatalogAlatController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $alat = Alat::with('kategori')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_alat', 'like', "%{$search}%")
                        ->orWhere('kode_alat', 'like', "%{$search}%")
                        ->orWhere('deskripsi', 'like', "%{$search}%");
                });
            })
            ->latest('id_alat')
            ->paginate(9)
            ->withQueryString();

        return Inertia::render('Peminjam/Alat/Index', [
            'alat' => $alat,
            'filters' => [
                'search' => $search,
            ],
        ]);
    }
}