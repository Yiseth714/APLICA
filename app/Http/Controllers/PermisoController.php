<?php

namespace App\Http\Controllers;

use App\Models\Permiso;
use App\Models\Role;
use App\Models\RepositorySql as Sql;
use App\Helpers\QueryFunctions;
use App\Http\Repository\RepositorySql;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Debug_Structure as st;

/**
 * Class PermisoController
 * @package App\Http\Controllers
 */
class PermisoController extends Controller
{
    public $queryFunctions;

    public function __construct()
    {
        $this->queryFunctions = new QueryFunctions();
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $class          = Permiso::class;
        $table          = 'permisos';
        $userModAtList  = $this->queryFunctions->getUsermodAt($class, $table);
        $permisosList   = $this->queryFunctions->getPermisos();

        $usermod_at     = isset($_GET['usermod_at']) ? $_GET['usermod_at'] : '';
        $status_at      = isset($_GET['status_at']) ? $_GET['status_at'] : 'A';
        $id_rol         = isset($_GET['id_rol']) ? $_GET['id_rol'] : '';
        $id_modulo      = isset($_GET['id_modulo']) ? $_GET['id_modulo'] : '';
        $id_formulario  = isset($_GET['id_formulario']) ? $_GET['id_formulario'] : '';
        $lectura        = isset($_GET['lectura']) ? $_GET['lectura'] : '';
       
        $permisos = $class::when($usermod_at, function ($query) use ($usermod_at) {
            return $query->orWhere('usermod_at', $usermod_at);
        })
            ->when($status_at, function ($query) use ($status_at) {
                return $query->orWhere('status_at', $status_at);
            })
            ->when($id_rol, function ($query) use ($id_rol) {
                return $query->orWhere('id_rol', $id_rol);
            })
            ->when($id_modulo, function ($query) use ($id_modulo) {
                return $query->orWhere('id_modulo', '=', $id_modulo);
            })
            ->when($id_formulario, function ($query) use ($id_formulario) {
                return $query->orWhere('id_formulario', '=', $id_formulario);
            })
            ->when($lectura, function ($query) use ($lectura) {
                return $query->orWhere('lectura', '=', $lectura);
            })
            ->where('status_at', 'A')
            ->paginate();

        return view('permiso.index', compact('permisos', 'userModAtList', 'permisosList'))->with('i', (request()->input('page', 1) - 1) * $permisos->perPage());
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $titulo = '';
        st::rlog($request);
        $permiso = new Permiso();
        $permiso->id_permiso = Sql::getMaxId('permisos', 'id_permiso'); 
        $permiso->usermod_at = Auth::user()->id_usuario;
        $permiso->updated_at = date('Y-m-d h:i:s');
        $permiso->status_at = 'A';
        $roles = Role::pluck('nombre', 'id_rol');
        $modulos = Sql::getModulos();
        $formularios = Sql::getFormularios();
        return view('permiso.create', compact('permiso', 'roles', 'modulos', 'formularios'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        request()->validate(Permiso::$rules);
        $permiso = Permiso::create($request->all());
        return redirect()->route('permisos.index')->with('success', 'Permiso creado correctamente.');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id_permiso)
    {
        $titulo = '';
        $permiso = Permiso::where('id_permiso', '=', $id_permiso)->firstOrFail();
        $roles = Role::pluck('nombre', 'id_rol');
        $modulos = Modulo::pluck('nombre', 'id_modulo');
        $formularios = Formulario::pluck('nombre', 'id_formulario');
        return view('permiso.edit', compact('permiso', 'roles', 'modulos', 'formularios'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  Permiso $permiso
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id_permiso)
    {
        request()->validate(Permiso::$rules);
        request()->usermod_at = Auth::user()->id_usuario;
        request()->updated_at = date('Y-m-d h:i:s');
        
        $datosForm = request()->except(['_token', '_method']);
        Permiso::where('id_permiso', '=', $id_permiso)->update($datosForm);
        return redirect()->route('permisos.index')->with('success', 'Permiso actualizado correctamente');
    }

    /**
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    public function destroy($id_permiso)
    {
        $permiso = Permiso::where('id_permiso', $id_permiso)->delete();
        return redirect()->route('permisos.index')->with('success', 'Permiso deleted successfully');
    }

    public function updateStatus(){
        $id = isset($_POST['id']) ? $_POST['id'] : '';
        if (!empty($id)) {
            Permiso::where('id_permiso', '=', $id)->update(array('status_at' => 'B'));
        }
        return redirect()->route('permisos.index')->with('success', 'El permiso se inactivó');

    }
}
