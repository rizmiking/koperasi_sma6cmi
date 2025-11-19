<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\JenisSimpananController;

Route::get('/', function () {
    return view('layouts.app');
});

Route::resource('anggota', AnggotaController::class)->parameters([
    'anggota' => 'anggota',
]);

Route::resource('jenis_simpanan', JenisSimpananController::class)->parameters([
    'jenis_simpanan' => 'jenis_simpanan',
]);

