<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

// Redirect root to splash (onboarding)
Route::get('/', [PageController::class, 'splash'])->name('splash');

// Auth pages
Route::get('/login', [PageController::class, 'login'])->name('login');
Route::get('/daftar', [PageController::class, 'register'])->name('daftar');

// Main pages
Route::get('/beranda', [PageController::class, 'beranda'])->name('beranda');
Route::get('/tc-drop', [PageController::class, 'tcDrop'])->name('tc_drop');
Route::get('/pengiriman', [PageController::class, 'pengiriman'])->name('pengiriman');
Route::get('/rewards', [PageController::class, 'rewards'])->name('rewards');
Route::get('/riwayat', [PageController::class, 'riwayat'])->name('riwayat');
Route::get('/chat', [PageController::class, 'chat'])->name('chat');
Route::get('/edukasi', [PageController::class, 'edukasi'])->name('edukasi');
Route::get('/profil', [PageController::class, 'profil'])->name('profil');

// Transaction flow
Route::get('/konfirmasi', [PageController::class, 'konfirmasi'])->name('konfirmasi');
Route::get('/ringkasan', [PageController::class, 'ringkasan'])->name('ringkasan');
Route::get('/sukses', [PageController::class, 'sukses'])->name('sukses');
Route::get('/settings', [PageController::class, 'settings'])->name('settings');
Route::post('/signout', [PageController::class, 'signout'])->name('signout');
