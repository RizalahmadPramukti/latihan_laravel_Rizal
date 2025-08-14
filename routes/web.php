<?php

use App\Http\Controllers\BiodataController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfilController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/profile ', [ProfilController::class, 'index'])->name('Profile');

Route::get('/biodata', [BiodataController::class ,'index'])->name('biodata');
