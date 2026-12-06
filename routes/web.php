<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\JournalManagerApplicationController;
use App\Http\Controllers\ReputableJournalController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::post('/form-pengelola', JournalManagerApplicationController::class)->name('manager-applications.store');
Route::post('/form-reputable-journal', ReputableJournalController::class)->name('reputable-journals.store');
