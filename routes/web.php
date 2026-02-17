<?php

use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/assess', [SiteController::class, 'assess'])->name('assess');
Route::post('/assess', [SiteController::class, 'submitAssessment'])->name('assess.submit');
Route::get('/results/{token}', [SiteController::class, 'results'])->name('results');
Route::get('/pricing', [SiteController::class, 'pricing'])->name('pricing');
Route::get('/dashboard', [SiteController::class, 'dashboard'])->name('dashboard');
Route::get('/report/{token}', [SiteController::class, 'premiumReport'])->name('premium-report');
