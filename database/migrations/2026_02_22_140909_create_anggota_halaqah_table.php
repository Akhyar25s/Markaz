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
        Schema::create('anggota_halaqah', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_halaqah')->constrained('halaqah')->onDelete('cascade');
            $table->foreignId('id_user')->constrained('user')->onDelete('cascade');
            $table->date('tanggal_bergabung');
            $table->string('status_anggota')->default('aktif');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('anggota_halaqah');
    }
};
