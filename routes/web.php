<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\checkDataController;
// Public website
Route::livewire('/', 'pages::home')->name('home');
Route::get('/checkdata', checkDataController::class)->name('checkdata');