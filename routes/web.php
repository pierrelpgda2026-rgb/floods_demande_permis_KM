<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CarteController;
use App\Http\Controllers\StatistiqueController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthPageController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DetailController;
use App\Http\Controllers\DemandePermisController;
use App\Http\Controllers\InstructionController;
use App\Http\Controllers\ModerationController;
use App\Http\Controllers\SuiviController;
use App\Http\Controllers\AdminEditionController;
use App\Http\Controllers\DecisionController;
use App\Http\Controllers\PermisController;
use App\Http\Controllers\HistoriqueController;


Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/register', [AuthPageController::class, 'registerForm'])->name('register');
Route::get('/login', [AuthPageController::class, 'loginForm'])->name('login');
Route::post('/register', [AuthController::class, 'registerWeb'])->name('register.post');
Route::post('/login', [AuthController::class, 'loginWeb'])->name('login.post');

Route::get('/carte', [CarteController::class, 'index']);

Route::get('/permis-de-construire', [PermisController::class, 'create'])
    ->middleware(['auth', 'role:citoyen,administrateur'])
    ->name('permis.create');

Route::get('/tableau-de-bord', function () {
    return view('tableau-de-bord');
})->middleware('auth')->name('tableau-de-bord');

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logoutWeb'])->name('logout');
    Route::get('/dashboard/citoyen', [DashboardController::class, 'citoyenIndex'])->name('dashboard.citoyen');
    Route::get('/dashboard/agent', [DashboardController::class, 'agentIndex'])->name('dashboard.agent');
    Route::get('/dashboard/admin', [DashboardController::class, 'adminIndex'])->middleware('role:administrateur')->name('dashboard.admin');
    Route::get('/dashboard/permis/{demande_permis}/instruire', [DashboardController::class, 'instruirePermis'])->name('dashboard.instruire-permis');
    Route::get('/dashboard/inondations/{inondation_declaree}/moderer', [DashboardController::class, 'modererDeclaration'])->name('dashboard.moderer-declaration');
    Route::get('/exports/inondations/{inondation_declaree}/pdf', [ExportController::class, 'rapportInondation'])->name('exports.inondation.pdf');
    Route::get('/exports/permis/{demande_permis}/pdf', [ExportController::class, 'rapportPermis'])->name('exports.permis.pdf');
});

Route::middleware(['auth', 'role:agent_instructeur,administrateur'])->group(function () {
    Route::post('/decisions/declaration/{inondation_declaree}', [DecisionController::class, 'declaration'])
        ->name('decisions.declaration');
    Route::post('/decisions/permis/{demande_permis}', [DecisionController::class, 'demande'])
        ->name('decisions.permis');
    Route::get('/declarations', [ModerationController::class, 'index'])->name('declarations.index');
    Route::get('/demandes', [InstructionController::class, 'index'])->name('demandes.index');
    Route::get('/details/declaration/{inondation_declaree}', [DetailController::class, 'declaration'])
        ->name('details.declaration');
    Route::get('/details/permis/{demande_permis}', [DetailController::class, 'permis'])
        ->name('details.permis');
    Route::get('/dashboard/permis/{demande_permis}/pieces/{piece}', [DemandePermisController::class, 'downloadPiece'])
        ->name('permis.piece.download');
});

Route::redirect('/moderation', '/declarations');
Route::redirect('/instruction', '/demandes');

Route::middleware(['auth', 'role:administrateur'])->group(function () {
    Route::get('/historique', [HistoriqueController::class, 'index'])->name('historique.index');

    Route::get('/dashboard/users', [DashboardController::class, 'listUsers'])->name('dashboard.users-list');
    Route::get('/dashboard/users/{user}/edit', [DashboardController::class, 'editUser'])->name('dashboard.users-edit');
    Route::put('/dashboard/users/{user}', [DashboardController::class, 'updateUser'])->name('dashboard.users-update');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/declarations/{inondation_declaree}/modifier', [AdminEditionController::class, 'editDeclaration'])
            ->name('declarations.edit');
        Route::put('/declarations/{inondation_declaree}', [AdminEditionController::class, 'updateDeclaration'])
            ->name('declarations.update');
        Route::delete('/declarations/{inondation_declaree}', [AdminEditionController::class, 'destroyDeclaration'])
            ->name('declarations.destroy');
        Route::post('/declarations/{inondation_declaree}/restaurer', [AdminEditionController::class, 'restoreDeclaration'])
            ->name('declarations.restore');

        Route::get('/demandes/{demande_permis}/modifier', [AdminEditionController::class, 'editDemande'])
            ->name('demandes.edit');
        Route::put('/demandes/{demande_permis}', [AdminEditionController::class, 'updateDemande'])
            ->name('demandes.update');
        Route::delete('/demandes/{demande_permis}', [AdminEditionController::class, 'destroyDemande'])
            ->name('demandes.destroy');
        Route::post('/demandes/{demande_permis}/restaurer', [AdminEditionController::class, 'restoreDemande'])
            ->name('demandes.restore');
    });
});

Route::get('/inondation-declarer', fn() => view('inondation-declare'))->name('inondation.declarer');
Route::get('/suivi-declaration', [SuiviController::class, 'formulaire'])->name('suivi.formulaire');
Route::post('/suivi-declaration', [SuiviController::class, 'rechercher'])
    ->middleware('throttle:10,1')
    ->name('suivi.rechercher');
Route::post('/suivi-declaration/rapport', [SuiviController::class, 'rapport'])
    ->middleware('throttle:10,1')
    ->name('suivi.rapport');

Route::get('/docs', function () {
    return view('docs.index');
})->name('docs');