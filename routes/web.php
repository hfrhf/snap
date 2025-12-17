<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GeneratorController;

Route::get('/', [GeneratorController::class, 'index'])->name('generator.index');
Route::post('/generate', [GeneratorController::class, 'generate'])->name('generator.generate');

Route::get('/settings', [GeneratorController::class, 'settings'])->name('settings.index');
Route::post('/settings', [GeneratorController::class, 'updateSettings'])->name('settings.update');
