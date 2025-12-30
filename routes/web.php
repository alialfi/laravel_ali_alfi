<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

use App\Http\Controllers\AuthController;
use App\Http\Controllers\RumahSakitController;
use App\Http\Controllers\PasienController;

Route::get('/', fn () => redirect('/login'));

Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate']);
Route::post('/logout', [AuthController::class, 'logout']);

Route::middleware('auth')->group(function () {

    Route::get('/rumah-sakit', [RumahSakitController::class, 'index']);
    Route::get('/rumah-sakit/create', [RumahSakitController::class, 'create']);
    Route::post('/rumah-sakit', [RumahSakitController::class, 'store']);
    Route::get('/rumah-sakit/{id}/edit', [RumahSakitController::class, 'edit']);
    Route::put('/rumah-sakit/{id}', [RumahSakitController::class, 'update']);
    Route::delete('/rumah-sakit/{id}', [RumahSakitController::class, 'destroy']);

    Route::get('/pasien', [PasienController::class, 'index']);
    Route::get('/pasien/create', [PasienController::class, 'create']);
    Route::post('/pasien', [PasienController::class, 'store']);
    Route::get('/pasien/{id}/edit', [PasienController::class, 'edit']);
    Route::put('/pasien/{id}', [PasienController::class, 'update']);
    Route::delete('/pasien/{id}', [PasienController::class, 'destroy']);

});

