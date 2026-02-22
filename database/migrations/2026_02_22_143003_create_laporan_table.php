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
        Schema::create('laporan', function (Blueprint $table) {
            $table->id('id_laporan');
            $table->unsignedBigInteger('id_halaqah');
            $table->unsignedBigInteger('id_periode');
            $table->integer('total_kegiatan');
            $table->decimal('rata_rata_capaian', 5, 2);
            $table->dateTime('tanggal_generate');
            $table->unsignedBigInteger('dibuat_oleh');
            $table->timestamps();

            $table->foreign('id_halaqah')->references('id')->on('halaqah')->onDelete('cascade');
            $table->foreign('id_periode')->references('id_periode')->on('periode')->onDelete('cascade');
            $table->foreign('dibuat_oleh')->references('id')->on('user')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporan');
    }
};
