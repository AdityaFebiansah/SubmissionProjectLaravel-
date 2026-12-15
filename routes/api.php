<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Response;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\PeminjamanController;

Route::get('/Apipenjualan', [PenjualanController::class, 'listData']);
Route::controller(PeminjamanController::class)->group(function () {
    Route::get('/inner', 'apiInner');
    Route::get('/left', 'apiLeft');
    Route::get('/right', 'apiRight');
    Route::get('/aktif', 'apiAktif');
    Route::get('/jumlah', 'apiJumlah');
});
