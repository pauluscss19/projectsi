<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('pegawais')) {
            Schema::create('pegawais', function (Blueprint $table) {
                $table->id();
                $table->string('nama_pegawai');
                $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan']);
                $table->enum('pendidikan_terakhir', ['SD', 'SMP', 'SMA/SMK', 'D3', 'S1', 'S2', 'S3']);
                $table->date('tanggal_lahir');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pegawais');
    }
};