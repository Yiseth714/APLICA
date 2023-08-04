<?php

namespace App\Http\Controllers;

use App\Models\Rolpermiso;
use App\Models\Role;
use App\Models\Permiso;
use App\Models\RepositorySql as Sql;
use App\Helpers\QueryFunctions;
use App\Http\Repository\RepositorySql;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Class RolpermisoController
 * @package App\Http\Controllers
 */
class RolpermisoController extends Controller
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
        $class          = Rolpermiso::class;
        $table          = 'rolpermisos';
        $userModAtList  = $this->queryFunctions->getUsermodAt($class, $table);
        $rolesList      = $this->queryFunctions->getRoles();
        $permisosList   = $this->queryFunctions->getrolPermisos();

        $usermod_at     = isset($_GET['usermod_at']) ? $_GET['usermod_at'] : '';
        $status_at      = isset($_GET['status_at']) ? $_GET['status_at'] : 'A';
        $id_rol         = isset($_GET['id_rol']) ? $_GET['id_rol'] : '';
        $id_permiso     = isset($_GET['id_permiso']) ? $_GET['id_permiso'] : '';
        // $status_at      = !empty($status_at) ? $status_at : 'A';

        $rolpermisos = $class::when($usermod_at, function ($query) use ($usermod_at) {
            return $query->orWhere('usermod_at', $usermod_at);
        })->when($status_at, function ($query) use ($status_at) {
            return $query->orWhere('status_at', $status_at);
        })->when($id_rol, function ($query) use ($id_rol) {
            return $query->orWhere('id_rol', $id_rol);
        })->when($id_permiso, function ($query) use ($id_permiso) {
            return $query->orWhere('id_permiso', $id_permiso);
        })

            ->where('status_at', 'A')
            ->paginate();

        return view('rolpermiso.index', compact('rolpermisos', 'userModAtList', 'rolesList', 'permisosList'))->with('i', (request()->input('page', 1) - 1) * $rolpermisos->perPage());
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $titulo = '';
        $rolpermiso = new Rolpermiso();
        $rolpermiso->id = Sql::getMaxId('rolpermisos', 'id');
        $rolpermiso->usermod_at = Auth::user()->id_usuario;
        $rolpermiso->updated_at = date('Y-m-d h:i:s');
        $rolpermiso->status_at = 'A';

        $role = Role::where('id_rol', $rolpermiso->id_rol)->first();
        $roles = Role::pluck('nombre', 'id_rol');
        $permisos = Permiso::pluck('nombre', 'id_permiso');

        // dd($rolpermiso);

        return view('rolpermiso.create', compact('rolpermiso', 'role', 'roles', 'permisos'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        request()->validate(Rolpermiso::$rules);
        $rolpermiso = Rolpermiso::create($request->all());
        return redirect()->route('rolpermisos.index')->with('success', 'La relación del rol con el permiso se ha creado satisfactoriamente.');
    }


    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $rolpermiso = Rolpermiso::where('id', '=', $id)->firstOrFail();
        $permisos = Permiso::pluck('nombre', 'id_permiso');
        $roles = Role::pluck('nombre', 'id_rol');
        return view('rolpermiso.show', compact('rolpermiso', 'permisos', 'roles'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $titulo = '';
        $rolpermiso = Rolpermiso::where('id', '=', $id)->firstOrFail();
        $permisos = Permiso::pluck('nombre', 'id_permiso');
        $roles = Role::pluck('nombre', 'id_rol');

        $role = Role::where('id_rol', $rolpermiso->id_rol)->first();


        return view('rolpermiso.edit', compact('rolpermiso', 'role', 'roles', 'permisos'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  Rolpermiso $rolpermiso
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Rolpermiso $rolpermiso)
    {
        request()->validate(Rolpermiso::$rules);
        request()->usermod_at = Auth::user()->id_usuario;
        request()->updated_at = date('Y-m-d h:i:s');

        $datosForm = request()->except(['_token', '_method']);
        Rolpermiso::where('id', '=', $rolpermiso->id)->update($datosForm);
        return redirect()->route('rolpermisos.index')->with('success', 'La relación Rol Permiso se ha actualizado correctamente');
    }

    /**
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    public function destroy($id)
    {
        $rolpermiso = Rolpermiso::where('id', $id)->delete();
        return redirect()->route('rolpermisos.index')->with('success', 'La relación del rol con el permiso deleted successfully');
    }

    public function updateStatus()
    {
        $id = isset($_POST['id']) ? $_POST['id'] : '';
        if (!empty($id)) {
            Rolpermiso::where('id', '=', $id)->update(array('status_at' => 'B'));
        }
        return redirect()->route('rolpermisos.index')->with('success', 'El Rol Permiso se ha inactivado');
    }
}
