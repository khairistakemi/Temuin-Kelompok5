<?php

use App\Http\Controllers\ClaimController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
 
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/', function () {
    return view('welcome');
});

Route::get('/reports/{report}', [ReportController::class, 'show'])->name('reports.show');

Route::middleware('auth')->group(function () {
    Route::post('/reports/{report}/claims', [ClaimController::class, 'store'])->name('claims.store');
});

Route::get('dashboard',[DashboardController::class,'index']); 
