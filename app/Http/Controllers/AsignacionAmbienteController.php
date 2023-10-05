<?php

namespace App\Http\Controllers;

use Illuminate\Support\Collection;
use App\Models\AsignacionAmbiente;
use App\Models\RepositorySql as Sql;
use App\Helpers\QueryFunctions;
use App\Http\Repository\RepositorySql;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Debug_Structure as st;
use App\Models\Ambiente;
use App\Models\Fichaacademica;
use App\Models\Usuario;
use App\Models\Inventario;

/**
 * Class AsignacionAmbienteController
 * @package App\Http\Controllers
 */
class AsignacionAmbienteController extends Controller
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
        $class = AsignacionAmbiente::class;
        $table = 'asignacion_ambientes';
        $userModAtList        = $this->queryFunctions->getUsermodAt($class, $table);
        $asignacion_ambientesList        = $this->queryFunctions->getAsignacionAmbientes();
        $usermod_at           = isset($_GET['usermod_at']) ? $_GET['usermod_at'] : '';
        $status_at            = isset($_GET['status_at']) ? $_GET['status_at'] : 'A';
        $id_asignacion_ambiente  = isset($_GET['id_asignacion_ambiente']) ? $_GET['id_asignacion_ambiente'] : '';
        $fecha               = isset($_GET['fecha']) ? $_GET['fecha'] : '';
        $horaI          = isset($_GET['horaI']) ? $_GET['horaI'] : '';
        $horaS          = isset($_GET['horaS']) ? $_GET['horaS'] : '';
        $solicitante         = isset($_GET['solicitante']) ? $_GET['solicitante'] : '';
        $id_ambiente     = isset($_GET['id_ambiente']) ? $_GET['id_ambiente'] : '';
        

        $asignacion_ambientes = $class::when($usermod_at, function ($query) use ($usermod_at) {
            return $query->orWhere('usermod_at', $usermod_at);
        })
            ->when($status_at, function ($query) use ($status_at) {
                return $query->orWhere('status_at', $status_at);
            })
            ->when($id_asignacion_ambiente, function ($query) use ($id_asignacion_ambiente) {
                return $query->orWhere('id_asignacion_ambiente', $id_asignacion_ambiente);
            })
            ->when($fecha, function ($query) use ($fecha) {
                return $query->orWhere('fecha', $fecha);
            })
            ->when($horaI, function ($query) use ($horaI) {
                return $query->orWhere('horaI', $horaI);
            })
            ->when($horaS, function ($query) use ($horaS) {
                return $query->orWhere('horaS', $horaS);
            })
            ->when($solicitante, function ($query) use ($solicitante) {
                return $query->orWhere('solicitante', $solicitante);
            })
            ->when($id_ambiente, function ($query) use ($id_ambiente) {
                return $query->orWhere('id_ambiente', $id_ambiente);
            })

            ->where('status_at', 'A')
            ->paginate();


        return view('asignacion-ambiente.index', compact('asignacion_ambientes', 'userModAtList', 'asignacion_ambientesList'))->with('i', (request()->input('page', 1) - 1) * $asignacion_ambientes->perPage());
    }

     /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $titulo = '';
        $asignacion_ambientes = new AsignacionAmbiente();
        $asignacion_ambientes->id_asignacion_ambiente = Sql::getMaxId('asignacion_ambientes', 'id_asignacion_ambiente'); 
        $asignacion_ambientes->usermod_at = Auth::user()->id_usuario;
        $asignacion_ambientes->updated_at = date('Y-m-d h:i:s');
        $asignacion_ambientes->status_at = 'A';
        $usuarios = Usuario::where('id_rol', 3) // ID del rol de instructor
        ->selectRaw("CONCAT(id_usuario, ' - ', ' ', nombre, ' ', apellido) AS nombre_completo, id_usuario")
        ->pluck('nombre_completo', 'id_usuario');
        $ambientes = Ambiente::pluck('nombre', 'id_ambiente');
        // Consulta el inventario donde el ID del ambiente sea igual al ID de ambiente en la asignación
        $inventarios = Inventario::where('id_ambiente', $asignacion_ambientes->id_ambiente)->get();
        $inventariosCant = Inventario::where('id_ambiente', $asignacion_ambientes->id_ambiente)
        ->selectRaw("nombre, COUNT(*) as cantidad")
        ->groupBy('nombre')
        ->orderBy('nombre')
        ->get();
        return view('asignacion-ambiente.create', compact('asignacion_ambientes', 'usuarios', 'ambientes','inventarios','inventariosCant'));
    }
    
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        request()->validate(AsignacionAmbiente::$rules);
        $asignacion_ambiente = AsignacionAmbiente::create($request->all());
        return redirect()->route('asignacion_ambientes.index')->with('success', 'Asignacion de Ambiente creado correctamente.');
    }

    /**
     
     *
     * @param  int $id_asignacion_ambiente
     * @return \Illuminate\Http\Response
     */
    public function show($id_asignacion_ambiente)
    {
        // st::rlog($id_asignacion_ambiente);
        $asignacion_ambiente = AsignacionAmbiente::where('id_asignacion_ambiente', '=', $id_asignacion_ambiente)->firstOrFail();
    
        $usuarios = Usuario::where('id_rol', 3) // ID del rol de instructor
        ->selectRaw("CONCAT(id_usuario, ' - ', ' ', nombre, ' ', apellido) AS nombre_completo, id_usuario")
        ->pluck('nombre_completo', 'id_usuario'); 

        $ambientes = Ambiente::pluck('nombre', 'id_ambiente');    
        // Consulta el inventario donde el ID del ambiente sea igual al ID de ambiente en la asignación
        $inventarios = Inventario::where('id_ambiente', $asignacion_ambiente->id_ambiente)->get();
        return view('asignacion-ambiente.show', compact('asignacion_ambiente', 'usuarios', 'ambientes', 'inventarios'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id_asignacion_ambiente
     * @return \Illuminate\Http\Response
     */
    public function edit($id_asignacion_ambiente)
    {
        $titulo = '';
        $asignacion_ambientes = AsignacionAmbiente::where('id_asignacion_ambiente', '=', $id_asignacion_ambiente)->firstOrFail();
        $usuarios = Usuario::where('id_rol', 3) // ID del rol de instructor
        ->selectRaw("CONCAT(id_usuario, ' - ', ' ', nombre, ' ', apellido) AS nombre_completo, id_usuario")
        ->pluck('nombre_completo', 'id_usuario');
        $ambientes = Ambiente::pluck('nombre', 'id_ambiente');
        $inventarios = Inventario::where('id_ambiente', $asignacion_ambientes->id_ambiente)->get();
        $inventariosCant = Inventario::where('id_ambiente', $asignacion_ambientes->id_ambiente)
        ->selectRaw("nombre, COUNT(*) as cantidad")
        ->groupBy('nombre')
        ->orderBy('nombre')
        ->get();
        
        return view('asignacion-ambiente.edit', compact('asignacion_ambientes', 'usuarios','ambientes','inventarios','inventariosCant'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  AsignacionAmbiente $asignacion_ambiente
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id_asignacion_ambiente)
    {
        request()->validate(AsignacionAmbiente::$rules);
        request()->usermod_at = Auth::user()->id_usuario;
        request()->updated_at = date('Y-m-d h:i:s');

        $datosForm = request()->except(['_token','_method']);
        AsignacionAmbiente::where('id_asignacion_ambiente', '=', $id_asignacion_ambiente)->update($datosForm);
        return redirect()->route('asignacion_ambientes.index')->with('success', 'Asignacion de Ambiente actualizada correctamente');
    }

    /**
     * @param int $id_asignacion_ambiente
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    public function destroy($id_asignacion_ambiente)
    {
        //$asignacion_ambiente = AsignacionAmbiente::where('id_asignacion_ambiente', $id_asignacion_ambiente)->delete();
        AsignacionAmbiente::where('id_asignacion_ambiente', '=', $id_asignacion_ambiente)->update(array('status_at' => 'B'));
        return redirect()->route('asignacion_ambientes.index')->with('success', 'Asignacion de Ambiente deleted successfully');
    }

    public function updateStatus(){
        $id = isset($_POST['id']) ? $_POST['id'] : '';
        if (!empty($id)) {
            AsignacionAmbiente::where('id_asignacion_ambiente', '=', $id)->update(array('status_at' => 'B'));
        }
        return redirect()->route('asignacion_ambientes.index')->with('success', 'Asignacion de Ambiente inactiva correctamente');

    }

}
