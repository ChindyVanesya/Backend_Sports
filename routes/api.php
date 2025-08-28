<?php

// namespace App\Http\Controllers\Login;

use App\Http\Controllers\AuthController;

use App\Http\Controllers\AuthKategori;
use App\Http\Controllers\AuthLapangan;
use App\Http\Controllers\AuthMetode;
use App\Http\Controllers\AuthPembayaran;
use App\Http\Controllers\AuthPenyewaan;
use Illuminate\Auth\Events\Login;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/


Route::prefix('auth')->group(function () {
Route::post('/register', [AuthController::class,'registrasi']);
Route::post('/login', [AuthController::class,'login']);
});

Route::middleware('auth:api')->group(function () {
    Route::get('/user-list', [AuthController::class, 'index']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/refresh', [AuthController::class, 'refresh']);

});

Route::middleware('auth:api')->group(function () {
    Route::get('/kategori-list', [AuthKategori::class, 'index']);
    Route::post('/kategori', [AuthKategori::class, 'addKategori']);
    Route::put('/kategori/{id}', [AuthKategori::class, 'update']);
    Route::delete('/kategori/{id}', [AuthKategori::class, 'delete']);
    
});

Route::middleware('auth:api')->group(function () {
    Route::get('/metode-list',  [AuthMetode::class, 'index']);
    Route::get('/metode/{id}',  [AuthLapangan::class, 'show']);
    Route::post('/metode', [AuthMetode::class, 'addMetode']);
    Route::put('/metode/{id}', [AuthMetode::class, 'update']);
    Route::delete('/metode/{id}', [AuthMetode::class, 'delete']);
    
});


Route::middleware('auth:api')->group(function () {
    Route::get('/lapangan-list', [AuthLapangan::class, 'index']);
    Route::get('/lapangan/{id}',[AuthLapangan::class, 'show']);
    Route::post('/lapangan', [AuthLapangan::class, 'addLapangan']);
    Route::put('/lapangan/{id}', [AuthLapangan::class, 'update']);
    Route::delete('/lapangan/{id}', [AuthLapangan::class, 'delete']);
    
});


Route::middleware('auth:api')->group(function () {
    Route::get('/penyewaan-list',  [AuthPenyewaan::class, 'index']);
    Route::get('/penyewaan/{id}',  [AuthLapangan::class, 'show']);
    Route::post('/penyewaan', [AuthPenyewaan::class, 'addPenyewaan']);
    Route::put('/penyewaan/{id}', [AuthPenyewaan::class, 'update']);
    Route::delete('/penyewaan/{id}', [AuthPenyewaan::class, 'delete']);
    
});


Route::middleware('auth:api')->group(function () {
    Route::get('/pembayaran-list',[AuthPembayaran::class, 'index']);
    Route::post('/pembayaran', [AuthPembayaran::class, 'addPembayaran']);
    
});