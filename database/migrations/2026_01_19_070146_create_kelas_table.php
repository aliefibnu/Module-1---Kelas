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
        Schema::create('kelas', function (Blueprint $table) {
            $table->id();
            $table->string('namaKelas', 50)->nullable();
            $table->string('waliKelas', 50)->nullable();
            $table->string('ketuaKelas', 50)->nullable();
            $table->integer('kursi')->nullable();
            $table->integer('meja')->nullable();
            $table->string('gambarKelas')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kelas');
    }
};
