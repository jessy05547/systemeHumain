<?php

use App\Http\Controllers\ContUtulisateur;
use Illuminate\Support\Facades\Route;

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

Route::get('/', function () {
    return view('welcome');
});

// Routes d'authentification (sans session requise)
Route::middleware('guest')->group(function () {
    Route::get('/auth/login', [ContUtulisateur::class, 'views'])->name('login');
    Route::post('/auth/login', [ContUtulisateur::class, 'login'])->name('auth.login');
    Route::get('/auth/register', [ContUtulisateur::class, 'viewsReg'])->name('register');
    Route::post('/auth/register', [ContUtulisateur::class, 'record'])->name('auth.register');
});

// Routes protégées (session requise)
Route::middleware('web')->group(function () {
    Route::get('/dashboard', [ContUtulisateur::class, 'dashboard'])->name('dashboard');
    Route::post('/logout', [ContUtulisateur::class, 'logout'])->name('logout');
});