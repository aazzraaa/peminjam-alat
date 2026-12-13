<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Peminjaman extends Model
{
    protected $table = 'peminjaman';

    protected $primaryKey = 'id_peminjaman';

    protected $fillable = [
        'id_user',
        'id_alat',
        'tanggal_pinjam',
        'tanggal_rencana_kembali',
        'jumlah',
        'status',
    ];

    protected $casts = [
        'tanggal_pinjam' => 'date',
        'tanggal_rencana_kembali' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'id_user',
            'id_user'
        );
    }

    public function alat(): BelongsTo
    {
        return $this->belongsTo(
            Alat::class,
            'id_alat',
            'id_alat'
        );
    }

    public function pengembalian(): HasOne
    {
        return $this->hasOne(
            Pengembalian::class,
            'id_peminjaman',
            'id_peminjaman'
        );
    }
}