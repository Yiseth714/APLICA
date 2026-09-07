<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use App\Models\Grupo;
use App\Models\Role;
use App\Models\RepositorySql as Sql;
use App\Helpers\QueryFunctions;
use App\Http\Repository\RepositorySql;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Class UsuarioController
 * @package App\Http\Controllers
 */
class UsuarioController extends Controller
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
            $acceso = $this->queryFunctions->getValidarAccesoFormulario($id_rol->id_rol, '1200');
            if ($acceso === 0) return redirect()->route('home')->with('info', 'ACCESO DENEGADO: Su perfil no tiene acceso para este recurso.');
        }
        /*********************************************************************************/

        $class          = Usuario::class;
        $table          = 'usuarios';
        $userModAtList  = $this->queryFunctions->getUsermodAt($class, $table);
        $rolesList      = $this->queryFunctions->getRoles();

        $usermod_at     = isset($_GET['usermod_at']) ? $_GET['usermod_at'] : '';
        $status_at      = isset($_GET['status_at']) ? $_GET['status_at'] : 'A';
        $id_rol         = isset($_GET['id_rol']) ? $_GET['id_rol'] : '';
        $nombre         = isset($_GET['nombre']) ? $_GET['nombre'] : '';
        $apellido       = isset($_GET['apellido']) ? $_GET['apellido'] : '';
        $id_usuario     = isset($_GET['id_usuario']) ? $_GET['id_usuario'] : '';
        // $status_at      = !empty($status_at) ? $status_at : 'A';

        $usuarios = $class::when($usermod_at, function ($query) use ($usermod_at) {
            return $query->where('usermod_at', $usermod_at);
        })
            ->when($status_at, function ($query) use ($status_at) {
                return $query->where('status_at', $status_at);
            })
            ->when($id_rol, function ($query) use ($id_rol) {
                return $query->where('id_rol', $id_rol);
            })
            ->when($nombre, function ($query) use ($nombre) {
                return $query->where('nombre', 'LIKE', '%' . $nombre . '%');
            })
            ->when($apellido, function ($query) use ($apellido) {
                return $query->where('apellido', 'LIKE', '%' . $apellido . '%');
            })
            ->when($id_usuario, function ($query) use ($id_usuario) {
                return $query->where('usuarios.id_usuario', 'LIKE', '%' . $id_usuario . '%');
            })

            ->where('status_at', 'A')
            ->orderBy('id_usuario', 'desc')
            ->paginate();


        return view('usuario.index', compact('usuarios', 'userModAtList', 'rolesList'))->with('i', (request()->input('page', 1) - 1) * $usuarios->perPage());
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $titulo = '';
        $usuario = new Usuario();
        $usuario->usermod_at = Auth::user()->id_usuario;
        $usuario->updated_at = date('Y-m-d h:i:s');
        $usuario->status_at = 'A';
        $roles = Role::pluck('nombre', 'id_rol');
        return view('usuario.create', compact('usuario', 'roles'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        request()->validate(Usuario::$rules_store);
        $usuario = Usuario::create($request->all());
        return redirect()->route('usuarios.index')->with('success', 'Usuario creado satisfactoriamente.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id_usuario)
    {
        $usuario = Usuario::where('id_usuario', '=', $id_usuario)->firstOrFail();
        $roles = Role::pluck('nombre', 'id_rol');
        return view('usuario.show', compact('usuario', 'roles'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id_usuario)
    {
        $titulo = '';
        $usuario = Usuario::where('id_usuario', '=', $id_usuario)->firstOrFail();
        $roles = Role::pluck('nombre', 'id_rol');
        return view('usuario.edit', compact('usuario', 'roles'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  Usuario $usuario
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id_usuario)
    {
        request()->validate(Usuario::$rules_edit);
        request()->usermod_at = Auth::user()->id_usuario;
        request()->updated_at = date('Y-m-d h:i:s');

        $datosForm = request()->except(['_token', '_method']);
        Usuario::where('id_usuario', '=', $id_usuario)->update($datosForm);
        return redirect()->route('usuarios.index')->with('success', 'Usuario actualizado correctamente');
    }

    /**
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    // public function destroy($id_usuario)
    // {
    //     $usuario = Usuario::where('id_usuario', $id_usuario)->delete();
    //     return redirect()->route('usuarios.index')->with('success', 'Usuario deleted successfully');
    // }

    public function updateStatus()
    {
        $id = isset($_POST['id']) ? $_POST['id'] : '';
        if (!empty($id)) {
            Grupo::where('id_usuario', '=', $id)->update(array('status_at' => 'B'));
            Usuario::where('id_usuario', '=', $id)->update(array('status_at' => 'B'));
        }
        return redirect()->route('usuarios.index')->with('success', 'Usuario Inactivado correctamente');
    }
}
