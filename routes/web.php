<?php

use App\Http\Controllers\PortStatusController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortStatusController::class, 'index'])->name('ports.index');
Route::get('/packages.json', [PortStatusController::class, 'json'])->name('ports.json');
