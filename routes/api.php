<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes API
|--------------------------------------------------------------------------
|
| Ce fichier contient les routes API de votre application.
| Ces routes sont chargées par le RouteServiceProvider dans un groupe
| qui utilise le middleware "api".
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::group(['middleware' => 'auth:sanctum'], function() {
    // TÂCHE 12 : gérez les tâches (tasks) avec l'endpoint /api/v1/tasks/*****
    // Le préfixe doit être /api/v1
    // Ajoutez UNE ligne pour assigner les 5 routes resource au TaskController
    // Votre code ici

});
