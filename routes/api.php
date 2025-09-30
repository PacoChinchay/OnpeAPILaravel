<?php

use App\Http\Controllers\OnpeController;
use Illuminate\Support\Facades\Route;

Route::controller(OnpeController::class)->group(function () {
    Route::prefix('participacion')->group(function () {
        Route::get('/{tipo}', 'getParticipacion');
        Route::get('/{tipo}/{departamento}', 'getParticipacion');
        Route::get('/{tipo}/{departamento}/{provincia}', 'getParticipacion');
    });

    Route::prefix('actas')->group(function () {
        Route::get('/ubigeo/{pais}', 'getActasUbigeo');
        Route::get('/ubigeo/{pais}/{departamento}', 'getActasUbigeo');
        Route::get('/ubigeo/{pais}/{departamento}/{provincia}', 'getActasUbigeo');
        Route::get('/ubigeo/{pais}/{departamento}/{provincia}/{distrito}', 'getActasUbigeo');
        Route::get('/ubigeo/{pais}/{departamento}/{provincia}/{distrito}/{local}', 'getActasUbigeo');
        Route::get('/ubigeo/{pais}/{departamento}/{provincia}/{distrito}/{local}/{grupo}', 'getActasUbigeo');

        Route::get('/numero/{numero}', 'getActasNumero');
    });
});
