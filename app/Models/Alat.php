<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Alat extends Model
{
    protected $table = 'alat';

    protected $primaryKey = 'id_alat';

    protected $fillable = [
        'id_kategori',
        'kode_alat',
        'nama_alat',
        'jumlah',
        'tersedia',
        'kondisi',
        'deskripsi',
        'gambar',
    ];

    protected $casts = [
        'jumlah' => 'integer',
        'tersedia' => 'integer',
    ];

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(
            Kategori::class,
            'id_kategori',
            'id_kategori'
        );
    }

    public function peminjaman(): HasMany
    {
        return $this->hasMany(
            Peminjaman::class,
            'id_alat',
            'id_alat'
        );
    }
}