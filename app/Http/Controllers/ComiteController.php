<?php

namespace App\Http\Controllers;

use App\Models\Comite;
use App\Models\RepositorySql as Sql;
use App\Helpers\QueryFunctions;
use App\Http\Repository\RepositorySql;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Debug_Structure as st;
use App\Models\Agenda;
use App\Models\Estadocomite;
use App\Models\Motivocitacione;
use App\Models\Tipodecisione;

/**
 * Class ComiteController
 * @package App\Http\Controllers
 */
class ComiteController extends Controller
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
        $class = Comite::class;
        $table = 'comites';
        $comitesList            = $this->queryFunctions->getAgendas();
        $finicioList            = $this->queryFunctions->getFechaInicioComites($class, $table);
        $ffinList               = $this->queryFunctions->getFechaFinComites($class, $table);
        $descargosList          = $this->queryFunctions->getDescargosComites($class, $table);
        $idTipoDecisionesList   = $this->queryFunctions->getIdTipoDecisionComites($class, $table);
        $decisionList           = $this->queryFunctions->getDecisionComites($class, $table);
        $apelacionList          = $this->queryFunctions->getApelacionComites($class, $table);
        $idEstadoList           = $this->queryFunctions->getIdEstadoComites($class, $table);
        $idMotivoCitacionList   = $this->queryFunctions->getIdMotivoCitacionComites($class, $table);
        $userModAtList          = $this->queryFunctions->getUsermodAt($class, $table);

        $usermod_at             = isset($_GET['usermod_at']) ? $_GET['usermod_at'] : '';
        $status_at              = isset($_GET['status_at']) ? $_GET['status_at'] : 'A';
        $comite                 = isset($_GET['id_comite']) ? $_GET['id_comite'] : '';
        $finicio                = isset($_GET['finicio']) ? $_GET['finicio'] : '';
        $ffin                   = isset($_GET['ffin']) ? $_GET['ffin'] : '';
        $descargos              = isset($_GET['descargos']) ? $_GET['descargos'] : '';
        $id_tipo_decision       = isset($_GET['id_tipo_decision']) ? $_GET['id_tipo_decision'] : '';
        $decision               = isset($_GET['decision']) ? $_GET['decision'] : '';
        $apelacion              = isset($_GET['apelacion']) ? $_GET['apelacion'] : '';
        $id_estado_comite       = isset($_GET['id_estado_comite']) ? $_GET['id_estado_comite'] : '';
        $id_motivo_citacion     = isset($_GET['id_motivo_citacion']) ? $_GET['id_motivo_citacion'] : '';

        $motivocitaciones = Motivocitacione::selectRaw("CONCAT(id_motivo_citacion, ' - ', ' ', solicitante, ' - ', usuarios.nombre, ' ', usuarios.apellido) AS solicitante_nombre, id_motivo_citacion")
            ->join('usuarios', 'motivocitaciones.solicitante', '=', 'usuarios.id_usuario')
            ->where('motivocitaciones.status_at', 'A')
            ->pluck('solicitante_nombre', 'id_motivo_citacion');

        $comites = $class::when($usermod_at, function ($query) use ($usermod_at) {
            return $query->orWhere('usermod_at', $usermod_at);
        })
            ->when($status_at, function ($query) use ($status_at) {
                return $query->orWhere('comites.status_at', $status_at);
            })
            ->when($comite, function ($query) use ($comite) {
                return $query->orWhere('id_comite', $comite);
            })
            ->when($finicio, function ($query) use ($finicio) {
                return $query->orWhere('finicio', $finicio);
            })
            ->when($ffin, function ($query) use ($ffin) {
                return $query->orWhere('ffin', $ffin);
            })
            ->when($descargos, function ($query) use ($descargos) {
                return $query->orWhere('descargos', $descargos);
            })
            ->when($id_tipo_decision, function ($query) use ($id_tipo_decision) {
                return $query->orWhere('comites.id_tipo_decision', $id_tipo_decision);
            })
            ->when($decision, function ($query) use ($decision) {
                return $query->orWhere('decision', $decision);
            })
            ->when($apelacion, function ($query) use ($apelacion) {
                return $query->orWhere('apelacion', $apelacion);
            })
            ->when($id_estado_comite, function ($query) use ($id_estado_comite) {
                return $query->orWhere('comites.id_estado_comite', $id_estado_comite);
            })
            ->when($id_motivo_citacion, function ($query) use ($id_motivo_citacion) {
                return $query->orWhere('id_motivo_citacion', $id_motivo_citacion);
            })

            ->where('comites.status_at', 'A')

            ->join('estadocomites', 'comites.id_estado_comite', '=', 'estadocomites.id_estado_comite')
            ->join('tipodecisiones', 'comites.id_tipo_decision', '=', 'tipodecisiones.id_tipo_decision')

            ->select('comites.*', 'estadocomites.nombre as nombre_estado', 'tipodecisiones.nombre as nombre_tipo_decision')

            ->paginate();

        return view('comite.index', compact('motivocitaciones', 'comites', 'finicioList', 'comitesList', 'ffinList', 'descargosList', 'userModAtList', 'idTipoDecisionesList', 'decisionList', 'apelacionList', 'idEstadoList', 'idMotivoCitacionList'))
            ->with('i', (request()->input('page', 1) - 1) * $comites->perPage());
    }

    public function returnDataCaledar()
    {
        $date = date("Y-m-d H:i:s");
        $date2 = date('Y-m-d H:i:s', strtotime($date . ' +1 day'));
        $datos_calendar = Sql::getDataCalendarModel();
        $data_res['result'] = $datos_calendar;
        echo json_encode($data_res);
    }
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        // dd($request);
        $titulo = '';
        $comite = new Comite();
        // dd($comite);
        $comite->id_comite = Sql::getMaxId('comites', 'id_comite');
        $comite->usermod_at = Auth::user()->id_usuario;
        $comite->updated_at = date('Y-m-d h:i:s');
        $comite->status_at = 'A';
        $comite->id_estado_comite = 1;
        $comite->id_tipo_decision = 1;
        $comite->finicio = $date_su = $request->route('date');
        $tipodecisiones = Tipodecisione::pluck('nombre', 'id_tipo_decision');
        $decisiones = Tipodecisione::pluck('nombre', 'id_tipo_decision');
        $estadocomites = Estadocomite::pluck('nombre', 'id_estado_comite');
        $usuarios = Sql::getUserSolicitud($comite->id_motivo_citacion);
        // $motivocitaciones = Motivocitacione::selectRaw("CONCAT(id_motivo_citacion, ' - ', ' ', solicitante) AS solicitante, id_motivo_citacion")
        // ->pluck('solicitante', 'id_motivo_citacion');
        $motivocitaciones = Motivocitacione::selectRaw("CONCAT(id_motivo_citacion, ' - ', ' ', solicitante, ' - ', usuarios.nombre, ' ', usuarios.apellido) AS solicitante_nombre, id_motivo_citacion")
            ->join('usuarios', 'motivocitaciones.solicitante', '=', 'usuarios.id_usuario')
            ->where('motivocitaciones.status_at', 'A')
            ->pluck('solicitante_nombre', 'id_motivo_citacion');
        $isCreating = true;

        return view('comite.create', compact('usuarios', 'comite', 'decisiones', 'tipodecisiones', 'motivocitaciones', 'estadocomites', 'isCreating'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        request()->validate(Comite::$rules);

        // dd($request->all());
        $comite = Comite::create($request->all());
        $idMotivoCitacion = $request->input('id_motivo_citacion');
        Motivocitacione::where('id_motivo_citacion', $idMotivoCitacion)->update(['status_at' => 'B']);
        $agenda = new Agenda();
        $agenda->id_agenda = Sql::getMaxId('agendas', 'id_agenda');
        $agenda->usermod_at = Auth::user()->id_usuario;
        $agenda->status_at = 'A';
        $agenda->id_comite = $comite->id_comite;
        $agenda->fecha = $comite->finicio;
        $agenda->hora = $comite->hora;
        $agenda->save();

        return redirect()->route('comites.index')
            ->with('success', 'Comite creado correctamente.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id_comite)
    {
        $comite = Comite::where('id_comite', '=', $id_comite)->firstOrFail();
        $tipodecisiones = Tipodecisione::pluck('nombre', 'id_tipo_decision');
        $estadocomites = Estadocomite::pluck('nombre', 'id_estado_comite');
        $motivocitaciones = Motivocitacione::selectRaw("CONCAT(id_motivo_citacion, ' - ', ' ', solicitante, ' - ', usuarios.nombre, ' ', usuarios.apellido) AS solicitante_nombre, id_motivo_citacion")
            ->join('usuarios', 'motivocitaciones.solicitante', '=', 'usuarios.id_usuario')
            ->where('motivocitaciones.status_at', 'A')
            ->pluck('solicitante_nombre', 'id_motivo_citacion');

        return view('comite.show', compact('comite', 'tipodecisiones', 'estadocomites', 'motivocitaciones'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id_comite)
    {
        $titulo = '';
        $comite = Comite::where('id_comite', '=', $id_comite)->firstOrFail();
        $tipodecisiones = Tipodecisione::pluck('nombre', 'id_tipo_decision');
        $estadocomites = Estadocomite::pluck('nombre', 'id_estado_comite');
        $motivocitaciones = Motivocitacione::pluck('solicitante', 'id_motivo_citacion');
        $isCreating = false;

        return view('comite.edit', compact('comite', 'tipodecisiones', 'estadocomites', 'motivocitaciones', 'isCreating'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  Comite $comite
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id_comite)
    {
        request()->validate(Comite::$rules);
        request()->usermod_at = Auth::user()->id_usuario;
        request()->updated_at = date('Y-m-d h:i:s');
        // $comite->update($request->all());
        $datosForm = request()->except(['_token', '_method']);
        Comite::where('id_comite', '=', $id_comite)->update($datosForm);
        return redirect()->route('comites.index')
            ->with('success', 'Comite actualizado correctamente');
    }

    /**
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    public function destroy($id_comite)
    {
        $comite = Comite::where('id_comite', $id_comite)->delete();

        return redirect()->route('comites.index')
            ->with('success', 'Comite deleted successfully');
    }

    public function updateStatus()
    {
        $id = isset($_POST['id']) ? $_POST['id'] : '';
        if (!empty($id)) {
            Comite::where('id_comite', '=', $id)->update(array('status_at' => 'B'));
        }
        return redirect()->route('comites.index')->with('success', 'Comité inactivo correctamente');
    }

    // public function obtenerUsuarioPorMotivo($id)
    // {
    //     $motivoCitacion = Motivocitacione::find($id);

    //     if ($motivoCitacion) {
    //         return response()->json(['id_usuario' => $motivoCitacion->id_usuario]);
    //     } else {
    //         return response()->json(['id_usuario' => null]);
    //     }
    // }
}
