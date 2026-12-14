
<?php

use App\Http\Controllers\NiveauController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SportifController;

Route::get('/', function () {
    return 'Bonjour ! Bienvenue sur mon premier projet Laravel.';
});

// Afficher la liste des niveaux
Route::get('/niveau', [NiveauController::class, 'index'])
    ->name('niveau.index');

// Afficher le formulaire d'ajout
Route::get('/niveau/create', [NiveauController::class, 'create'])
    ->name('niveau.create');

// Enregistrer un nouveau niveau
Route::post('/niveau', [NiveauController::class, 'store'])
    ->name('niveau.store');
Route::get('/sportif', [SportifController::class, 'index'])
 ->name('sportif.index'); 
 Route::POST('/sportif', [SportifController::class, 'store'])
   ->name('sportif.store');
                                                         
                                                         