<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

/*Gestión de usuarios*/
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\PermisoController;
use App\Http\Controllers\UserController;
use App\Models\User;

/*Asitencia*/
use App\Http\Controllers\AreaController;
use App\Http\Controllers\AsistenciaController;
use App\Http\Controllers\DocumentoController;
use App\Http\Controllers\FichaacademicaController;
use App\Http\Controllers\FiltrosController;
use App\Http\Controllers\GrupoController;
use App\Http\Controllers\NovedadeController;
use App\Http\Controllers\ProgramaController;
use App\Http\Controllers\TiponovedadeController;

/*Ambientes */
use App\Http\Controllers\AmbienteController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\InventarioController;
use App\Http\Controllers\AsignacionAmbienteController;
use App\Http\Controllers\DetalleAsignacioneController;
use App\Http\Controllers\TipoNovAmbienteController;

/*Practicas */
use App\Http\Controllers\PracticaController;
use App\Http\Controllers\DetallePracticaController;
use App\Http\Controllers\VisitaController;
use App\Models\DetallePractica;
use App\Models\Practica;


/*Comites */
use App\Http\Controllers\ComiteController;
use App\Http\Controllers\AgendaController;
use App\Http\Controllers\DesercioneController;
use App\Http\Controllers\MotivocitacioneController;
use App\Http\Controllers\ParteController;
use App\Http\Controllers\PlanmejoramientoController;
use App\Notifications\RutaDesercion;
use Illuminate\Support\Facades\Notification;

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

//Ruta de autenticación de usuario
Auth::routes();

//Ruta menu principal
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

//Rutas auxiliares POST protegidas por autenticación
Route::middleware('auth')->group(function () {
    Route::post('getAreas', [AreaController::class, 'getAreas']);
    Route::post('getNoteId', [AsistenciaController::class, 'getNoteIdUser']);
    Route::post('updateAsistence', [AsistenciaController::class, 'createAsistence']);
    Route::post('insertAssign', [PermisoController::class, 'assignFunction']);
    Route::post('updateAssign', [PermisoController::class, 'updateFunction']);
    Route::post('updateNote', [AsistenciaController::class, 'createNote']);
    Route::post('updateStatusArea', [AreaController::class, 'updateStatus']);
    Route::post('updateStatusAsis', [AsistenciaController::class, 'updateStatus']);
    Route::post('updateStatusDocu', [DocumentoController::class, 'updateStatus']);
    Route::post('updateStatusFiac', [FichaacademicaController::class, 'updateStatus']);
    Route::post('updateStatusGrup', [GrupoController::class, 'updateStatus']);
    Route::post('updateStatusNove', [NovedadeController::class, 'updateStatus']);
    Route::post('updateStatusPerm', [PermisoController::class, 'updateStatus']);
    Route::post('updateStatusProg', [ProgramaController::class, 'updateStatus']);
    Route::post('updateStatusRole', [RoleController::class, 'updateStatus']);
    Route::post('updateStatusTino', [TiponovedadeController::class, 'updateStatus']);
    Route::post('updateStatusUsua', [UsuarioController::class, 'updateStatus']);
    Route::post('updateStatusUser', [UserController::class, 'updateStatus']);
    Route::post('updateStatusComi', [ComiteController::class, 'updateStatus']);
    Route::post('updateStatusAgen', [AgendaController::class, 'updateStatus']);
    Route::post('updateStatusAmbi', [AmbienteController::class, 'updateStatus']);
    Route::post('updateStatusCate', [CategoriaController::class, 'updateStatus']);
    Route::post('updateStatusPrac', [PracticaController::class, 'updateStatus']);
    Route::post('updateStatusDetePrac', [DetallePracticaController::class, 'updateStatus']);
    Route::post('updateStatusDese', [DesercioneController::class, 'updateStatus']);
    Route::post('updateStatusTnovAmbi', [TipoNovAmbienteController::class, 'updateStatus']);
    Route::post('updateStatusMoci', [MotivocitacioneController::class, 'updateStatus']);
    Route::post('updateStatusInvent', [InventarioController::class, 'updateStatus']);
    Route::post('updateStatusAsigAmbi', [AsignacionAmbienteController::class, 'updateStatus']);
    Route::post('updateStatusDetalleAsig', [DetalleAsignacioneController::class, 'updateStatus']);
    Route::post('updateStatusVisita', [VisitaController::class, 'updateStatus']);
    Route::post('updateStatusPlanMejo', [PlanmejoramientoController::class, 'updateStatus']);
});

//Rutas de formulario de Asistencias
Route::get('/desercion/{id_desercion}/pdf', [DesercioneController::class, 'exportToPdf'])->middleware('auth')->name('desercion.pdf');
Route::resource('areas', AreaController::class)->middleware('auth');
Route::resource('asistencias', AsistenciaController::class)->middleware('auth');
Route::resource('documentos', DocumentoController::class)->middleware('auth');
Route::resource('fichaacademicas', FichaacademicaController::class)->middleware('auth');
Route::get('/fichaacademicas/{id_ficha_academica}/novedades', [FichaacademicaController::class, 'novedades'])->middleware('auth')->name('fichaacademicas.novedades');
Route::resource('grupos', GrupoController::class)->middleware('auth');
Route::resource('novedades', NovedadeController::class)->middleware('auth');
Route::resource('permisos', PermisoController::class)->middleware('auth');
Route::resource('programas', ProgramaController::class)->middleware('auth');
Route::resource('roles', RoleController::class)->middleware('auth');
Route::resource('tiponovedades', TiponovedadeController::class)->middleware('auth');
Route::resource('usuarios', UsuarioController::class)->middleware('auth');
Route::resource('user', UserController::class)->middleware('auth');
Route::resource('users', UserController::class)->middleware('auth');
Route::resource('deserciones', DesercioneController::class)->middleware('auth');

Route::get('/import', [FichaacademicaController::class, 'import'])->middleware('auth')->name('importDf14');
Route::post('fichaacademicas.import',  [FichaacademicaController::class, 'df14'])->middleware('auth')->name('df14');

Route::get('/show1/{id}', [UserController::class, 'show1'])->middleware('auth')->name('users.show1');
Route::get('/edit1/{id}', [UserController::class, 'edit1'])->middleware('auth')->name('users.edit1');
Route::put('/users/user/{id}/update-cuenta', [UserController::class, 'updateCuenta'])->middleware('auth')->name('users.updateCuenta');

Route::get('/index1', [UserController::class, 'index1'])->middleware('auth')->name('users.index1');
Route::get('/profile', [UserController::class, 'profile'])->middleware('auth')->name('users.profile');
Route::get('/status', [UserController::class, 'status'])->middleware('auth')->name('users.status');
Route::get('/analytical', [UserController::class, 'analytical'])->middleware('auth')->name('users.analytical');
Route::post('analytical', [UserController::class, 'analytical'])->middleware('auth')->name('users.analytical1');

Route::get('/viewer', [UserController::class, 'viewer'])->middleware('auth')->name('users.viewer');
Route::post('viewer', [UserController::class, 'viewer'])->middleware('auth')->name('users.viewer1');
Route::get('/about', [UserController::class, 'about'])->middleware('auth')->name('users.about');

Route::get('/lectorqr', [AsistenciaController::class, 'lectorqr'])->middleware('auth')->name('lectorqr');
Route::patch('/user/{id}/update-password', [UserController::class, 'updatePassword'])->middleware('auth')->name('user.updatePassword');

Route::get('/get/grupos/usuarios', [GrupoController::class, 'getUsuariosSelect2'])->middleware('auth');
Route::get('/get/grupos/usuarios/id', [GrupoController::class, 'getUsuarioSelect2'])->middleware('auth');
Route::get('/get/grupos/fichas', [GrupoController::class, 'getFichasSelect2'])->middleware('auth');
Route::get('/get/grupos/fichas/id', [GrupoController::class, 'getFichaSelect2'])->middleware('auth');

Route::get('/get/novedades/fichas', [NovedadeController::class, 'getFichasSelect2'])->middleware('auth');
Route::get('/get/novedades/fichas/id', [NovedadeController::class, 'getFichaSelect2'])->middleware('auth');
Route::get('/get/novedades/aprendices', [NovedadeController::class, 'getAprendicesSelect2'])->middleware('auth');
Route::get('/get/novedades/asistencias', [NovedadeController::class, 'getAsistenciasSelect2'])->middleware('auth');

Route::get('/get/asistencias/fichas', [AsistenciaController::class, 'getFichasSelect2'])->middleware('auth');
Route::get('/get/asistencias/fichas/id', [AsistenciaController::class, 'getFichaSelect2'])->middleware('auth');

//Rutas para formularios comité
Route::resource('motivocitaciones', MotivocitacioneController::class)->middleware('auth');
Route::resource('agendas', AgendaController::class)->middleware('auth');
Route::resource('comites', ComiteController::class)->middleware('auth');
Route::resource('partes', ParteController::class)->middleware('auth');
Route::resource('planmejoramientos', PlanmejoramientoController::class)->middleware('auth');
Route::get('/planmejoramientos/create/{id_comite}', [PlanmejoramientoController::class, 'create'])->middleware('auth')->name('planmejoramientos.create');

Route::get('/get/partes/usuarios', [MotivocitacioneController::class, 'getPartesSelect2'])->middleware('auth');
Route::get('/get/partes/usuarios/id', [MotivocitacioneController::class, 'getParteSelect2'])->middleware('auth');
Route::get('/calendar', [AgendaController::class, 'calendar'])->middleware('auth')->name('calendar');
Route::post('returnDataCaledar', [ComiteController::class, 'returnDataCaledar'])->middleware('auth');
Route::get('agendaCrear/{date}', [ComiteController::class, 'create'])->middleware('auth');
Route::get('agendas/create', [ComiteController::class, 'create'])->middleware('auth')->name('agendas.create');
Route::get('partes/create', [ComiteController::class, 'create'])->middleware('auth')->name('partes.create');
Route::get('agendas/{id_agenda}/edit', [AgendaController::class, 'edit'])->middleware('auth')->name('agendas.edit');

//Rutas para formularios de seguimieno a paractica
Route::resource('practicas', PracticaController::class)->middleware('auth');
Route::get('/get/detalle-practicas/aprendices', [DetallePracticaController::class, 'getAprendicesSelect2'])->middleware('auth');
Route::get('/get/detalle-practicas/lideres', [DetallePracticaController::class, 'getLideresSelect2'])->middleware('auth');
Route::resource('visitas', VisitaController::class)->middleware('auth');
Route::resource('detalle-practica', DetallePracticaController::class)->middleware('auth');

Route::get('crear', [PracticaController::class, 'create'])->middleware('auth')->name('practica.create');
Route::get('index', [PracticaController::class, 'index'])->middleware('auth')->name('practica.index');
Route::get('detallePracticaPorFicha/{id_practica}', [DetallePracticaController::class, 'detallePracticaPorFicha'])->middleware('auth')->name('detallePracticaPorFicha');
Route::get('detallePracticaDocumento/{id_usuario}', [DocumentoController::class, 'detallePracticaDocumento'])->middleware('auth')->name('detallePracticaDocumento');
Route::get('descargarDocumento/{id_documento}', [DocumentoController::class, 'descargar'])->middleware('auth')->name('documentos.descargar');
Route::get('forzarDescargarDocumento/{id_documento}', [DocumentoController::class, 'forzarDescarga'])->middleware('auth')->name('documentos.forzarDescargar');
Route::get('visitasPorAprendiz/{id_usuario}', [VisitaController::class, 'visitasPorAprendiz'])->middleware('auth')->name('visitasPorAprendiz');
Route::get('crearPermiso/{id_modulo}/{id_roll}', [PermisoController::class, 'create'])->middleware('auth')->name('crearPermiso');
Route::get('/obtenerUsuarioPorMotivo/{id_motivo_citacion}', [ComiteController::class, 'obtenerUsuarioPorMotivo'])->middleware('auth');

//Rutas de formulario de ambientes
Route::resource('ambientes', AmbienteController::class)->middleware('auth');
Route::resource('categorias', CategoriaController::class)->middleware('auth');
Route::resource('inventarios', InventarioController::class)->middleware('auth');
Route::resource('asignacion_ambientes', AsignacionAmbienteController::class)->middleware('auth');
Route::resource('detalle_asignacion_ambientes', DetalleAsignacioneController::class)->middleware('auth');
Route::resource('tipo_nov_ambientes', TipoNovAmbienteController::class)->middleware('auth');

//Rutas para formularios modulo de ayudas
Route::get('/visorpdf/{pdf}', [DocumentoController::class, 'visorpdf'])->middleware('auth')->name('documentos.visorpdf');

// Respaldo para cuando el enlace public/storage no existe: sirve el archivo
// desde el disco public. Requiere sesion iniciada.
Route::get('/storage/{path}', function ($path) {
    if (str_contains($path, '..')) {
        abort(404);
    }
    $filePath = storage_path('app/public/' . $path);
    if (!is_file($filePath)) {
        abort(404, 'El archivo solicitado no se encuentra en el servidor.');
    }
    return response()->file($filePath);
})->where('path', '.*')->middleware('auth')->name('storage.file');
