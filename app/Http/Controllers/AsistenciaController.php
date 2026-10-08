<?php

namespace App\Http\Controllers;

use App\Models\Asistencia;
use App\Models\RepositorySql as Sql;
use App\Helpers\QueryFunctions;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Debug_Structure as st;
use App\Models\Fichaacademica;
use App\Models\Usuario;
use App\Models\Ambiente;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;


/**
 * Class AsistenciaController
 * @package App\Http\Controllers
 */
class AsistenciaController extends Controller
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
            $acceso = $this->queryFunctions->getValidarAccesoFormulario($id_rol->id_rol, '2500');
            if ($acceso === 0) return redirect()->route('home')->with('info', 'ACCESO DENEGADO: Su perfil no tiene acceso para este recurso.');
        }
        /*********************************************************************************/
        
        $class = Asistencia::class;
        $table = 'asistencias';
        $userModAtList          = $this->queryFunctions->getUsermodAt($class, $table);
        $fichasAcademicasList   = $this->queryFunctions->getFichasAsistencias($class, $table);
        $instructoresList       = $this->queryFunctions->getInstructorAsistencias($class, $table);
        $ambienteList           = $this->queryFunctions->getAmbienteAsistencias($class, $table);
        $horaInicioList         = $this->queryFunctions->getHoraInicioAsistencias($class, $table);
        $horaFinList            = $this->queryFunctions->getHoraFinAsistencias($class, $table);

        $active_user            = Auth::user()->id_usuario;
        $pefil_user             = Sql::getPerfil($active_user);

        // Valores por defecto en caso de que el perfil no esté configurado
        $usermod_at             = $active_user;
        $instructor_asistencia  = $active_user;

        foreach ($pefil_user as $perfil) {
            if ( ($perfil->nombre === 'Administrador') || ($perfil->nombre === 'Coordinador') ) {
                $usermod_at             = isset($_GET['usermod_at']) ? $_GET['usermod_at'] : '';
                $instructor_asistencia  = isset($_GET['instructor']) ? $_GET['instructor'] : '';
            } else {
                $usermod_at             = $active_user;
                $instructor_asistencia  = $active_user;
            }
        }

        $status_at              = isset($_GET['status_at']) ? $_GET['status_at'] : 'A';
        $fecha_asistencia       = isset($_GET['fecha']) ? $_GET['fecha'] : '';
        $hora_ini_asistencia    = isset($_GET['hinicio']) ? $_GET['hinicio'] : '';
        $hora_fin_asistencia    = isset($_GET['hfin']) ? $_GET['hfin'] : '';
        $ambientes              = isset($_GET['id_ambiente']) ? $_GET['id_ambiente'] : '';
        $ficha_academica        = isset($_GET['id_ficha_academica']) ? $_GET['id_ficha_academica'] : '';
       
        $asistencias = $class::when($usermod_at, function ($query) use ($usermod_at) {
            return $query->orWhere('asistencias.usermod_at', $usermod_at);
        })
            ->when($ficha_academica, function ($query) use ($ficha_academica) {
                return $query->orWhere('id_ficha_academica', $ficha_academica);
            })
            ->when($fecha_asistencia, function ($query) use ($fecha_asistencia) {
                return $query->orWhere('fecha', 'LIKE', '%' . $fecha_asistencia . '%');
            })
            ->when($hora_ini_asistencia, function ($query) use ($hora_ini_asistencia) {
                return $query->orWhere('hinicio', $hora_ini_asistencia);
            })
            ->when($hora_fin_asistencia, function ($query) use ($hora_fin_asistencia) {
                return $query->orWhere('hfin', $hora_fin_asistencia);
            })
            ->when($instructor_asistencia, function ($query) use ($instructor_asistencia) {
                return $query->orWhere('instructor', $instructor_asistencia);
            })
            ->when($ambientes, function ($query) use ($ambientes) {
                return $query->orWhere('asistencias.id_ambiente', $ambientes);
            })
            ->where('asistencias.status_at', 'A')
            ->join('ambientes', 'asistencias.id_ambiente', '=', 'ambientes.id_ambiente')

            ->select('asistencias.*', 'ambientes.nombre as nombre_ambiente')
            ->Orderby('id_asistencia','desc')
            ->paginate();

        return view('asistencia.index', compact('instructoresList', 'asistencias', 'userModAtList', 'fichasAcademicasList', 'horaInicioList', 'horaFinList', 'ambienteList', 'ambientes'))->with('i', (request()->input('page', 1) - 1) * $asistencias->perPage());
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $titulo = '';
        $asistencia = new Asistencia();
        $asistencia->id_asistencia = Sql::getMaxId('asistencias', 'id_asistencia');
        $asistencia->usermod_at = Auth::user()->id_usuario;
        $asistencia->updated_at = date('Y-m-d H:i:s');
        $asistencia->status_at = 'A';
        $data_group = [];
        
        $instructores = $this->queryFunctions->getUsuarioFiltradoRol('3');
        $fichas_academicas = Fichaacademica::selectRaw("CONCAT(id_ficha_academica, ' - ', descripcion) AS descripcion, id_ficha_academica")
            ->pluck('descripcion', 'id_ficha_academica');
        $fichasacademicasList = Fichaacademica::all();
        $ambientes = Ambiente::pluck('nombre', 'id_ambiente');

        return view('asistencia.create', compact('asistencia', 'data_group', 'instructores', 'fichas_academicas', 'ambientes', 'fichasacademicasList'));
    }

    /**
     * 
     * @return \Illuminate\Http\Response
     */
    public function createNote()
    {
        $data = $_POST;
        $data_query = '';
        $id_asistencia = $data['id_asistencia'];
        $id_usuario = $data['id_cedula'];
        $nota = $data['value_note'];

        $data_query = [
            'id_asistencia' => $id_asistencia,
            'id_usuario' => $id_usuario,
            'nota' => $nota
        ];

        Sql::updateAsistence($data_query);

        echo json_encode($data_query);
    }


    /**
     * 
     * @return \Illuminate\Http\Response
     */
    public function createAsistence()
    {
        $data = $_POST;
        $data_query = '';
        $id_asistencia = $data['id_asistencia'];
        $fecha_hora = date('Y-m-d H:i:s');
        $id_usuario = $data['id_cedula'];
        $id_ambiente = '1';
        $participo = '0';
        $retardo = '0';
        $excusa = '0';
        $fuga = '0';
        $falto = '0';
        $nota = '';
        if (isset($data['flag_check'])) {

            switch ($data['id_check']) {
                case 'p':
                    $participo = '1';
                    break;
                case 'r':
                    $retardo = '1';
                    break;
                case 'e':
                    $excusa = '1';
                    $falto = '1';
                    break;
                case 'n':
                    $fuga = '1';
                    $falto = '1';
                    break;
                case 'f':
                    $falto = '1';
                    break;
                default:
                    # code...
                    break;
            }

            $data_query = [
                'id_asistencia' => $id_asistencia,
                'fecha_hora' => $fecha_hora,
                'id_usuario' => $id_usuario,
                'id_ambiente' => $id_ambiente,
                'participo' => $participo,
                'retardo' => $retardo,
                'excusa' => $excusa,
                'fuga' => $fuga,
                'falto' => $falto,
                'nota' => $nota
            ];

            if ($data['check_status'] == 'true') {
                Sql::createAsistence($data_query);
            } else {
                Sql::deleteAsistence($data_query);
            }
        } elseif (isset($data['flag_qr'])) {
            $data_query = [
                'id_asistencia' => $id_asistencia,
                'fecha_hora' => $fecha_hora,
                'id_usuario' => $id_usuario,
                'id_ambiente' => $id_ambiente,
                'participo' => '1',
                'retardo' => $retardo,
                'excusa' => $excusa,
                'fuga' => $fuga,
                'falto' => $falto,
                'nota' => $nota
            ];
            Sql::createAsistence($data_query);
        }
        echo json_encode($data_query);
    }

    public function getNoteIdUser()
    {
        $data = $_POST;
        $id_asistencia = $data['id_asistencia'];
        $id_usuario = $data['id_cedula'];
        $data_group = Sql::getNoteIdUser($id_asistencia, $id_usuario);
        $data_res['detail'] = [];
        if (!empty($data_group)) {
            $data_res['detail'] = $data_group[0]->nota;
        }
        echo json_encode($data_res, JSON_PRETTY_PRINT);
    }
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $rules = [
            'id_ficha_academica' => 'required',
            'fecha' => 'required',
            'hinicio' => ['required', 'regex:/^(0?[1-9]|1[0-9]|2[0-3]):[0-5][0-9]$/'],
            'hfin' => ['required', 'regex:/^(0?[1-9]|1[0-9]|2[0-3]):[0-5][0-9]$/', function ($attribute, $value, $fail) use ($request) {
                $inicio = QueryFunctions::normalizarHora($request->input('hinicio'));
                if (preg_match('/^\d{2}:\d{2}$/', $inicio) && QueryFunctions::normalizarHora($value) <= $inicio) {
                    $fail('La hora fin debe ser posterior a la hora inicio.');
                }
            }],
            'instructor' => 'required',
            'id_ambiente' => 'required',
        ];

        // Validar el formulario
        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            // Redirigir de vuelta al formulario con errores
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $id_ficha   = $request->input('id_ficha_academica');
        $fecha      = $request->input('fecha');
        $instructor = $request->input('instructor');
        $hinicio    = $request->input('hinicio');
        $hfin       = $request->input('hfin');

        $existe = $this->queryFunctions->getvalidarDobleAsistencia($id_ficha, $fecha, $instructor, $hinicio, $hfin);

        if (isset($existe[0]) && $existe[0]->cant > 0 ){
            return redirect()->route('asistencias.index')->with('danger', 'Ya existe una asistencia registrada para esta ficha en ese mismo horario. Verifique la hora de inicio y fin.');
        }
        else{
            $datosForm = $request->except(['_token', '_method', 'md_nota']);
            $datosForm['id_asistencia'] = $request->input('id_asistencia') ?: Sql::getMaxId('asistencias', 'id_asistencia');
            $datosForm['usermod_at'] = Auth::user()->id_usuario;
            $datosForm['status_at'] = 'A';
            $datosForm['hinicio'] = QueryFunctions::normalizarHora($hinicio);
            $datosForm['hfin'] = QueryFunctions::normalizarHora($hfin);

            $asistencia = Asistencia::create($datosForm);
            
            $id_asistencia = $datosForm['id_asistencia'];
            $titulo = '';
            $asistencia = Asistencia::where('id_asistencia', '=', $id_asistencia)->firstOrFail();

            $id_ficha   = $asistencia->id_ficha_academica;
            $fecha      = $asistencia->fecha;
            $instructor = $asistencia->instructor;

            $instructores           = $this->queryFunctions->getUsuarioFiltradoRol('3');
            $fichasacademicasList   = Fichaacademica::all();
            $ambientes              = Ambiente::pluck('nombre', 'id_ambiente');
            $data_group             = Sql::getGroup($asistencia->id_asistencia);
            $data_groupObs          = Sql::getGroupObs($id_ficha);
            $data_groupFal          = Sql::getGroupFal($id_ficha);
            $data_groupDes          = Sql::getGroupDes();
            
            date_default_timezone_set('America/Bogota');
            if($asistencia->fecha == date('Y-m-d')){
                return view('asistencia.edit', compact('asistencia', 'data_group', 'data_groupObs', 'data_groupDes', 'data_groupFal', 'instructores', 'fichasacademicasList', 'ambientes'));
            }
            else{
                return redirect()->route('asistencias.index')->with('info', 'Solo se pueden actualizar asistencias del día');   
            }
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id_asistencia)
    {
        $asistencia = Asistencia::where('id_asistencia', '=', $id_asistencia)->firstOrFail();
        $id_ficha   = $asistencia->id_ficha_academica;
        $fecha      = $asistencia->fecha;
        $instructor = $asistencia->instructor;

        $data_group = Sql::getGroup($asistencia->id_asistencia);

        $instructores = $this->queryFunctions->getUsuarioFiltradoRol('3');

        $fichas_academicas = Fichaacademica::selectRaw("CONCAT(id_ficha_academica, ' - ', descripcion) AS descripcion, id_ficha_academica")
            ->pluck('descripcion', 'id_ficha_academica');
        $ambientes = Ambiente::pluck('nombre', 'id_ambiente');

        return view('asistencia.show', compact('asistencia', 'data_group', 'instructores', 'fichas_academicas', 'ambientes'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id_asistencia)
    {
        $titulo = '';
        $asistencia = Asistencia::where('id_asistencia', '=', $id_asistencia)->firstOrFail();

        $id_ficha   = $asistencia->id_ficha_academica;
        $fecha      = $asistencia->fecha;
        $instructor = $asistencia->instructor;

        $instructores           = $this->queryFunctions->getUsuarioFiltradoRol('3');
        $fichasacademicasList   = Fichaacademica::all();
        $ambientes              = Ambiente::pluck('nombre', 'id_ambiente');
        $data_group             = Sql::getGroup($asistencia->id_asistencia);
        $data_groupObs          = Sql::getGroupObs($id_ficha);
        $data_groupFal          = Sql::getGroupFal($id_ficha);
        $data_groupDes          = Sql::getGroupDes();
        
        date_default_timezone_set('America/Bogota');
        if($asistencia->fecha >= Carbon::now()->subDay(2)->format('Y-m-d')){
            return view('asistencia.edit', compact('asistencia', 'data_group', 'data_groupObs', 'data_groupDes', 'data_groupFal', 'instructores', 'fichasacademicasList', 'ambientes'));
        }
        else{
            return redirect()->route('asistencias.index')->with('info', 'Asistencia no editable, supera las 48 horas de edición disponible.');   
        }
       
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  Asistencia $asistencia
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id_asistencia)
    {
        $rules = [
            'id_ficha_academica' => 'required',
            'fecha' => 'required',
            'hinicio' => ['required', 'regex:/^(0?[1-9]|1[0-9]|2[0-3]):[0-5][0-9]$/'],
            'hfin' => ['required', 'regex:/^(0?[1-9]|1[0-9]|2[0-3]):[0-5][0-9]$/', function ($attribute, $value, $fail) use ($request) {
                $inicio = QueryFunctions::normalizarHora($request->input('hinicio'));
                if (preg_match('/^\d{2}:\d{2}$/', $inicio) && QueryFunctions::normalizarHora($value) <= $inicio) {
                    $fail('La hora fin debe ser posterior a la hora inicio.');
                }
            }],
            'instructor' => 'required',
            'id_ambiente' => 'required',
        ];

        $request->validate($rules);

        $existe = $this->queryFunctions->getvalidarDobleAsistencia(
            $request->input('id_ficha_academica'),
            $request->input('fecha'),
            $request->input('instructor'),
            $request->input('hinicio'),
            $request->input('hfin'),
            $id_asistencia
        );

        if (isset($existe[0]) && $existe[0]->cant > 0) {
            return redirect()->route('asistencias.index')->with('danger', 'Ya existe otra asistencia registrada para esta ficha en ese mismo horario. Verifique la hora de inicio y fin.');
        }

        $datosForm = $request->except(['_token', '_method', 'md_nota']);
        $datosForm['usermod_at'] = Auth::user()->id_usuario;
        $datosForm['updated_at'] = date('Y-m-d H:i:s');
        $datosForm['hinicio'] = QueryFunctions::normalizarHora($request->input('hinicio'));
        $datosForm['hfin'] = QueryFunctions::normalizarHora($request->input('hfin'));

        Asistencia::where('id_asistencia', '=', $id_asistencia)->update($datosForm);
        return redirect()->route('asistencias.index')->with('success', 'Asistencia actualizada correctamente');
    }

    /**
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    public function destroy($id_asistencia)
    {
        $asistencia = Asistencia::where('id_asistencia', $id_asistencia)->delete();
        return redirect()->route('asistencias.index')->with('success', 'Asistencia deleted successfully');
    }

    public function updateStatus()
    {
        $id = isset($_POST['id']) ? $_POST['id'] : '';

        if (empty($id)) {
            return response()->json([
                'success' => false,
                'message' => 'No se recibió el id de la asistencia',
            ], 422);
        }

        try {
            $exists = Asistencia::where('id_asistencia', '=', $id)->exists();

            if (!$exists) {
                return response()->json([
                    'success' => false,
                    'message' => 'No se encontró la asistencia con id ' . $id . ', pudo haber sido eliminada previamente',
                ], 404);
            }

            Asistencia::where('id_asistencia', '=', $id)->update(array('status_at' => 'B'));

            return response()->json([
                'success' => true,
                'message' => 'Asistencia eliminada correctamente',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'No se pudo eliminar la asistencia: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function getFichasSelect2(Request $request)
    {
        $search = $request->input('q');
        $data = Fichaacademica::where('id_ficha_academica', 'LIKE', '%' . $search . '%')

            ->when($search, function ($query) use ($search) {
                return $query->orWhere('descripcion', 'LIKE', '%' . $search . '%');
            })

            ->paginate(20);

        // $data = Usuario::where('nombre', 'LIKE', '%' . $search . '%')->get();

        $results = [];
        foreach ($data as $item) {
            $results[] = ['id' => $item->id_ficha_academica, 'text' =>  '( ' . $item->id_ficha_academica . ' ) - ' . $item->descripcion]; // Replace 'name' with the actual attribute you want to display in the dropdown
        }

        return response()->json($results);
    }

    public function getFichaSelect2(Request $request)
    {
        $id = $request->input('id');
        $item = Fichaacademica::find($id);

        if ($item) {
            return response()->json(['id' => $item->id_ficha_academica, 'text' =>  '( ' . $item->id_ficha_academica . ' ) - ' . $item->descripcion]); // Replace 'name' with the actual attribute you want to display in the dropdown
        }

        return response()->json(null);
    }
}