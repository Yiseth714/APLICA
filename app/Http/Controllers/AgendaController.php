<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Models\RepositorySql as Sql;
use App\Helpers\QueryFunctions;
use App\Http\Repository\RepositorySql;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Comite;
use Carbon\Carbon;

/**
 * Class AgendaController
 * @package App\Http\Controllers
 */
class AgendaController extends Controller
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
        
        $acceso = $this->queryFunctions->getValidarAccesoModulo($id_rol->id_rol, '3000');
        if ($acceso === 0) return redirect()->route('home')->with('info', 'ACCESO DENEGADO: Su perfil no tiene permisos de accceso para este módulo.');
        
        else{
            $acceso = $this->queryFunctions->getValidarAccesoFormulario($id_rol->id_rol, '3200');
            if ($acceso === 0) return redirect()->route('home')->with('info', 'ACCESO DENEGADO: Su perfil no tiene acceso para este recurso.');
        }
        /*********************************************************************************/
        
        $class = Agenda::class;
        $table = 'agendas';
        $agendasList            = $this->queryFunctions->getAgendas();
        $comitesList            = $this->queryFunctions->getComitesAgendas($class, $table);
        $fechasList             = $this->queryFunctions->getFechasAgendas($class, $table);
        $horasList              = $this->queryFunctions->getHorasAgendas($class, $table);
        $userModAtList          = $this->queryFunctions->getUsermodAt($class, $table);

        $usermod_at             = isset($_GET['usermod_at']) ? $_GET['usermod_at'] : '';
        $status_at              = isset($_GET['status_at']) ? $_GET['status_at'] : 'A';
        $agenda                 = isset($_GET['id_agenda']) ? $_GET['id_agenda'] : '';
        $comite                 = isset($_GET['id_comite']) ? $_GET['id_comite'] : '';
        $fecha_agenda           = isset($_GET['fecha']) ? $_GET['fecha'] : '';
        $hora_agenda            = isset($_GET['hora']) ? $_GET['hora'] : '';

        $agendas = $class::when($usermod_at, function ($query) use ($usermod_at) {
            return $query->orWhere('usermod_at', $usermod_at);
        })
            ->when($status_at, function ($query) use ($status_at) {
                return $query->orWhere('status_at', $status_at);
            })
            ->when($comite, function ($query) use ($comite) {
                return $query->orWhere('id_comite', $comite);
            })
            ->when($agenda, function ($query) use ($agenda) {
                return $query->orWhere('id_agenda', $agenda);
            })
            ->when($fecha_agenda, function ($query) use ($fecha_agenda) {
                return $query->orWhere('fecha', $fecha_agenda);
            })
            ->when($hora_agenda, function ($query) use ($hora_agenda) {
                return $query->orWhere('hora', $hora_agenda);
            })

            ->where('status_at', 'A')
            ->paginate();

        return view('agenda.index', compact('agendas', 'agendasList', 'comitesList', 'fechasList', 'horasList', 'userModAtList'))
            ->with('i', (request()->input('page', 1) - 1) * $agendas->perPage());
    }

    public function returnDataCaledar()
    {
        $date = date("Y-m-d H:i:s");
        $date2 = date('Y-m-d H:i:s', strtotime($date . ' +1 day'));
        $datos_calendar = Sql::getDataCalendarModel();
        $data_res['result'] = $datos_calendar;
        echo json_encode($data_res);
    }

    public function calendar()
    {
        $titulo = '';
        return view('agenda.calendar');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $titulo = '';
        $date_su = $request->route('date');
        $agenda = new Agenda();
        $agenda->id_agenda = Sql::getMaxId('agendas', 'id_agenda');
        $agenda->usermod_at = Auth::user()->id_usuario;
        $agenda->status_at = 'A';
        $agenda->updated_at = date('Y-m-d h:i:s');
        // $agenda->fecha = $date_su;
        $comites = Comite::pluck('id_comite', 'id_comite');
        $comitesConAgendas = Agenda::distinct()->pluck('id_comite');
        // Obtén los id_comite disponibles (los que no tienen agendas asociadas)
        $comitesDisponibles = Comite::whereNotIn('id_comite', $comitesConAgendas)->pluck('id_comite', 'id_comite');

        $idComite = $request->input('id_comite');
        // Crea el comité
        $comite = Comite::find($idComite);
        // Asigna el id_comite al modelo de agenda
        $agenda->id_comite = $comite->id_comite;
        // Asigna la fecha del comité al modelo de agenda
        $agenda->fecha = $comite->data_su;
        $agenda->hora = $comite->hora;

        return view('agenda.create', compact('agenda', 'comites', 'date_su', 'comitesConAgendas', 'comitesDisponibles'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // dd($request);
        request()->validate(Agenda::$rules);
        request()->id_agenda = Sql::getMaxId('agendas', 'id_agenda');
        $agenda = Agenda::create($request->all());

        return redirect()->route('agendas.index')
            ->with('success', 'Agenda creada correctamente.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id_agenda)
    {
        $agenda = Agenda::where('id_agenda', '=', $id_agenda)->firstOrFail();
        $usuario = $agenda->comite->motivoCitacion->usuarios;
        $id_usuario = $usuario->id_usuario;

        return view('agenda.show', compact('agenda', 'id_usuario', 'usuario'));
    }


    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id_agenda)
    {
        $titulo = '';
        $agenda = Agenda::where('id_agenda', '=', $id_agenda)->firstOrFail();
        $comites = Comite::pluck('id_comite', 'id_comite');
        $comitesConAgendas = Agenda::distinct()->pluck('id_comite');
        $comitesDisponibles = Comite::pluck('id_comite', 'id_comite');
        $usuario = $agenda->comite->motivoCitacion->usuarios;
        $id_usuario = $usuario->id_usuario;
        // dd($comitesConAgendas);
        return view('agenda.edit', compact('usuario', 'id_usuario', 'agenda', 'comites', 'comitesConAgendas', 'comitesDisponibles'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  Agenda $agenda
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id_agenda)
    {
        request()->validate(Agenda::$rules);
        request()->usermod_at = Auth::user()->id_usuario;
        request()->updated_at = date('Y-m-d h:i:s');

        $datosForm = request()->except(['_token', '_method']);
        Agenda::where('id_agenda', '=', $id_agenda)->update($datosForm);
        Comite::where('id_comite', $id_agenda)->update([
            'finicio' => $request->fecha, 'hora' => $request->hora
        ]);

        return redirect()->route('agendas.index')
            ->with('success', 'Agenda actualizada correctamente');
    }


    /**
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    public function destroy($id_agenda)
    {
        Agenda::where('id_agenda', '=', $id_agenda)->update(array('status_at' => 'B'));
        return redirect()->route('agendas.index')->with('success', 'Area deleted successfully');
    }

    public function updateStatus()
    {
        $id = isset($_POST['id']) ? $_POST['id'] : '';
        if (!empty($id)) {
            Agenda::where('id_agenda', '=', $id)->update(array('status_at' => 'B'));
        }
        return redirect()->route('agendas.index')->with('success', 'Agenda inactiva correctamente');
    }
}
