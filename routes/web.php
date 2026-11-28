<?php

use App\Http\Controllers\RouteReportController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SchoolRouteController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

Route::resource('routes', SchoolRouteController::class)
    ->parameters(['routes' => 'schoolRoute'])
    ->middleware(['auth', 'role:administrator']);

Route::get('/reports/routes/pdf', [RouteReportController::class, 'download'])
    ->middleware(['auth', 'role:administrator'])
    ->name('reports.routes.pdf');

require __DIR__.'/auth.php';