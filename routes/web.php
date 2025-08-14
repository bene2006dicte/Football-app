<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EquipeController;
use App\Http\Controllers\MainController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\JoueurController;

Route::get('/', [MainController::class, "home"])->name("home");
Route::get('/club/login', [MainController::class, "login"])->name("login");
Route::post('/club/login', [AuthController::class, "connect"])->name("connect");
Route::get('/club.profil', [MainController::class, "profil"])->name("profil");


Route::get('/equipes/index', [EquipeController::class, 'index'])->name('equipes.index');
Route::get('/equipes/create', [EquipeController::class, 'create'])->name('equipes.create');
Route::post('/equipes/store', [EquipeController::class, 'store'])->name('equipes.store');
Route::get('/equipes/{id}/show', [EquipeController::class, 'show'])->name('equipes.show');
Route::get('/equipes/{id}/edit', [EquipeController::class, 'edit'])->name('equipes.edit');
Route::put('/equipes/{id}/update', [EquipeController::class, 'update'])->name('equipes.update');
Route::delete('/equipes/{id}/destroy', [EquipeController::class, 'destroy'])->name('equipes.destroy');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/joueurs/index', [JoueurController::class, 'index'])->name('joueurs.index');
Route::get('/joueurs/create', [JoueurController::class, 'create'])->name('joueurs.create');
Route::post('/joueurs/store', [JoueurController::class, 'store'])->name('joueurs.store');
Route::get('/joueurs/{id}/show', [JoueurController::class, 'show'])->name('joueurs.show');
Route::get('/joueurs/{id}/edit', [JoueurController::class, 'edit'])->name('joueurs.edit');
Route::put('/joueurs/{id}/update', [JoueurController::class, 'update'])->name('joueurs.update');
Route::delete('/joueurs/{id}/destroy', [JoueurController::class, 'destroy'])->name('joueurs.destroy');

Route::get('/equipes/{equipe}/joueurs', [JoueurController::class, 'indexByEquipe'])->name('equipes.joueurs.index');
