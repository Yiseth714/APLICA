<?php

namespace App\Http\Controllers;

use App\Models\DetalleAsignacione;
use App\Models\RepositorySql as Sql;
use App\Helpers\QueryFunctions;
use App\Http\Repository\RepositorySql;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Debug_Structure as st;
use App\Models\Ambiente;
use App\Models\Usuario;
use App\Models\Inventario;
use App\Models\AsignacionAmbiente;
use App\Models\TipoNovAmbiente;

/**
 * Class DetalleAsignacioneController
 * @package App\Http\Controllers
 */
class DetalleAsignacioneController extends Controller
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
        
        $acceso = $this->queryFunctions->getValidarAccesoModulo($id_rol->id_rol, '6000');
        if ($acceso === 0) return redirect()->route('home')->with('info', 'ACCESO DENEGADO: Su perfil no tiene permisos de accceso para este módulo.');
        
        else{
            $acceso = $this->queryFunctions->getValidarAccesoFormulario($id_rol->id_rol, '6500');
            if ($acceso === 0) return redirect()->route('home')->with('info', 'ACCESO DENEGADO: Su perfil no tiene acceso para este recurso.');
        }
        /*********************************************************************************/
        
        $class = DetalleAsignacione::class;
        $table = 'detalle_asignaciones';
        $userModAtList               = $this->queryFunctions->getUsermodAt($class, $table);
        $detalle_asignacioneList     = $this->queryFunctions->getDetalleAsignacion();
        $usermod_at                  = isset($_GET['usermod_at']) ? $_GET['usermod_at'] : '';
        $status_at                   = isset($_GET['status_at']) ? $_GET['status_at'] : 'A';
        $id_detalle_asignacion       = isset($_GET['id_detalle_asignacion']) ? $_GET['id_detalle_asignacion'] : '';
        $id_asignacion_ambiente      = isset($_GET['id_asignacion_ambiente']) ? $_GET['id_asignacion_ambiente'] : '';
        $id_numero_placa             = isset($_GET['id_numero_placa']) ? $_GET['id_numero_placa'] : '';
        $verificacion                = isset($_GET['verificacion']) ? $_GET['verificacion'] : '';
        $id_tipo_novedad             = isset($_GET['id_tipo_novedad']) ? $_GET['id_tipo_novedad'] : '';
        $novedad                     = isset($_GET['novedad']) ? $_GET['novedad'] : '';
        $solucion                    = isset($_GET['solucion']) ? $_GET['solucion'] : '';
        $tipo_nov_ambientes = TipoNovAmbiente::select('nombre')
            ->when($id_tipo_novedad, function ($query) use ($id_tipo_novedad) {
                return $query->where('id_tipo_novedad', $id_tipo_novedad);
            })
            ->get();

        $detalle_asignaciones = $class::when($usermod_at, function ($query) use ($usermod_at) {
            return $query->orWhere('usermod_at', $usermod_at);
        })
            ->when($status_at, function ($query) use ($status_at) {
                return $query->orWhere('status_at', $status_at);
            })
            ->when($id_detalle_asignacion, function ($query) use ($id_detalle_asignacion) {
                return $query->orWhere('id_detalle_asignacion', $id_detalle_asignacion);
            })
            ->when($id_asignacion_ambiente, function ($query) use ($id_asignacion_ambiente) {
                return $query->orWhere('id_asignacion_ambiente', $id_asignacion_ambiente);
            })
            ->when($id_numero_placa, function ($query) use ($id_numero_placa) {
                return $query->orWhere('id_asignacion_ambiente', $id_numero_placa);
            })
            ->when($verificacion, function ($query) use ($verificacion) {
                return $query->orWhere('verificacion', $verificacion);
            })
            ->when($id_tipo_novedad, function ($query) use ($id_tipo_novedad) {
                return $query->orWhere('id_tipo_novedad', $id_tipo_novedad);
            })
            ->when($novedad, function ($query) use ($novedad) {
                return $query->orWhere('novedad', 'LIKE', '%' . $novedad . '%');
            })

            ->when($solucion, function ($query) use ($solucion) {
                return $query->orWhere('solucion', 'LIKE', '%' . $solucion . '%');
            })

            ->where('status_at', 'A')
            ->paginate();


        return view('detalle-asignacione.index', compact('detalle_asignaciones', 'userModAtList', 'detalle_asignacioneList', 'tipo_nov_ambientes'))->with('i', (request()->input('page', 1) - 1) * $detalle_asignaciones->perPage());
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $titulo = '';
        $id_asignacion_ambiente = isset($request->id_asignacion_ambiente) ? $request->id_asignacion_ambiente : '';
        $id_numero_placa = isset($request->id_numero_placa) ? $request->id_numero_placa : '';

        $detalle_asignaciones = new DetalleAsignacione();
        $detalle_asignaciones->id_detalle_asignacion = Sql::getMaxId('detalle_asignaciones', 'id_detalle_asignacion');
        $detalle_asignaciones->usermod_at = Auth::user()->id_usuario;
        $detalle_asignaciones->updated_at = date('Y-m-d h:i:s');
        $detalle_asignaciones->status_at = 'A';

        $detalle_asignaciones->id_asignacion_ambiente = $id_asignacion_ambiente;
        $detalle_asignaciones->id_numero_placa = $id_numero_placa;

        $asignacion_ambientes = AsignacionAmbiente::selectRaw("CONCAT(id_asignacion_ambiente, ' - ', solicitante) AS id_usuario, id_asignacion_ambiente")
            ->pluck('id_usuario', 'id_asignacion_ambiente');
        $inventarios = Inventario::selectRaw("CONCAT(id_numero_placa, ' - ', nombre) AS elemento, id_numero_placa")
            ->pluck('elemento', 'id_numero_placa');
        $tipo_nov_ambientes = TipoNovAmbiente::pluck('nombre', 'id_tipo_novedad');

        return view('detalle-asignacione.create', compact('detalle_asignaciones', 'asignacion_ambientes', 'inventarios', 'tipo_nov_ambientes', 'id_asignacion_ambiente'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        request()->validate(DetalleAsignacione::$rules);
        request()->id_detalle_asignacion = Sql::getMaxId('detalle_asignaciones', 'id_detalle_asignacion');
        $detalle_asignaciones = DetalleAsignacione::create($request->all());
        return redirect()->route('detalle_asignacion_ambientes.index')->with('success', 'Novedad de ambiente creada correctamente.');
    }

    /**
     
     *
     * @param  int $id_detalle_asignacion
     * @return \Illuminate\Http\Response
     */
    public function show($id_detalle_asignacion)
    {
        $detalle_asignaciones = DetalleAsignacione::where('id_detalle_asignacion', '=', $id_detalle_asignacion)->firstOrFail();
        $asignacion_ambientes = AsignacionAmbiente::selectRaw("CONCAT(id_asignacion_ambiente, ' - ', solicitante) AS id_usuario, id_asignacion_ambiente")
            ->pluck('id_usuario', 'id_asignacion_ambiente');
        $inventarios = Inventario::selectRaw("CONCAT(id_numero_placa, ' - ', nombre) AS elemento, id_numero_placa")
            ->pluck('elemento', 'id_numero_placa');
        $tipo_nov_ambientes = TipoNovAmbiente::pluck('nombre', 'id_tipo_novedad');
        return view('detalle-asignacione.show', compact('detalle_asignaciones', 'asignacion_ambientes', 'inventarios', 'tipo_nov_ambientes'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id_detalle_asignacion
     * @return \Illuminate\Http\Response
     */
    public function edit($id_detalle_asignacion)
    {
        $titulo = '';
        $detalle_asignaciones = DetalleAsignacione::where('id_detalle_asignacion', '=', $id_detalle_asignacion)->firstOrFail();
        $asignacion_ambientes = AsignacionAmbiente::selectRaw("CONCAT(id_asignacion_ambiente, ' - ', solicitante) AS id_usuario, id_asignacion_ambiente")
            ->pluck('id_usuario', 'id_asignacion_ambiente');
        $inventarios = Inventario::selectRaw("CONCAT(id_numero_placa, ' - ', nombre) AS elemento, id_numero_placa")
            ->pluck('elemento', 'id_numero_placa');
        $tipo_nov_ambientes = TipoNovAmbiente::pluck('nombre', 'id_tipo_novedad');
        return view('detalle-asignacione.edit', compact('detalle_asignaciones', 'asignacion_ambientes', 'inventarios', 'tipo_nov_ambientes'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  DetalleAsignacione $asignacion_ambiente
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id_detalle_asignacion)
    {
        request()->validate(DetalleAsignacione::$rules);
        request()->usermod_at = Auth::user()->id_usuario;
        request()->updated_at = date('Y-m-d h:i:s');

        $datosForm = request()->except(['_token', '_method']);
        DetalleAsignacione::where('id_detalle_asignacion', '=', $id_detalle_asignacion)->update($datosForm);
        return redirect()->route('detalle_asignacion_ambientes.index')->with('success', 'Novedad de Ambiente actualizada correctamente');
    }

    /**
     * @param int $id_detalle_asignacion
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    public function destroy($id_detalle_asignacion)
    {
        //$asignacion_ambiente = DetalleAsignacione::where('id_detalle_asignacion', $id_detalle_asignacion)->delete();
        DetalleAsignacione::where('id_detalle_asignacion', '=', $id_detalle_asignacion)->update(array('status_at' => 'B'));
        return redirect()->route('detalle_asignacion_ambientes.index')->with('success', 'Novedad de Ambiente deleted successfully');
    }

    public function updateStatus()
    {
        $id = isset($_POST['id']) ? $_POST['id'] : '';
        if (!empty($id)) {
            DetalleAsignacione::where('id_detalle_asignacion', '=', $id)->update(array('status_at' => 'B'));
        }
        return redirect()->route('detalle_asignacion_ambientes.index')->with('success', 'Novedad de Ambiente inactiva correctamente');
    }
}
