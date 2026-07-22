<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\Usercontroller;
use App\Http\Controllers\Authcontroller;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/login', [Authcontroller::class, 'index'])->name('login');
Route::post('/login', [Authcontroller::class, 'authenticate'])->name('login.process');
Route::post('/logout', [Authcontroller::class, 'logout'])->name('logout');

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth', 'prevent-back-history'])->group(function () {
    Route::resource('siswa', SiswaController::class);
    Route::resource('users', Usercontroller::class);
});
