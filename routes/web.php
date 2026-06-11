<?php

use App\Http\Controllers\FrontController;
use App\Livewire\KalkulatorKredit;
use Illuminate\Support\Facades\Route;

Route::get('/', [FrontController::class, 'home'])->name('home');

Route::get('/mobil', [FrontController::class, 'cars'])->name('cars.index');
Route::get('/mobil/{car:slug}', [FrontController::class, 'showCar'])->name('cars.show');

Route::get('/promo', [FrontController::class, 'promos'])->name('promos.index');
Route::get('/promo/{promo:slug}', [FrontController::class, 'showPromo'])->name('promos.show');

Route::get('/artikel', [FrontController::class, 'articles'])->name('articles.index');
Route::get('/artikel/{article:slug}', [FrontController::class, 'showArticle'])->name('articles.show');

Route::get('/simulasi', KalkulatorKredit::class)->name('simulasi');
