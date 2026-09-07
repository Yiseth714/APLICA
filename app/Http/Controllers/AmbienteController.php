<?php

namespace App\Http\Controllers;

use App\Models\Ambiente;
use App\Models\RepositorySql as Sql;
use App\Helpers\QueryFunctions;
use App\Http\Repository\RepositorySql;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Debug_Structure as st;


/**
 * Class AmbienteController
 * @package App\Http\Controllers
 */
class AmbienteController extends Controller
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
            $acceso = $this->queryFunctions->getValidarAccesoFormulario($id_rol->id_rol, '6100');
            if ($acceso === 0) return redirect()->route('home')->with('info', 'ACCESO DENEGADO: Su perfil no tiene acceso para este recurso.');
        }
        /*********************************************************************************/
        
        $class = Ambiente::class;
        $table = 'ambientes';
        $userModAtList        = $this->queryFunctions->getUsermodAt($class, $table);
        $ambientesList        = $this->queryFunctions->getAmbientes();
        $localizacionesList   = $this->queryFunctions->getAmbientesLocalizaciones();
        $usermod_at           = isset($_GET['usermod_at']) ? $_GET['usermod_at'] : '';
        $status_at            = isset($_GET['status_at']) ? $_GET['status_at'] : 'A';
        $nombre               = isset($_GET['nombre']) ? $_GET['nombre'] : '';
        $descripcion          = isset($_GET['descripcion']) ? $_GET['descripcion'] : '';
        $localizacion         = isset($_GET['localizacion']) ? $_GET['localizacion'] : '';
        $tipo_ambiente        = isset($_GET['tipo_ambiente']) ? $_GET['tipo_ambiente'] : '';
        $estado_ambiente      = isset($_GET['estado_ambiente']) ? $_GET['estado_ambiente'] : '';
        

        $ambientes = $class::when($usermod_at, function ($query) use ($usermod_at) {
            return $query->where('usermod_at', $usermod_at);
        })
            ->when($status_at, function ($query) use ($status_at) {
                return $query->where('status_at', $status_at);
            })
            ->when($nombre, function ($query) use ($nombre) {
                return $query->where('nombre', $nombre);
            })
            ->when($descripcion, function ($query) use ($descripcion) {
                return $query->where('descripcion', 'LIKE', '%' . $descripcion . '%');
            })
            ->when($localizacion, function ($query) use ($localizacion) {
                return $query->where('localizacion', $localizacion);
            })
            ->when($tipo_ambiente, function ($query) use ($tipo_ambiente) {
                return $query->where('tipo_ambiente', $tipo_ambiente);
            })
            ->when($estado_ambiente, function ($query) use ($estado_ambiente) {
                return $query->where('estado_ambiente', $estado_ambiente);
            })

            ->where('status_at', 'A')
            ->orderBy('id_ambiente', 'desc')
            ->paginate();


        return view('ambiente.index', compact('ambientes', 'userModAtList', 'ambientesList', 'localizacionesList'))->with('i', (request()->input('page', 1) - 1) * $ambientes->perPage());
    }

     /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $titulo = '';
        $ambiente = new Ambiente();
        $ambiente->id_ambiente = Sql::getMaxId('ambientes', 'id_ambiente'); 
        $ambiente->usermod_at = Auth::user()->id_usuario;
        $ambiente->updated_at = date('Y-m-d h:i:s');
        $ambiente->status_at = 'A';
        return view('ambiente.create', compact('ambiente'));
    }
    
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        request()->validate(Ambiente::$rules_store);
        request()->id_ambiente = Sql::getMaxId('ambientes', 'id_ambiente'); 
        $ambiente = Ambiente::create($request->all());
        return redirect()->route('ambientes.index')->with('success', 'Ambiente creado correctamente.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id_ambiente
     * @return \Illuminate\Http\Response
     */
    public function show($id_ambiente)
    {
        $ambiente = Ambiente::where('id_ambiente', '=', $id_ambiente)->firstOrFail();
        return view('ambiente.show', compact('ambiente'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id_ambiente
     * @return \Illuminate\Http\Response
     */
    public function edit($id_ambiente)
    {
        $titulo = '';
        $ambiente = Ambiente::where('id_ambiente', '=', $id_ambiente)->firstOrFail();
        return view('ambiente.edit', compact('ambiente'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  Ambiente $ambiente
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id_ambiente)
    {
        request()->validate(Ambiente::$rules_edit);
        request()->usermod_at = Auth::user()->id_usuario;
        request()->updated_at = date('Y-m-d h:i:s');

        $datosForm = request()->except(['_token','_method']);
        Ambiente::where('id_ambiente', '=', $id_ambiente)->update($datosForm);
        return redirect()->route('ambientes.index')->with('success', 'Ambiente actualizado correctamente');
    }

    /**
     * @param int $id_ambiente
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    public function destroy($id_ambiente)
    {
        //$ambiente = Ambiente::where('id_ambiente', $id_ambiente)->delete();
        Ambiente::where('id_ambiente', '=', $id_ambiente)->update(array('status_at' => 'B'));
        return redirect()->route('ambientes.index')->with('success', 'Ambiente deleted successfully');
    }

    public function updateStatus(){
        $id = isset($_POST['id']) ? $_POST['id'] : '';
        if (!empty($id)) {
            Ambiente::where('id_ambiente', '=', $id)->update(array('status_at' => 'B'));
        }
        return redirect()->route('ambientes.index')->with('success', 'Ambiente inactivo correctamente');

    }

}
