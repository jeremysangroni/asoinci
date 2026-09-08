<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return redirect('home'); 
});

Route::get('/dashboard', function () {
    return view('dashboard');
});

Auth::routes();

Route::get('/home', 'HomeController@index')->name('home');

Route::get('/daily', 'HomeController@daily')->name('daily');
Route::get('/dayxday', 'HomeController@dayxday')->name('dayxday');
Route::get('/users', 'HomeController@users')->name('users');

Route::post('/filterDiario', 'HomeController@filterDiario')->name('filterDiario');
Route::post('/resetDiario', 'HomeController@resetDiario')->name('resetDiario');
Route::post('/filterDiaXDia', 'HomeController@filterDiaXDia')->name('filterDiaXDia');
Route::post('/detailMovimiento', 'HomeController@detailMovimiento')->name('detailMovimiento');

Route::middleware(['auth','usuarioAsistente'])->group(function () {

	Route::get('/users', 'HomeController@users')->name('users');
	Route::post('change_rol', ['uses' => 'HomeController@ChangeRol']);
	Route::post('eliminar_usuario', ['uses' => 'HomeController@eliminarUsuario']);

});

Route::middleware(['auth','usuarioAdmin'])->group(function () {
	Route::get('/ciudades', 'HomeController@ciudades')->name('ciudades');
	Route::post('agregar_ciudad', ['uses' => 'HomeController@agregarCiudad']);
	Route::post('eliminar_ciudad', ['uses' => 'HomeController@eliminarCiudad']);

	Route::get('/circuitos', 'HomeController@circuitos')->name('circuitos');
	Route::post('agregar_circuito', ['uses' => 'HomeController@agregarCircuito']);
	Route::post('eliminar_circuito', ['uses' => 'HomeController@eliminarCircuito']);

	Route::get('/distribuidores', 'HomeController@distribuidores')->name('distribuidores');
	Route::post('agregar_distribuidor', ['uses' => 'HomeController@agregarDistribuidor']);
	Route::post('eliminar_distribuidor', ['uses' => 'HomeController@eliminarDistribuidor']);

	Route::get('/tipopantalla', 'HomeController@tipopantalla')->name('tipopantalla');
	Route::post('agregar_tipo_pantalla', ['uses' => 'HomeController@agregarTipoPantalla']);
	Route::post('eliminar_tipo_pantalla', ['uses' => 'HomeController@eliminarTipoPantalla']);

	// Gestión de API Keys para Empresas
	Route::get('/api-keys', 'ApiKeyController@index')->name('api_keys.index');
	Route::post('/api-keys', 'ApiKeyController@store')->name('api_keys.store');
	Route::post('/api-keys/toggle-status', 'ApiKeyController@toggleStatus')->name('api_keys.toggle_status');
	Route::post('/api-keys/regenerate', 'ApiKeyController@regenerate')->name('api_keys.regenerate');
	Route::post('/api-keys/destroy', 'ApiKeyController@destroy')->name('api_keys.destroy');
});

Route::middleware(['auth','usuarioDiario'])->group(function () {
});

Route::post('/exportReport', 'HomeController@exportReport')->name('exportReport');
Route::post('/exportReportDetail', 'HomeController@exportReportDetail')->name('exportReportDetail');
Route::post('/exportDiaXDia', 'HomeController@exportDiaXDia')->name('exportDiaXDia');

Route::middleware(['auth', 'usuarioCsv'])->group(function () {
	Route::post('/exportCSVTable', 'HomeController@exportCSVTable')->name('exportCSVTable');
});