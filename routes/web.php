<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LlocsController;

// Route::get('/', function () {
//     return Inertia::render('Welcome', [
//         'canRegister' => Features::enabled(Features::registration()),
//     ]);
// })->name('home');

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/llocs', [LlocsController::class, 'index']);
Route::post('/llocs', [LlocsController::class, 'store'])->name('create_lloc');
Route::get('/llocs/{id}', [LlocsController::class, 'search'])->name('search_lloc');

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

require __DIR__.'/settings.php';
