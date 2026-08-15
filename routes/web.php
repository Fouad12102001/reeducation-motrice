<?php

use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExerciseController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\SettingsController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'accueil'])->name('accueil');

Route::middleware('auth')->group(function () {
    Route::get('/espace', [DashboardController::class, 'espace'])->name('espace');

    Route::get('/tableau-de-bord', [AnalyticsController::class, 'dashboardGlobal'])->name('analytics.dashboard');

    Route::get('/patients', [PatientController::class, 'index'])->name('patients.index');
    Route::get('/patients/creer', [PatientController::class, 'create'])->name('patients.create');
    Route::post('/patients', [PatientController::class, 'store'])->name('patients.store');
    Route::get('/patients/{patient}/modifier', [PatientController::class, 'edit'])->name('patients.edit');
    Route::put('/patients/{patient}', [PatientController::class, 'update'])->name('patients.update');
    Route::delete('/patients/{patient}', [PatientController::class, 'destroy'])->name('patients.destroy');
    Route::get('/patients/{patient}', [PatientController::class, 'dashboard'])->name('patients.dashboard');

    Route::get('/patients/{patient}/analyse', [AnalyticsController::class, 'index'])->name('analytics.show');
    Route::get('/patients/{patient}/export/pdf', [AnalyticsController::class, 'exportPdf'])->name('analytics.export.pdf');
    Route::get('/patients/{patient}/export/excel', [AnalyticsController::class, 'exportExcel'])->name('analytics.export.excel');

    Route::resource('exercises', ExerciseController::class)->except(['show']);

    Route::get('/parametres', [SettingsController::class, 'edit'])->name('settings.edit');
    Route::put('/parametres', [SettingsController::class, 'update'])->name('settings.update');

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/lue', [NotificationController::class, 'marquerLue'])->name('notifications.lue');
    Route::post('/notifications/tout-lire', [NotificationController::class, 'marquerToutesLues'])->name('notifications.tout-lire');

    Route::get('/patients/{patient}/nouvelle-seance', [SessionController::class, 'setup'])->name('sessions.setup');
});

// Mode invité / démonstration : accessible sans compte
Route::get('/demo/nouvelle-seance', [SessionController::class, 'setupDemo'])->name('sessions.setup.demo');

// Déroulement de séance : accessible hors auth (mode invité), routes non protégées volontairement
Route::post('/seances', [SessionController::class, 'store'])->name('sessions.store');
Route::get('/seances/{session}', [SessionController::class, 'run'])->name('sessions.run');
Route::post('/seances/{session}/etapes/{step}/afficher', [SessionController::class, 'afficherEtape'])->name('sessions.step.afficher');
Route::post('/seances/{session}/etapes/{step}/repondre', [SessionController::class, 'repondreEtape'])->name('sessions.step.repondre');
Route::post('/seances/{session}/etapes/{step}/timeout', [SessionController::class, 'timeoutEtape'])->name('sessions.step.timeout');
Route::post('/seances/{session}/etapes/{step}/refaire', [SessionController::class, 'refaireEtape'])->name('sessions.step.refaire');
Route::post('/seances/{session}/pause', [SessionController::class, 'pause'])->name('sessions.pause');
Route::post('/seances/{session}/reprendre', [SessionController::class, 'reprendre'])->name('sessions.reprendre');
Route::post('/seances/{session}/terminer', [SessionController::class, 'terminer'])->name('sessions.terminer');
Route::post('/seances/{session}/abandonner', [SessionController::class, 'abandonner'])->name('sessions.abandonner');
Route::get('/seances/{session}/resultats', [SessionController::class, 'resultats'])->name('sessions.resultats');

require __DIR__.'/auth.php';
