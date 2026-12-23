<?php

use App\Http\Controllers\BooksPageController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JournalManagerApplicationController;
use App\Http\Controllers\ProceedingsPageController;
use App\Http\Controllers\ReputableJournalController;
use App\Http\Controllers\ReputableJournalsPageController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/prosiding', ProceedingsPageController::class)->name('proceedings.index');
Route::get('/book', [BooksPageController::class, 'index'])->name('books.index');
Route::get('/book/{slug}', [BooksPageController::class, 'show'])->name('books.show');
Route::get('/reputable-journals', ReputableJournalsPageController::class)->name('reputable-journals.index');
Route::post('/form-pengelola', JournalManagerApplicationController::class)->name('manager-applications.store');
Route::post('/form-reputable-journal', ReputableJournalController::class)->name('reputable-journals.store');
Route::post('/form-buku', [BooksPageController::class, 'store'])->name('books.store');
