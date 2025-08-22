<?php

use Illuminate\Support\Facades\Route;
use Modules\SystemAdministration\Http\Controllers\SystemAdministrationController;

/*
 *--------------------------------------------------------------------------
 * API Routes
 *--------------------------------------------------------------------------
 *
 * Here is where you can register API routes for your application. These
 * routes are loaded by the RouteServiceProvider within a group which
 * is assigned the "api" middleware group. Enjoy building your API!
 *
*/

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::apiResource('systemadministration', SystemAdministrationController::class)->names([
        'index' => 'api.systemadministration.index',
        'store' => 'api.systemadministration.store',
        'show' => 'api.systemadministration.show',
        'update' => 'api.systemadministration.update',
        'destroy' => 'api.systemadministration.destroy',
    ]);
});
