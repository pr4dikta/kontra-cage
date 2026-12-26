<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// Strict single-page public website: only '/' is exposed.
Route::get('/', HomeController::class)->name('home');
