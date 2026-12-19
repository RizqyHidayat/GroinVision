<?php

use App\Http\Controllers\InspectionController;
use Illuminate\Support\Facades\Route;

Route::get('/health', [InspectionController::class, 'health'])->name('api.health');
Route::post('/analyze', [InspectionController::class, 'analyze'])->name('api.analyze');
Route::post('/insight', [InspectionController::class, 'insight'])->name('api.insight');
