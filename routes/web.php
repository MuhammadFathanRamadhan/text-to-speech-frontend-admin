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


Route::get('/hero-ml', [HeroController::class,"index"])->name('hero-ml')->middleware('login');
Route::post('/', [HeroController::class,"login"])->name('login');
Route::get('/', function () {
    return view('login');
})->name('login');
Route::get('/logout', [HeroController::class,"logout"])->name('logout');