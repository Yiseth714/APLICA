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
use App\Models\Parte;
use App\Models\Tipodecisione;
use App\Models\Usuario;
use Illuminate\Support\Facades\Validator;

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
        $comitesList            = $this->queryFunctions->getComites();
        $finicioList            = $this->queryFunctions->getFechaInicioComites($class, $table);
        $horasList              = $this->queryFunctions->getHorasComites($class, $table);
        $descargosList          = $this->queryFunctions->getDescargosComites($class, $table);
        $idTipoDecisionesList   = $this->queryFunctions->getIdTipoDecisionComites($class, $table);
        $decisionList           = $this->queryFunctions->getDecisionComites($class, $table);
        $apelacionList          = $this->queryFunctions->getApelacionComites($class, $table);
        $idEstadoList           = $this->queryFunctions->getIdEstadoComites($class, $table);
        $idMotivoCitacionList   = $this->queryFunctions->getIdMotivoCitacionComites($class, $table);
        $userModAtList          = $this->queryFunctions->getUsermodAt($class, $table);

        $usermod_at             = isset($_GET['usermod_at']) ? $_GET['usermod_at'] : '';
        $status_at              = isset($_GET['status_at']) ? $_GET['status_at'] : 'A';
        $comite                 = isset($_GET['id_comite']) ? Comite::where('id_comite', $_GET['id_comite'])
            ->where('status_at', 'A')
            ->pluck('id_comite')
            ->first() : '';
        $finicio                = isset($_GET['finicio']) ? $_GET['finicio'] : '';
        $hora                   = isset($_GET['hora']) ? $_GET['hora'] : '';
        $descargos              = isset($_GET['descargos']) ? $_GET['descargos'] : '';
        $id_tipo_decision       = isset($_GET['id_tipo_decision']) ? $_GET['id_tipo_decision'] : '';
        $decision               = isset($_GET['decision']) ? $_GET['decision'] : '';
        $apelacion              = isset($_GET['apelacion']) ? $_GET['apelacion'] : '';
        $id_estado_comite       = isset($_GET['id_estado_comite']) ? $_GET['id_estado_comite'] : '';
        $id_motivo_citacion     = isset($_GET['id_motivo_citacion']) ? $_GET['id_motivo_citacion'] : '';

        $motivocitaciones = Motivocitacione::selectRaw("CONCAT(id_motivo_citacion, ' - ', ' ', solicitante, ' - ', usuarios.nombre, ' ', usuarios.apellido) AS solicitante_nombre, id_motivo_citacion")
            ->join('usuarios', 'motivocitaciones.solicitante', '=', 'usuarios.id_usuario')
            ->where('motivocitaciones.status_at', 'B')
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
            ->when($hora, function ($query) use ($hora) {
                return $query->orWhere('hora', $hora);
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

        return view('comite.index', compact('motivocitaciones', 'comites', 'finicioList', 'comitesList', 'descargosList', 'userModAtList', 'idTipoDecisionesList', 'decisionList', 'apelacionList', 'idEstadoList', 'idMotivoCitacionList', 'horasList'))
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
        $partes = [];
        $estado = 0;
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

        return view('comite.create', compact('partes', 'usuarios', 'comite', 'decisiones', 'tipodecisiones', 'motivocitaciones', 'estadocomites', 'isCreating'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $rules = Comite::$rules;

        // Agregar regla de validación personalizada para 'horaI'
        // $rules['horaI'] = 'regex:/^[0-2]{1}[0-9]{1}:[0-5]{1}[0-9]{1}$/';
        // $rules['horaS'] = 'nullable|regex:/^[0-2]{1}[0-9]{1}:[0-5]{1}[0-9]{1}$/';
        //CON ESTE FORMATO PERMITE INGRESAR LA HORA CON 0 AL COMIENZO

        $rules['hora'] = ['required', 'regex:/^(0?[1-9]|1[0-9]|2[0-3]):[0-5][0-9]$/'];

        // Validar el formulario
        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            // Redirigir de vuelta al formulario con errores
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Valida los datos del comité
        request()->validate(Comite::$rules);
        // Crea el comité
        $comite = Comite::create($request->all());

        // Actualiza el estado de la motivación citada
        $idMotivoCitacion = $request->input('id_motivo_citacion');
        Motivocitacione::where('id_motivo_citacion', $idMotivoCitacion)->update(['status_at' => 'B']);

        // Crea una nueva agenda
        $agenda = new Agenda();
        $agenda->id_agenda = Sql::getMaxId('agendas', 'id_agenda');
        $agenda->usermod_at = Auth::user()->id_usuario;
        $agenda->status_at = 'A';
        $agenda->id_comite = $comite->id_comite;
        $agenda->fecha = $comite->finicio;
        $agenda->hora = $comite->hora;
        $agenda->save();

        $estado = 0;

        Parte::where('id_motivo_citacion', $comite->id_motivo_citacion)->update([
            'id_comite' => $request->id_comite
        ]);

        $id_usuarios = $request->input('id_usuario');

        if ($id_usuarios !== null) {

            foreach ($id_usuarios as $id_usuario) {
                $parte = new Parte();
                $parte->id_parte = Sql::getMaxId('partes', 'id_parte');
                $parte->usermod_at = Auth::user()->id_usuario;
                $parte->status_at = 'A';
                $parte->id_comite = $comite->id_comite;
                $parte->id_motivo_citacion = $comite->id_motivo_citacion;
                $parte->id_usuario = $id_usuario;
                $parte->save();
            }
            $estado = '2';
        }


        if ($request->decision != null) {
            $estado = '3';
        }

        if ($estado > 0) {
            Comite::where('id_comite', $request->id_comite)->update([
                'id_estado_comite' => $estado
            ]);
        }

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
        $partes = [];
        $comite = Comite::where('id_comite', '=', $id_comite)->firstOrFail();
        $tipodecisiones = Tipodecisione::pluck('nombre', 'id_tipo_decision');
        $estadocomites = Estadocomite::pluck('nombre', 'id_estado_comite');
        $motivocitaciones = Motivocitacione::selectRaw("CONCAT(id_motivo_citacion, ' - ', ' ', solicitante, ' - ', usuarios.nombre, ' ', usuarios.apellido) AS solicitante_nombre, id_motivo_citacion")
            ->join('usuarios', 'motivocitaciones.solicitante', '=', 'usuarios.id_usuario')
            ->where('motivocitaciones.status_at', 'A')
            ->pluck('solicitante_nombre', 'id_motivo_citacion');

        $partes = Parte::where('partes.id_comite', $id_comite)
            ->where('partes.status_at', 'A')
            ->join('usuarios', 'partes.id_usuario', '=', 'usuarios.id_usuario')
            ->select('partes.id_usuario', 'usuarios.nombre', 'usuarios.apellido', 'partes.status_at')
            ->get();

        return view('comite.show', compact('partes', 'comite', 'tipodecisiones', 'estadocomites', 'motivocitaciones'));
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
        // $comite = Comite::where('id_comite', '=', $id_comite)->firstOrFail();
        $comite = Comite::where('id_comite', $id_comite)->with('motivocitacione.solicitanteUsuario')->firstOrFail();
        $tipodecisiones = Tipodecisione::pluck('nombre', 'id_tipo_decision');
        $estadocomites = Estadocomite::pluck('nombre', 'id_estado_comite');
        $motivocitaciones = Motivocitacione::pluck('solicitante', 'id_motivo_citacion');
        $isCreating = false;
        $partes = Parte::where('partes.id_comite', $id_comite)
            ->where('partes.status_at', 'A')
            ->join('usuarios', 'partes.id_usuario', '=', 'usuarios.id_usuario')
            ->select('partes.id_usuario', 'usuarios.nombre', 'usuarios.apellido', 'partes.status_at')
            ->get();

        return view('comite.edit', compact('partes', 'comite', 'tipodecisiones', 'estadocomites', 'motivocitaciones', 'isCreating'));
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

        $estado = 0;
        $datosForm = request()->except(['_token', '_method', 'id_usuario', 'status_at_usuarios']);
        Comite::where('id_comite', '=', $id_comite)->update($datosForm);
        Agenda::where('id_comite', $id_comite)->update([
            'fecha' => $request->finicio, 'hora' => $request->hora
        ]);

        $id_usuarios = $request->input('id_usuario');
        $status_ats = $request->input('status_at_usuarios');

        if ($id_usuarios !== null) {
            foreach ($id_usuarios as $index => $id_usuario) {
                // Obtener el valor de status_at correspondiente al usuario actual
                $status_at = $status_ats[$index];

                // Verifica si ya existe un registro con el mismo comite_id y user_id
                $existingParte = Parte::where('id_comite', $id_comite)
                    ->where('id_usuario', $id_usuario)
                    ->first();

                if (!$existingParte) {
                    // Si no existe, crea un nuevo registro
                    $parte = new Parte();
                    $parte->id_parte = Sql::getMaxId('partes', 'id_parte');
                    $parte->usermod_at = Auth::user()->id_usuario;
                    $parte->status_at = $status_at; // Asigna el valor de status_at correspondiente
                    $parte->id_comite = $id_comite;
                    $parte->id_usuario = $id_usuario;
                    $parte->save();
                } elseif ($existingParte->status_at === 'B') {
                    // Si el estado actual es "B", actualiza el estado del registro existente a "A"
                    $existingParte->status_at = 'A'; // Cambiar a "A" en lugar de "$status_at"
                    $existingParte->save();
                } else {
                    $existingParte->status_at = $status_at; // Cambiar a "A" en lugar de "$status_at"
                    $existingParte->save();
                }
                $estado = '2';
            }
        }

        if ($request->decision != null) {
            $estado = '3';
        }

        if ($estado > 0) {
            Comite::where('id_comite', $request->id_comite)->update([
                'id_estado_comite' => $estado
            ]);
        }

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

    public function obtenerUsuarioPorMotivo($id_motivo_citacion)
    {
        // Realiza la consulta para obtener el id_usuario correspondiente
        $id_usuario = Motivocitacione::where('id_motivo_citacion', $id_motivo_citacion)->value('id_usuario');

        // Devuelve el id_usuario como respuesta JSON
        return response()->json(['id_usuario' => $id_usuario]);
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
            $results[] = [
                'text' => '( ' . $item->id_usuario . ' ) - ' . $item->nombre . ' ' . $item->apellido,
                'id' => $item->id_usuario,
                'data' => [
                    'id' => $item->id_usuario,
                    'text' => $item->nombre . ' ' . $item->apellido,
                ],
            ];
        }

        return response()->json($results);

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
}
