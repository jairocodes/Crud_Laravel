<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\PersonController;

/*Route::middleware('auth:sanctum')->get('/api', function (Request $request) {
    return $request->user();
});

Route::prefix('/api/person')->group(function () {
    Route::get('/', [PersonController::class, 'get']);
    Route::post('/', [PersonController::class, 'create']);
    Route::get('/{id}', [PersonController::class, 'getById']);
    Route::put('/{id}', [PersonController::class, 'update']);
    Route::delete('/{id}', [PersonController::class, 'delete']);
});*/