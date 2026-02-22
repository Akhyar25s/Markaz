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
        Schema::create('halaqah', function (Blueprint $table) {
            $table->id();
            $table->string('nama_halaqah');
            $table->foreignId('alamat_id')->constrained('alamat')->onDelete('cascade');
            $table->foreignId('id_pembina')->constrained('user')->onDelete('cascade');
            $table->date('tanggal_dibuat');
            $table->string('status')->default('aktif');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('halaqah');
    }
};
