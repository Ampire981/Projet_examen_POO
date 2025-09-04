<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\VehiculeController;
use App\Http\Controllers\ChauffeurController;
use App\Http\Controllers\ItineraireController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\PaiementController;

Route::get('/', function () {
    return view('welcome'); // page d'accueil
});

Route::resource('clients', ClientController::class);
Route::resource('vehicules', VehiculeController::class);
Route::resource('chauffeurs', ChauffeurController::class);
Route::resource('itineraires', ItineraireController::class);
Route::resource('reservations', ReservationController::class);
Route::resource('paiements', PaiementController::class);
