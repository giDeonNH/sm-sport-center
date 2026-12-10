<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('pengguna')) {
            Schema::create('pengguna', function (Blueprint $table) {
                $table->id('id_pengguna');
                $table->string('nama', 100);
                $table->string('email', 100)->unique();
                $table->string('no_hp', 20);
                $table->string('password');
                $table->string('role', 20)->default('pelanggan');
            });
        }

        if (!Schema::hasTable('lapangan')) {
            Schema::create('lapangan', function (Blueprint $table) {
                $table->id('id_lapangan');
                $table->string('nama_lapangan', 100);
                $table->string('jenis_lapangan', 50);
                $table->unsignedBigInteger('tarif_per_jam');
                $table->string('status', 30)->default('Tersedia');
            });
        }

        if (!Schema::hasTable('reservasi')) {
            Schema::create('reservasi', function (Blueprint $table) {
                $table->id('id_reservasi');
                $table->unsignedBigInteger('id_pengguna');
                $table->unsignedBigInteger('id_lapangan');
                $table->date('tanggal');
                $table->time('jam_mulai');
                $table->time('jam_selesai');
                $table->string('status', 30)->default('Dikonfirmasi');
                $table->string('status_bayar', 30)->default('Belum Bayar');
                $table->unsignedBigInteger('total_bayar')->default(0);

                $table->foreign('id_pengguna')
                    ->references('id_pengguna')
                    ->on('pengguna')
                    ->cascadeOnDelete();

                $table->foreign('id_lapangan')
                    ->references('id_lapangan')
                    ->on('lapangan')
                    ->cascadeOnDelete();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('reservasi');
        Schema::dropIfExists('lapangan');
        Schema::dropIfExists('pengguna');
    }
};