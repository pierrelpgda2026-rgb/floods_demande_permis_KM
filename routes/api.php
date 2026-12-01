<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DemandePermisController;
use App\Http\Controllers\ParcelleController;
use App\Http\Controllers\QuartierController;
use App\Http\Controllers\ZoneInondableController;
use App\Http\Controllers\InondationDeclareeController;
use App\Http\Controllers\StatistiqueController;

Route::apiResource('quartiers', QuartierController::class)->only(['index', 'show']);
Route::apiResource('zones-inondables', ZoneInondableController::class)->only(['index', 'show']);

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);


Route::middleware(['auth:sanctum', 'role:administrateur'])->group(function () {
    Route::post('/users/internes', [AuthController::class, 'creerUtilisateurInterne']);
});
Route::post('/inondations-declarees', [InondationDeclareeController::class, 'store'])
    ->middleware('throttle:10,1');
Route::get('/inondations-declarees', [InondationDeclareeController::class, 'index']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/statistiques', [StatistiqueController::class, 'index']);
    Route::get('/inondations-declarees/{inondation_declaree}', [InondationDeclareeController::class, 'show']);

    Route::apiResource('parcelles', ParcelleController::class)
        ->only(['index', 'show', 'store']);

});

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', fn (Illuminate\Http\Request $request) => $request->user());

    Route::apiResource('demandes-permis', DemandePermisController::class)
        ->only(['index', 'show'])
        ->parameters(['demandes-permis' => 'demande_permis']);
});

Route::post('/demandes-permis', [DemandePermisController::class, 'store'])
    ->middleware(['auth:sanctum', 'role:citoyen,administrateur']);

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware(['auth:sanctum', 'role:agent_instructeur,administrateur'])->group(function () {
    Route::put('/inondations-declarees/{inondation_declaree}/moderation', [InondationDeclareeController::class, 'moderationUpdate']);
    Route::put('/demandes-permis/{demande_permis}', [DemandePermisController::class, 'update']);
});