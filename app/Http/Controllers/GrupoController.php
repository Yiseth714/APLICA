<?php

namespace App\Http\Controllers;

use App\Models\Grupo;
use App\Models\RepositorySql as Sql;
use App\Helpers\QueryFunctions;
use App\Http\Repository\RepositorySql;
use App\Models\Fichaacademica;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Class GrupoController
 * @package App\Http\Controllers
 */
class GrupoController extends Controller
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
        
        $acceso = $this->queryFunctions->getValidarAccesoModulo($id_rol->id_rol, '2000');
        if ($acceso === 0) return redirect()->route('home')->with('info', 'ACCESO DENEGADO: Su perfil no tiene permisos de accceso para este módulo.');
        
        else{
            $acceso = $this->queryFunctions->getValidarAccesoFormulario($id_rol->id_rol, '2400');
            if ($acceso === 0) return redirect()->route('home')->with('info', 'ACCESO DENEGADO: Su perfil no tiene acceso para este recurso.');
        }
        /*********************************************************************************/
        
        $class                  = Grupo::class;
        $table                  = 'grupos';
        $userModAtList          = $this->queryFunctions->getUsermodAt($class, $table);
        $fichasAcademicasList   = $this->queryFunctions->getFichasGrupo($class, $table);
        // $gruposList             = $this->queryFunctions->getGrupos();
        $usuariosList           = $this->queryFunctions->getUsuariosGrupos($class, $table);

        $usuario_grupo = Usuario::selectRaw("CONCAT(id_usuario, ' - ', ' ', nombre, ' ', apellido) AS nombre_completo, id_usuario")
            ->pluck('nombre_completo', 'id_usuario');

        $usermod_at         = isset($_GET['usermod_at']) ? $_GET['usermod_at'] : '';
        $status_at          = isset($_GET['status_at']) ? $_GET['status_at'] : 'A';
        // $grupo              = isset($_GET['id_grupo']) ? $_GET['id_grupo'] : '';
        $ficha_academica    = isset($_GET['id_ficha_academica']) ? $_GET['id_ficha_academica'] : '';
        $usuario_grupo      = isset($_GET['id_usuario']) ? $_GET['id_usuario'] : '';
        /*   $status_at          = !empty($status_at) ? $status_at : 'A'; */

        $grupos = $class::when($usermod_at, function ($query) use ($usermod_at) {
            return $query->where('usermod_at', $usermod_at);
        })
            ->when($status_at, function ($query) use ($status_at) {
                return $query->where('status_at', $status_at);
            })
            ->when($ficha_academica, function ($query) use ($ficha_academica) {
                return $query->where('id_ficha_academica', $ficha_academica);
            })
            ->when($usuario_grupo, function ($query) use ($usuario_grupo) {
                return $query->where('id_usuario', 'LIKE', '%' . $usuario_grupo . '%');
            })

            ->where('status_at', 'A')
            ->orderBy('id_grupo', 'desc')
            ->paginate();

        return view('grupo.index', compact('grupos', 'userModAtList', 'fichasAcademicasList', 'usuariosList'))->with('i', (request()->input('page', 1) - 1) * $grupos->perPage());
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $titulo = '';
        $grupo = new Grupo();
        $grupo->id_grupo = Sql::getMaxId('grupos', 'id_grupo');
        $grupo->usermod_at = Auth::user()->id_usuario;
        $grupo->updated_at = date('Y-m-d h:i:s');
        $grupo->status_at = 'A';

        $usuarios = Usuario::where('id_usuario', $grupo->id_usuario)->first();
        $usuario_grupo = Usuario::selectRaw("CONCAT(id_usuario, ' - ', ' ', nombre, ' ', apellido) AS nombre_completo, id_usuario")
            ->pluck('nombre_completo', 'id_usuario');
        $fichasacademicasList = Fichaacademica::all();

        return view('grupo.create', compact('grupo', 'usuario_grupo', 'usuarios', 'fichasacademicasList'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        request()->validate(Grupo::$rules);
        request()->id_grupo = Sql::getMaxId('grupos', 'id_grupo');
        $grupo = Grupo::create($request->all());
        return redirect()->route('grupos.index')->with('success', 'Grupo creado satisfactoriamente.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id_grupo)
    {
        $grupo = Grupo::where('id_grupo', '=', $id_grupo)->firstOrFail();
        $usuario_grupo = Usuario::selectRaw("CONCAT(id_usuario, ' - ', ' ', nombre, ' ', apellido) AS nombre_completo, id_usuario")
            ->pluck('nombre_completo', 'id_usuario');

        return view('grupo.show', compact('grupo', 'usuario_grupo'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */

    public function edit($id_grupo)
    {
        $titulo = '';
        $grupo = Grupo::where('id_grupo', '=', $id_grupo)->firstOrFail();
        $usuarios = Usuario::where('id_usuario', $grupo->id_usuario)->first();
        $usuario_grupo = Usuario::selectRaw("CONCAT(id_usuario, ' - ', ' ', nombre, ' ', apellido) AS nombre_completo, id_usuario")
            ->pluck('nombre_completo', 'id_usuario');
        $fichasacademicasList = Fichaacademica::all();

        return view('grupo.edit', compact('grupo', 'usuarios', 'usuario_grupo', 'fichasacademicasList'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  Grupo $grupo
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id_grupo)
    {
        request()->validate(Grupo::$rules);
        request()->usermod_at = Auth::user()->id_usuario;
        request()->updated_at = date('Y-m-d h:i:s');

        $datosForm = request()->except(['_token', '_method']);
        Grupo::where('id_grupo', '=', $id_grupo)->update($datosForm);
        return redirect()->route('grupos.index')->with('success', 'Grupo actualizado correctamente');
    }

    /**
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    public function destroy($id_grupo)
    {
        $grupo = Grupo::where('id_grupo', $id_grupo)->delete();
        return redirect()->route('grupos.index')->with('success', 'Grupo deleted successfully');
    }

    public function updateStatus()
    {
        $id = isset($_POST['id']) ? $_POST['id'] : '';
        if (!empty($id)) {
            Grupo::where('id_grupo', '=', $id)->update(array('status_at' => 'B'));
        }
        return redirect()->route('grupos.index')->with('success', 'Grupo inactivo correctamente');
    }

    public function getUsuariosSelect2(Request $request)
    {
        $search = $request->input('q');
        $data = Usuario::where('id_usuario', 'LIKE', '%' . $search . '%')

            ->when($search, function ($query) use ($search) {
                return $query->orWhere('nombre', 'LIKE', '%' . $search . '%');
            })
            ->when($search, function ($query) use ($search) {
                return $query->orWhere('apellido', 'LIKE', '%' . $search . '%');
            })

            ->paginate(20);

        // $data = Usuario::where('nombre', 'LIKE', '%' . $search . '%')->get();

        $results = [];
        foreach ($data as $item) {
            $results[] = ['id' => $item->id_usuario, 'text' =>  '( ' . $item->id_usuario . ' ) - ' . $item->nombre . ' ' . $item->apellido]; // Replace 'name' with the actual attribute you want to display in the dropdown
        }

        return response()->json($results);
    }

    public function getUsuarioSelect2(Request $request)
    {
        $id = $request->input('id');
        $item = Usuario::find($id);

        if ($item) {
            return response()->json(['id' => $item->id_usuario, 'text' =>  '( ' . $item->id_usuario . ' ) - ' . $item->nombre . ' ' . $item->apellido]); // Replace 'name' with the actual attribute you want to display in the dropdown
        }

        return response()->json(null);
    }

    public function getFichasSelect2(Request $request)
    {
        $search = $request->input('q');
        $data = Fichaacademica::where('id_ficha_academica', 'LIKE', '%' . $search . '%')

            ->when($search, function ($query) use ($search) {
                return $query->orWhere('descripcion', 'LIKE', '%' . $search . '%');
            })

            ->paginate(20);

        $results = [];
        foreach ($data as $item) {
            $results[] = ['id' => $item->id_ficha_academica, 'text' =>  '( ' . $item->id_ficha_academica . ' ) - ' . $item->descripcion];
        }

        return response()->json($results);
    }

    public function getFichaSelect2(Request $request)
    {
        $id = $request->input('id');
        $item = Fichaacademica::find($id);

        if ($item) {
            return response()->json(['id' => $item->id_ficha_academica, 'text' =>  '( ' . $item->id_ficha_academica . ' ) - ' . $item->descripcion]);
        }

        return response()->json(null);
    }
}
