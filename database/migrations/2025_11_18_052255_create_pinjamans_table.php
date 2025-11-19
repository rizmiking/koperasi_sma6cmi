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
        Schema::create('pinjamans', function (Blueprint $table) {
             $table->id();
            $table->string('no_pinjaman', 30)->unique();
            $table->foreignId('anggota_id')
                  ->constrained('anggotas')
                  ->cascadeOnUpdate()
                  ->restrictOnDelete();
            $table->foreignId('jenis_pinjamans_id')
                  ->nullable()
                  ->constrained('jenis_pinjamans')
                  ->nullOnDelete();
            $table->date('tanggal');
            $table->decimal('pokok_pinjaman', 15, 2);
            $table->decimal('bunga_persen', 5, 2)->default(0);
            $table->integer('lama_cicilan'); // bulan
            $table->decimal('angsuran_per_bulan', 15, 2)->default(0);
            $table->enum('status', ['aktif', 'lunas', 'macet'])->default('aktif');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pinjamans');
    }
};
