<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('realisasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_kegiatan')->constrained('kegiatan')->onDelete('cascade');
            $table->string('deskripsi_target');
            $table->decimal('nilai_target', 10, 2);
            $table->decimal('nilai_realisasi', 10, 2)->default(0);
            $table->decimal('persentase_capaian', 5, 2)->default(0);
            $table->string('status_capaian')->default('belum');
            $table->date('tanggal_input');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('realisasi');
    }
};
