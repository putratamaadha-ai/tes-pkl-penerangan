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
        Schema::create('penerangan', function (Blueprint $table) {
        $table->id();
        $table->foreignId('kelurahan_id')->constrained('kelurahan')->restrictOnDelete();
        $table->string('nama_jalan', 150);
        $table->string('kondisi', 30);
        $table->text('keterangan')->nullable();
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penerangan');
    }
};
