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
        Schema::create('angsurans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pinjaman_id')
                  ->constrained('pinjamans')
                  ->cascadeOnUpdate()
                  ->restrictOnDelete();
            $table->date('tanggal_bayar');
            $table->integer('cicilan_ke');
            $table->decimal('angsuran_pokok', 15, 2)->default(0);
            $table->decimal('angsuran_jasa', 15, 2)->default(0);
            $table->decimal('denda', 15, 2)->default(0);
            $table->decimal('total_bayar', 15, 2);
            $table->string('keterangan', 150)->nullable();
            $table->foreignId('created_by')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('angsurans');
    }
};