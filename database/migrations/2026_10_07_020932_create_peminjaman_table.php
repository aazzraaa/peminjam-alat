<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peminjaman', function (Blueprint $table) {
            $table->id('id_peminjaman');

            $table->foreignId('id_user')
                ->constrained('user', 'id_user')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->foreignId('id_alat')
                ->constrained('alat', 'id_alat')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->date('tanggal_pinjam');
            $table->date('tanggal_rencana_kembali');
            $table->integer('jumlah');

            $table->enum('status', [
                'menunggu',
                'disetujui',
                'ditolak',
                'dipinjam',
                'selesai'
            ])->default('menunggu');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peminjaman');
    }
};