<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HeroController;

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


Route::get('/user/index', [HeroController::class,"index"])->name('hero-ml')->middleware('login');
Route::get('/dashboard', [HeroController::class,"dashboard"])->name('dashboard')->middleware('login');
Route::get('/user/{id}', [HeroController::class,"destroy"])->name('delete')->middleware('login');
Route::put('/user/update', [HeroController::class,"update"])->name('update')->middleware('login');
Route::post('/', [HeroController::class,"login"])->name('login');
Route::get('/', function () {
    return view('login');
})->name('login');
Route::get('/logout', [HeroController::class,"logout"])->name('logout');