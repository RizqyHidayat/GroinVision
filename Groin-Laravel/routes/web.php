<?php

use App\Http\Controllers\InspectionController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::get('/technology', [InspectionController::class, 'landing'])->name('landing');
Route::get('/scanner', [InspectionController::class, 'scanner'])->name('scanner');
Route::get('/report', [InspectionController::class, 'report'])->name('report');

// Catatan: Biarkan route API (api.analyze, api.insight, api.health) atau route lain
// yang sudah ada di bawah baris ini tetap utuh seperti semula.