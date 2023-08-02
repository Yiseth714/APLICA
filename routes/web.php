<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AreaController;
use App\Http\Controllers\AsistenciaController;
use App\Http\Controllers\ComiteController;
use App\Http\Controllers\DocumentoController;
use App\Http\Controllers\FichaacademicaController;
use App\Http\Controllers\FiltrosController;
use App\Http\Controllers\GrupoController;
use App\Http\Controllers\NovedadeController;
use App\Http\Controllers\PermisoController;
use App\Http\Controllers\ProgramaController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\RolpermisoController;
use App\Http\Controllers\TiponovedadeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
     return view('auth.login');
});

/* Route::get('/user', function () {
     return view('user.index');
});
 */
//Ruta de autenticación de usuario
Auth::routes();

//Ruta menu principal
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
//Route::get('fichaacademicas/import', [FichaacademicaController::class, 'import'])->name('fichaacademicas.import');

Route::post('getAreas', [AreaController::class, 'getAreas']);
Route::post('updateAsistence', [AsistenciaController::class, 'createAsistence']);
Route::post('updateStatusArea', [AreaController::class, 'updateStatus']);
Route::post('updateStatusAsis', [AsistenciaController::class, 'updateStatus']);
Route::post('updateStatusDocu', [DocumentoController::class, 'updateStatus']);
Route::post('updateStatusFiac', [FichaacademicaController::class, 'updateStatus']);
Route::post('updateStatusGrup', [GrupoController::class, 'updateStatus']);
Route::post('updateStatusNove', [NovedadeController::class, 'updateStatus']);
Route::post('updateStatusPerm', [PermisoController::class, 'updateStatus']);
Route::post('updateStatusProg', [ProgramaController::class, 'updateStatus']);
Route::post('updateStatusRole', [RoleController::class, 'updateStatus']);
Route::post('updateStatusRope', [RolpermisoController::class, 'updateStatus']);
Route::post('updateStatusTino', [TiponovedadeController::class, 'updateStatus']);
Route::post('updateStatusUsua', [UsuarioController::class, 'updateStatus']);
Route::post('updateStatusUser', [UserController::class, 'updateStatus']);

Route::post('updateStatusComi', [ComiteController::class, 'updateStatus']);


//Ruta para cada uno de los formularios
Route::resource('areas', AreaController::class)->middleware('auth');
Route::resource('asistencias', AsistenciaController::class)->middleware('auth');
Route::resource('documentos', DocumentoController::class)->middleware('auth');
Route::resource('fichaacademicas', FichaacademicaController::class)->middleware('auth');
Route::resource('grupos', GrupoController::class)->middleware('auth');
Route::resource('novedades', NovedadeController::class)->middleware('auth');
Route::resource('permisos', PermisoController::class)->middleware('auth');
Route::resource('programas', ProgramaController::class)->middleware('auth');
Route::resource('roles', RoleController::class)->middleware('auth');
Route::resource('rolpermisos', RolpermisoController::class)->middleware('auth');
Route::resource('tiponovedades', TiponovedadeController::class)->middleware('auth');
Route::resource('usuarios', UsuarioController::class)->middleware('auth');
Route::resource('user', UserController::class)->middleware('auth');

Route::resource('comites', ComiteController::class)->middleware('auth');

Route::patch('/user/{id}/update-password', [UserController::class, 'updatePassword'])->middleware('auth')->name('user.updatePassword');
Route::patch('/fichaacademicas/{id_ficha_academica}/import', [FichaacademicaController::class, 'import'])->middleware('auth')->name('fichaacademicas.import');

// Route::get('/user/create',[UserController::class,'create']);

/* Route::get('/user', function () {
     return view('user.index');
}); */







