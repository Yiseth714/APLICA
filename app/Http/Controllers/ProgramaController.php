<?php

namespace App\Http\Controllers;

use App\Models\Programa;
use App\Models\Area;
use App\Models\Usuario;
use App\Models\RepositorySql as Sql;
use App\Helpers\QueryFunctions;
use App\Http\Repository\RepositorySql;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Class ProgramaController
 * @package App\Http\Controllers
 */
class ProgramaController extends Controller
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
            $acceso = $this->queryFunctions->getValidarAccesoFormulario($id_rol->id_rol, '2200');
            if ($acceso === 0) return redirect()->route('home')->with('info', 'ACCESO DENEGADO: Su perfil no tiene acceso para este recurso.');
        }
        /*********************************************************************************/
        
        $class                  = Programa::class;
        $table                  = 'programas';
        $programa = [];
        $userModAtList          = $this->queryFunctions->getUsermodAt($class, $table);
        $programasList          = $this->queryFunctions->getProgramas();
        $areasList              = $this->queryFunctions->getAreas();
        $coordinadoresList      = $this->queryFunctions->getCoordinadoresProgramas($class, $table);


        $usermod_at     = isset($_GET['usermod_at']) ? $_GET['usermod_at'] : '';
        $status_at      = isset($_GET['status_at']) ? $_GET['status_at'] : 'A';
        $programa       = isset($_GET['nombre']) ? $_GET['nombre'] : '';
        $id_area        = isset($_GET['id_area']) ? $_GET['id_area'] : '';
        $descripcion    = isset($_GET['descripcion']) ? $_GET['descripcion'] : '';
        $coordinador    = isset($_GET['coordinador']) ? $_GET['coordinador'] : '';

        $coordinadores  = $this->queryFunctions->getUsuarioFiltradoRol('2');

        $programas = $class::when($usermod_at, function ($query) use ($usermod_at) {
            return $query->orWhere('usermod_at', $usermod_at);
        })
            ->when($status_at, function ($query) use ($status_at) {
                return $query->orWhere('status_at', $status_at);
            })
            ->when($programa, function ($query) use ($programa) {
                return $query->orWhere('nombre', $programa);
            })
            ->when($id_area, function ($query) use ($id_area) {
                return $query->orWhere('id_area', $id_area);
            })
            ->when($coordinador, function ($query, $coordinador) {
                return $query->orWhere('coordinador', $coordinador);
            })
            ->when($descripcion, function ($query) use ($descripcion) {
                return $query->orWhere('descripcion', 'LIKE', '%' . $descripcion . '%');
            })

            ->where('status_at', 'A')
            ->paginate();

        return view('programa.index', compact('programa', 'programas', 'userModAtList', 'programasList', 'coordinadores', 'areasList', 'coordinadoresList'))->with('i', (request()->input('page', 1) - 1) * $programas->perPage());
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $titulo = '';
        $programa = new Programa();
        // $programa->id_programa = Sql::getMaxId('programas', 'id_programa');
        $programa->usermod_at = Auth::user()->id_usuario;
        $programa->updated_at = date('Y-m-d h:i:s');
        $programa->status_at = 'A';
        $areas = Area::pluck('nombre', 'id_area');
        $usuarios = Usuario::pluck('nombre', 'id_usuario');

        $coordinadores = $this->queryFunctions->getUsuarioFiltradoRol('2');

        return view('programa.create', compact('programa', 'areas', 'usuarios', 'coordinadores'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        request()->validate(Programa::$rules_store);
        $programa = Programa::create($request->all());
        return redirect()->route('programas.index')->with('success', 'Programa created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id_programa)
    {
        $programa = Programa::where('id_programa', '=', $id_programa)->firstOrFail();
        $areas = Area::pluck('nombre', 'id_area');
        $usuarios = Usuario::pluck('nombre', 'id_usuario');

        $coordinadores = $this->queryFunctions->getUsuarioFiltradoRol('2');

        return view('programa.show', compact('programa', 'areas', 'usuarios', 'coordinadores'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id_programa)
    {
        $titulo = '';
        $programa = Programa::where('id_programa', '=', $id_programa)->firstOrFail();
        $areas = Area::pluck('nombre', 'id_area');
        $usuarios = Usuario::pluck('nombre', 'id_usuario');

        $coordinadores = $this->queryFunctions->getUsuarioFiltradoRol('2');

        return view('programa.edit', compact('programa', 'areas', 'usuarios', 'coordinadores'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  Programa $programa
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id_programa)
    {
        request()->validate(Programa::$rules_edit);
        request()->usermod_at = Auth::user()->id_usuario;
        request()->updated_at = date('Y-m-d h:i:s');

        $datosForm = request()->except(['_token', '_method']);
        Programa::where('id_programa', '=', $id_programa)->update($datosForm);
        return redirect()->route('programas.index')->with('success', 'Programa actualizado correctamente');
    }

    /**
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    // public function destroy($id_programa)
    // {
    //     $programa = Programa::where('id_programa', $id_programa)->delete();
    //     return redirect()->route('programas.index')->with('success', 'Programa deleted successfully');
    // }

    public function updateStatus()
    {
        $id = isset($_POST['id']) ? $_POST['id'] : '';
        if (!empty($id)) {
            Programa::where('id_programa', '=', $id)->update(array('status_at' => 'B'));
        }
        return redirect()->route('programas.index')->with('success', 'Programa inactivo correctamente');
    }
}
