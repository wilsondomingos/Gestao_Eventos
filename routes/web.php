<?php

use Illuminate\Support\Facades\Route;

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
    return view('welcome');
})->name('/')->middleware('auth');

Auth::routes();

/**___________________________________________________  Rota de Utilizador ____________________________________ */
Route::get('/utilizador', 'UserController@utilizador')->name('utilizador')->middleware('auth');
Route::post('/editar_utilizador/{id}', 'UserController@editar_utilizador')->name('editar_utilizador')->middleware('auth');
Route::get('/home', 'HomeController@index')->name('home')->middleware('auth');

/**___________________________________________________  Rota de Brinquedo ____________________________________ */

Route::get('/brinquedos', 'ItemController@index')->name('brinquedos')->middleware('auth');
Route::post('/register_brinquedos', 'ItemController@create')->name('register_brinquedos')->middleware('auth');
Route::post('/editar_brinquedo/{id}', 'ItemController@edit')->name('editar_brinquedo')->middleware('auth');

/**___________________________________________________  Rota de Pacotes ____________________________________ */

Route::get('/pacote', 'PacoteController@index')->name('pacote')->middleware('auth');
Route::post('/register_Pacotes_brinquedos', 'PacoteController@create')->name('register_Pacotes_brinquedos')->middleware('auth');
Route::post('/editar_Pacotes_brinquedos/{id}', 'PacoteController@edit')->name('editar_Pacotes_brinquedos')->middleware('auth');

/**___________________________________________________  Rota de Cliente ____________________________________ */

Route::get('/cliente', 'ClienteController@index')->name('cliente')->middleware('auth');
Route::post('/register_cliente', 'ClienteController@create')->name('register_cliente')->middleware('auth');
Route::post('/editar_cliente/{id}', 'ClienteController@edit')->name('editar_cliente')->middleware('auth');

/**___________________________________________________  Rota de Eventos ____________________________________ */

Route::get('/Eventos', 'EventoController@index')->name('Eventos')->middleware('auth');
Route::post('/register_eventos', 'EventoController@create')->name('register_eventos')->middleware('auth');
Route::post('/finalizar_eventos/{id}', 'EventoController@finalizar_eventos')->name('finalizar_eventos')->middleware('auth');
Route::get('/comprovativo/{id}', 'EventoController@comprovativo')->name('comprovativo')->middleware('auth');
Route::get('/contrato/{id}', 'EventoController@contrato')->name('contrato')->middleware('auth');

/**___________________________________________________  Rota de Relatorio ____________________________________ */
Route::get('/Relatorio', 'RelatorioController@Relatorio')->name('Relatorio')->middleware('auth');

/**___________________________________________________  Rota de Relatorio ____________________________________ */
Route::get('/perfil', 'UserController@perfil')->name('perfil')->middleware('auth');
Route::post('/editar_perfil', 'UserController@editar_perfil')->name('editar_perfil')->middleware('auth');


Route::get('/relatorio/filtrar','RelatorioController@relatorioFiltrar')->name('relatorio.filtrar')->middleware('auth');
