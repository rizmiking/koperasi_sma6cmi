<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\JenisSimpananController;
use App\Http\Controllers\SimpananController;
use App\Http\Controllers\RekapSimpananController;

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

Route::get('/rekap_simpanan', [RekapSimpananController::class, 'index'])
    ->name('rekap_simpanan.index');

