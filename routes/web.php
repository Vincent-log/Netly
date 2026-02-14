<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('welcome');
});

// --- ROUTES POUR L'INSCRIPTION ---
// Affiche le formulaire
Route::get('/inscription', [AuthController::class, 'showRegister'])->name('inscription');
// Traite les données du formulaire
Route::post('/inscription', [AuthController::class, 'inscription']);

// --- ROUTES POUR LA CONNEXION ---
// Affiche le formulaire
Route::get('/connexion', [AuthController::class, 'showLogin'])->name('connexion');
// Traite la tentative de connexion
Route::post('/connexion', [AuthController::class, 'login']);

// --- ROUTE POUR LA DÉCONNEXION ---
Route::post('/deconnexion', [AuthController::class, 'logout'])->name('connexion');

// --- PAGE D'ACCUEIL APRÈS CONNEXION (Exemple) ---
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth')->name('dashboard');
