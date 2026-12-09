<?php

use App\Http\Controllers\AllergeenController;
use App\Http\Controllers\LeverancierController;
use App\Http\Controllers\LeveringController;
use App\Http\Controllers\MagazijnController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Overzicht Magazijn & Leveranciers Jamin (beschermd met auth conform vereisten)
Route::middleware('auth')->group(function () {
    // Opdracht 01
    Route::get('/magazijn', [MagazijnController::class, 'index'])->name('magazijn.index');
    Route::get('/magazijn/levering/{productId}', [LeveringController::class, 'show'])->name('levering.show');
    Route::get('/magazijn/allergenen/{productId}', [AllergeenController::class, 'show'])->name('allergenen.show');

    // Opdracht 02 - User Story 01: Overzicht Leveranciers & Geleverde Producten
    Route::get('/leveranciers', [LeverancierController::class, 'index'])->name('leverancier.index');
    Route::get('/leverancier/{leverancierId}/producten', [LeverancierController::class, 'producten'])->name('leverancier.producten');

    // Opdracht 02 - User Story 02: Levering product toevoegen
    Route::get('/leverancier/{leverancierId}/product/{productId}/levering', [LeveringController::class, 'create'])->name('levering.toevoegen');
    Route::post('/leverancier/{leverancierId}/product/{productId}/levering', [LeveringController::class, 'store'])->name('levering.store');

    // Opdracht 03 - User Story 01: Wijzigen Leverancier
    Route::get('/leveranciers/wijzigen', [LeverancierController::class, 'overzichtWijzigen'])->name('leverancier.wijzigen.overzicht');
    Route::get('/leverancier/{id}/details', [LeverancierController::class, 'details'])->name('leverancier.details');
    Route::get('/leverancier/{id}/edit', [LeverancierController::class, 'edit'])->name('leverancier.edit');
    Route::post('/leverancier/{id}/update', [LeverancierController::class, 'update'])->name('leverancier.update');

    // Opdracht 04 - User Story 01: Overzicht Allergenen & Leverancier Gegevens
    Route::get('/allergenen', [AllergeenController::class, 'overzicht'])->name('allergenen.overzicht');
    Route::get('/allergenen/product/{productId}/leverancier', [AllergeenController::class, 'leverancierInfo'])->name('allergenen.leverancier');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
