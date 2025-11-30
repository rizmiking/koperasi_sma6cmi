<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\JenisSimpananController;
use App\Http\Controllers\SimpananController;
use App\Http\Controllers\RekapSimpananController;
use App\Http\Controllers\PinjamanController;
use App\Http\Controllers\JenisPinjamanController;
use App\Http\Controllers\AngsuranController;
// routes/web.php
use App\Http\Controllers\DashboardController;


Route::get('/', function () {
    return view('layouts.app');
});

Route::resource('anggota', AnggotaController::class)->parameters([
    'anggota' => 'anggota',
]);

Route::resource('jenis_simpanan', JenisSimpananController::class)->parameters([
    'jenis_simpanan' => 'jenis_simpanan',
]);

Route::resource('simpanan', SimpananController::class)->parameters([
    'simpanan' => 'simpanan',
]);

Route::get('/simpanan/{simpanan}/struk', [SimpananController::class, 'struk'])
    ->name('simpanan.struk');

Route::get('/rekap_simpanan', [RekapSimpananController::class, 'index'])
    ->name('rekap_simpanan.index');


Route::resource('pinjaman', PinjamanController::class)->parameters([
    'pinjaman' => 'pinjaman',
]);

Route::resource('jenis_pinjaman', JenisPinjamanController::class)->parameters([
    'jenis_pinjaman' => 'jenis_pinjaman',
]);

Route::resource('angsuran', AngsuranController::class)->parameters([
    'angsuran' => 'angsuran',
]);

Route::get('/angsuran/{angsuran}/struk', [AngsuranController::class, 'struk'])
    ->name('angsuran.struk');



Route::get('/', [DashboardController::class, 'index'])
    ->name('dashboard.index');
