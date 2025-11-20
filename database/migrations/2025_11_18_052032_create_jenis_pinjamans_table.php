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
        Schema::create('jenis_pinjamans', function (Blueprint $table) {
             $table->id();
             $table->string('kode', 10)->unique();
            $table->string('nama', 50);
            $table->decimal('bunga_flat', 5, 2)->nullable();
            $table->integer('lama_max')->nullable(); // bulan
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jenis_pinjamans');
    }
};
