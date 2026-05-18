<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SeoDashboardController;

Route::get('/', [SeoDashboardController::class, 'index'])->name('seo.index');

// POST — submit a URL for scanning
Route::post('/seo-dashboard/analyze', [SeoDashboardController::class, 'analyze'])->name('seo.analyze');

// GET — show a single seo_scores row by its ID
Route::get('/seo-dashboard/{id}', [SeoDashboardController::class, 'show'])->name('seo.show');


