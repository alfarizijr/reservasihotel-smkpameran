<?php

use App\Http\Controllers\FasilitasHotelController;
use App\Http\Controllers\FasilitasKamarController;
use App\Http\Controllers\ReservasiController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\TipekamarController;
use App\Http\Controllers\UserController;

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

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/about', function () {
//     return view('about');
// });

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::resource('/reservasi', ReservasiController::class);
Route::resource('/tipekamar', TipekamarController::class);
Route::resource('/fasilitashotel', FasilitasHotelController::class);

Route::get('/tipekamar', [TipekamarController::class, 'index'])->name('tipekamar.index');

Route::get('/tipekamar/create', [TipekamarController::class, 'create'])->name('tipekamar.create')->middleware(['checkRole:Administrator,Petugas']);;
Route::get('/fasilitashotel/create', [FasilitasHotelController::class, 'create'])->name('fasilitashotel.create')->middleware(['checkRole:Administrator,Petugas']);
// Route::get('/reservasi/create', [ReservasiController::class, 'create'])->name('reservasi.create')->middleware(['checkRole:Guest']);

Route::post('/tipekamar', [TipekamarController::class, 'store'])->name('tipekamar.store');
Route::resource('/fasilitaskamar', FasilitasKamarController::class)->middleware(['checkRole:Administrator,Petugas']);
Route::resource('/users', UserController::class)->middleware(['checkRole:Administrator']);




