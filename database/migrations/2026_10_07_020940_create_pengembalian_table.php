<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengembalian', function (Blueprint $table) {
            $table->id('id_pengembalian');

            $table->foreignId('id_peminjaman')
                ->unique()
                ->constrained('peminjaman', 'id_peminjaman')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->date('tanggal_kembali');

            $table->enum('kondisi_kembali', [
                'baik',
                'rusak_ringan',
                'rusak_berat',
                'hilang'
            ]);

            $table->decimal('denda', 12, 2)->default(0);
            $table->text('keterangan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengembalian');
    }
};