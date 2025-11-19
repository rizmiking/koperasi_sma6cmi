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
        Schema::create('simpanans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('anggota_id')
                ->constrained('anggotas')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->foreignId('jenis_simpanan_id')
                ->constrained('jenis_simpanans')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->date('tanggal');
            $table->char('bulan_periode', 7)->comment('format YYYY-MM');
            $table->enum('tipe_transaksi', ['setor', 'tarik']);
            $table->decimal('nominal', 15, 2);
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
        Schema::dropIfExists('simpanans');
    }
};
