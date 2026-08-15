<?php

use App\Http\Controllers\DeviceController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API interne "clavier"
|--------------------------------------------------------------------------
| Utilisée uniquement par le service pont (bridge-service), jamais par
| le navigateur. Protégée par le middleware "bridge.token" qui vérifie
| l'en-tête X-Bridge-Token contre BRIDGE_SHARED_TOKEN dans .env.
*/
Route::middleware('bridge.token')->prefix('clavier')->group(function () {
    Route::post('/statut', [DeviceController::class, 'statut']);
    Route::post('/appui', [DeviceController::class, 'keyPress']);
    Route::post('/volume', [DeviceController::class, 'volume']);
    Route::get('/liste', [DeviceController::class, 'liste']);
});
