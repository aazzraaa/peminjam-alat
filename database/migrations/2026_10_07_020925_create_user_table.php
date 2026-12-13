<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user', function (Blueprint $table) {
            $table->id('id_user');

            $table->string('username', 50)->unique();
            $table->string('password');
            $table->string('nama', 100);

            $table->enum('role', [
                'admin',
                'petugas',
                'peminjam'
            ]);

            $table->enum('status', [
                'aktif',
                'nonaktif'
            ])->default('aktif');

            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user');
    }
};