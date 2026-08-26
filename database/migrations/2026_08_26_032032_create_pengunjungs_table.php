<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengunjungs', function (Blueprint $table) {
            $table->id('id_pengunjung');
            $table->string('nisn_nip', 32);
            $table->string('nama', 100);
            $table->string('kelas_jabatan', 100);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengunjungs');
    }
};