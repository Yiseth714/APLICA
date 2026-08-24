<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\Usuario;
use App\Models\RepositorySql as Sql;
use App\Helpers\QueryFunctions;
use App\Http\Repository\RepositorySql;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Class RoleController
 * @package App\Http\Controllers
 */
class RoleController extends Controller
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
        //Codigo de validación de acceso al modulo y formulario
        /*********************************************************************************/
        $active_user = Auth::user()->id_usuario;
        $id_rol = $this->queryFunctions->getPerfil_id($active_user);
        if ($id_rol === null) return redirect()->route('home')->with('info', 'ACCESO DENEGADO: Su perfil no tiene permisos de acceso para este módulo.');
        
        $acceso = $this->queryFunctions->getValidarAccesoModulo($id_rol->id_rol, '1000');
        if ($acceso === 0) return redirect()->route('home')->with('info', 'ACCESO DENEGADO: Su perfil no tiene permisos de accceso para este módulo.');
        
        else{
            $acceso = $this->queryFunctions->getValidarAccesoFormulario($id_rol->id_rol, '1300');
            if ($acceso === 0) return redirect()->route('home')->with('info', 'ACCESO DENEGADO: Su perfil no tiene acceso para este recurso.');
        }
        /*********************************************************************************/

        $class          = Role::class;
        $table          = 'roles';
        $userModAtList  = $this->queryFunctions->getUsermodAt($class, $table);
        $rolesList      = $this->queryFunctions->getRoles();

        $usermod_at     = isset($_GET['usermod_at']) ? $_GET['usermod_at'] : '';
        $status_at      = isset($_GET['status_at']) ? $_GET['status_at'] : 'A';
        $id_rol         = isset($_GET['id_rol']) ? $_GET['id_rol'] : '';
        $descripcion    = isset($_GET['descripcion_rol']) ? $_GET['descripcion_rol'] : '';
        // $status_at      = !empty($status_at) ? $status_at : 'A';


        $roles = $class::when($usermod_at, function ($query) use ($usermod_at) {
            return $query->orWhere('usermod_at', $usermod_at);
        })->when($status_at, function ($query) use ($status_at) {
            return $query->orWhere('status_at', $status_at);
        })->when($id_rol, function ($query) use ($id_rol) {
            return $query->orWhere('id_rol', $id_rol);
        })->when($descripcion, function ($query) use ($descripcion) {
            return $query->orWhere('descripcion', 'LIKE', '%' . $descripcion . '%');
        })

            ->where('status_at', 'A')
            ->paginate();

        return view('role.index', compact('roles', 'userModAtList', 'rolesList'))->with('i', (request()->input('page', 1) - 1) * $roles->perPage());
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $titulo = '';
        $role = new Role();
        $role->id_rol = Sql::getMaxId('roles', 'id_rol');
        $role->usermod_at = Auth::user()->id_usuario;
        $role->updated_at = date('Y-m-d h:i:s');
        $role->status_at = 'A';
        return view('role.create', compact('role'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        request()->validate(Role::$rules);
        request()->id_rol = Sql::getMaxId('roles', 'id_rol');
        $role = Role::create($request->all());
        return redirect()->route('roles.index')->with('success', 'Rol creado satisfactoriamente.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id_rol)
    {
        $role = Role::where('id_rol', '=', $id_rol)->firstOrFail();
        return view('role.show', compact('role'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id_rol)
    {

        $titulo = '';
        $role = Role::where('id_rol', '=', $id_rol)->firstOrFail();
        return view('role.edit', compact('role'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  Role $role
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id_rol)
    {
        request()->validate(Role::$rules);
        request()->usermod_at = Auth::user()->id_usuario;
        request()->updated_at = date('Y-m-d h:i:s');

        $datosForm = request()->except(['_token', '_method']);
        Role::where('id_rol', '=', $id_rol)->update($datosForm);
        return redirect()->route('roles.index')->with('success', 'Rol actualizado correctamente');
    }

    /**
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    public function destroy($id_rol)
    {
        $role = Role::where('id_rol', $id_rol)->delete();
        return redirect()->route('roles.index')->with('success', 'El Rol se ha borrado correctamente');
    }

    public function updateStatus()
    {
        $id = isset($_POST['id']) ? $_POST['id'] : '';
        if (!empty($id)) {
            Role::where('id_rol', '=', $id)->update(array('status_at' => 'B'));
        }
        return redirect()->route('roles.index')->with('success', 'El Rol se inactivó correctamente');
    }
}
