<?php

use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});

/*
|--------------------------------------------------------------------------
| API v1 - Módulo de Consulta de Taquilla (CSV/Excel)
|--------------------------------------------------------------------------
| Protegido por autenticación de API Key (hash SHA-256) y limitador de tasa
*/
Route::prefix('v1')->middleware(['api.key', 'throttle:60,1'])->group(function () {
    Route::get('/csv-data', 'Api\ExportApiController@getData')->name('api.v1.csv_data');
    Route::post('/csv-data', 'Api\ExportApiController@getData')->name('api.v1.csv_data_post');
});
