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
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\MessageBag;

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
        //Codigo de validación de acceso al modulo y formulario
        /*********************************************************************************/
        $active_user = Auth::user()->id_usuario;
        $id_rol = $this->queryFunctions->getPerfil_id($active_user);
        if ($id_rol === null) return redirect()->route('home')->with('info', 'ACCESO DENEGADO: Su perfil no tiene permisos de acceso para este módulo.');
        
        $acceso = $this->queryFunctions->getValidarAccesoModulo($id_rol->id_rol, '6000');
        if ($acceso === 0) return redirect()->route('home')->with('info', 'ACCESO DENEGADO: Su perfil no tiene permisos de accceso para este módulo.');
        
        else{
            $acceso = $this->queryFunctions->getValidarAccesoFormulario($id_rol->id_rol, '6400');
            if ($acceso === 0) return redirect()->route('home')->with('info', 'ACCESO DENEGADO: Su perfil no tiene acceso para este recurso.');
        }
        /*********************************************************************************/
        
        $class = AsignacionAmbiente::class;
        $table = 'asignacion_ambientes';
        $userModAtList                = $this->queryFunctions->getUsermodAt($class, $table);
        $ambienteList                 = $this->queryFunctions->getAmbientesAsig($class, $table);
        $solicitanteList              = $this->queryFunctions->getSolicitanteAsignacion($class, $table);

        $active_user            = Auth::user()->id_usuario;
        $pefil_user             = Sql::getPerfil($active_user);

        foreach ($pefil_user as $perfil) {
            if ( ($perfil->nombre === 'Administrador') || ($perfil->nombre === 'Coordinador') ) {
                $usermod_at    = isset($_GET['usermod_at']) ? $_GET['usermod_at'] : '';
                $solicitante  = isset($_GET['solicitante']) ? $_GET['solicitante'] : '';
            } else {
                $usermod_at    = $active_user;
                $solicitante  = $active_user;
            }
        }

        $usermod_at                   = isset($_GET['usermod_at']) ? $_GET['usermod_at'] : '';
        $status_at                    = isset($_GET['status_at']) ? $_GET['status_at'] : 'A';
        $id_asignacion_ambiente       = isset($_GET['id_asignacion_ambiente']) ? $_GET['id_asignacion_ambiente'] : '';
        $fecha                        = isset($_GET['fecha']) ? $_GET['fecha'] : '';
        $horaI                        = isset($_GET['horaI']) ? $_GET['horaI'] : '';
        $horaS                        = isset($_GET['horaS']) ? $_GET['horaS'] : '';
        $id_ambiente                  = isset($_GET['id_ambiente']) ? $_GET['id_ambiente'] : '';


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


        return view('asignacion-ambiente.index', compact('solicitanteList', 'asignacion_ambientes', 'userModAtList', 'ambienteList'))->with('i', (request()->input('page', 1) - 1) * $asignacion_ambientes->perPage());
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
        
        $usuarios = $this->queryFunctions->getUsuarioFiltradoRol('3');

        $ambientes = Ambiente::pluck('nombre', 'id_ambiente');
        $inventarios = Inventario::where('id_ambiente', $asignacion_ambientes->id_ambiente)->get();
        $inventariosCant = $this->queryFunctions->getInventariosCantPorAmbiente($asignacion_ambientes->id_ambiente);

        return view('asignacion-ambiente.create', compact('asignacion_ambientes', 'usuarios', 'ambientes', 'inventarios', 'inventariosCant'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // Reglas de validación para todos los campos, excepto 'horaI'
        $rules = AsignacionAmbiente::$rules;

        // Validar el formulario
        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            // Redirigir de vuelta al formulario con errores
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        //Validar asignación masiva
        $fechas = explode(" - ", $request->input('fecha'));
        $fechaI = date("Y-m-d", strtotime($fechas[0]));
        $fechaF = date("Y-m-d", strtotime($fechas[1]));

        $fechaInicialSegundos = strtotime($fechaI);
        $fechaFinalSegundos = strtotime($fechaF);
        $dias = ($fechaFinalSegundos - $fechaInicialSegundos) / 86400;
      
        if($dias == 0){
            $data = $request->all();
            $data['fecha'] = $fechaI;
            $asignacion_ambiente = AsignacionAmbiente::create($data);
        }
        else{
            $Mon = $request->input('dia_checkbox_1') ?? null;
            $Tue = $request->input('dia_checkbox_2') ?? null;
            $Wes = $request->input('dia_checkbox_3') ?? null;
            $Thu = $request->input('dia_checkbox_4') ?? null;
            $Fri = $request->input('dia_checkbox_5') ?? null;
            $Sat = $request->input('dia_checkbox_6') ?? null;
    
            $data = request()->except(['dia_checkbox_1','dia_checkbox_2','dia_checkbox_3','dia_checkbox_4','dia_checkbox_5','dia_checkbox_6']);
            $data['fecha'] = $fechaI;

            for ($i = 0; $i <= $dias; $i++) {

                if( $Mon == date("D", strtotime($data['fecha'])) ) $asignacion_ambiente = AsignacionAmbiente::create($data);
                elseif( $Tue == date("D", strtotime($data['fecha'])) ) $asignacion_ambiente = AsignacionAmbiente::create($data);
                elseif( $Wes == date("D", strtotime($data['fecha'])) ) $asignacion_ambiente = AsignacionAmbiente::create($data);
                elseif( $Thu == date("D", strtotime($data['fecha'])) ) $asignacion_ambiente = AsignacionAmbiente::create($data);
                elseif( $Fri == date("D", strtotime($data['fecha'])) ) $asignacion_ambiente = AsignacionAmbiente::create($data);
                elseif( $Sat == date("D", strtotime($data['fecha'])) ) $asignacion_ambiente = AsignacionAmbiente::create($data);
                
                $data['id_asignacion_ambiente'] += 1;
                $data['fecha'] = date("Y-m-d",strtotime($data['fecha']."+ 1 days"));
            }
        }

        return redirect()->route('asignacion_ambientes.index')
            ->with('success', 'Asignación de Ambiente creado correctamente.');
    }
    /**
     
     *
     * @param  int $id_asignacion_ambiente
     * @return \Illuminate\Http\Response
     */
    public function show($id_asignacion_ambiente)
    {
        $asignacion_ambiente = AsignacionAmbiente::where('id_asignacion_ambiente', '=', $id_asignacion_ambiente)->firstOrFail();
        $usuarios = $this->queryFunctions->getUsuarioFiltradoRol('3');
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
        $usuarios = $this->queryFunctions->getUsuarioFiltradoRol('3');
        $ambientes = Ambiente::pluck('nombre', 'id_ambiente');
        $inventarios = Inventario::where('id_ambiente', $asignacion_ambientes->id_ambiente)->get();
        $inventariosCant = $this->queryFunctions->getInventariosCantPorAmbiente($asignacion_ambientes->id_ambiente);

        return view('asignacion-ambiente.edit', compact('asignacion_ambientes', 'usuarios', 'ambientes', 'inventarios', 'inventariosCant'));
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

        $datosForm = request()->except(['_token', '_method']);
        $fechas = explode(" - ", $datosForm['fecha']);
        $datosForm['fecha'] = date("Y-m-d", strtotime($fechas[0]));
        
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

    public function updateStatus()
    {
        $id = isset($_POST['id']) ? $_POST['id'] : '';
        if (!empty($id)) {
            AsignacionAmbiente::where('id_asignacion_ambiente', '=', $id)->update(array('status_at' => 'B'));
        }
        return redirect()->route('asignacion_ambientes.index')->with('success', 'Asignacion de Ambiente inactiva correctamente');
    }
}
