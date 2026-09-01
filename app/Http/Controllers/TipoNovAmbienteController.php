<?php

namespace App\Http\Controllers;

use App\Models\TipoNovAmbiente;
use App\Models\RepositorySql as Sql;
use App\Helpers\QueryFunctions;
use App\Http\Repository\RepositorySql;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Debug_Structure as st;


/**
 * Class TipoNovAmbienteController
 * @package App\Http\Controllers
 */
class TipoNovAmbienteController extends Controller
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
            $acceso = $this->queryFunctions->getValidarAccesoFormulario($id_rol->id_rol, '6600');
            if ($acceso === 0) return redirect()->route('home')->with('info', 'ACCESO DENEGADO: Su perfil no tiene acceso para este recurso.');
        }
        /*********************************************************************************/
        
        $class = TipoNovAmbiente::class;
        $table = 'tipo_nov_ambientes';
        $userModAtList            = $this->queryFunctions->getUsermodAt($class, $table);
        $tipo_nov_ambientesList   = $this->queryFunctions->getTipoNovAmbientes();

        $usermod_at            = isset($_GET['usermod_at']) ? $_GET['usermod_at'] : '';
        $status_at             = isset($_GET['status_at']) ? $_GET['status_at'] : 'A';
        $tipo_nov_ambientes    = isset($_GET['nombre']) ? $_GET['nombre'] : '';

        $tipo_nov_ambientes = $class::when($usermod_at, function ($query) use ($usermod_at) {
            return $query->orWhere('usermod_at', $usermod_at);
        })
            ->when($status_at, function ($query) use ($status_at) {
                return $query->orWhere('status_at', $status_at);
            })
            ->when($tipo_nov_ambientes, function ($query) use ($tipo_nov_ambientes) {
                return $query->orWhere('nombre', $tipo_nov_ambientes);
            })

            ->where('status_at', 'A')
            ->paginate();


        return view('tipo-nov-ambiente.index', compact('tipo_nov_ambientes', 'userModAtList', 'tipo_nov_ambientesList'))->with('i', (request()->input('page', 1) - 1) * $tipo_nov_ambientes->perPage());
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $titulo = '';
        $tipo_nov_ambientes = new TipoNovAmbiente();
        $tipo_nov_ambientes->id_tipo_novedad = Sql::getMaxId('tipo_nov_ambientes', 'id_tipo_novedad');
        $tipo_nov_ambientes->usermod_at = Auth::user()->id_usuario;
        $tipo_nov_ambientes->updated_at = date('Y-m-d h:i:s');
        $tipo_nov_ambientes->status_at = 'A';
        return view('tipo-nov-ambiente.create', compact('tipo_nov_ambientes'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        request()->validate(TipoNovAmbiente::$rules);
        request()->id_tipo_novedad = Sql::getMaxId('tipo_nov_ambientes', 'id_tipo_novedad');
        $tipo_nov_ambientes = TipoNovAmbiente::create($request->all());
        return redirect()->route('tipo_nov_ambientes.index')->with('success', 'Tipo de Novedad creada correctamente.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id_tipo_novedad
     * @return \Illuminate\Http\Response
     */
    public function show($id_tipo_novedad)
    {
        $tipo_nov_ambientes = TipoNovAmbiente::where('id_tipo_novedad', '=', $id_tipo_novedad)->firstOrFail();
        return view('tipo-nov-ambiente.show', compact('tipo_nov_ambientes'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id_tipo_novedad
     * @return \Illuminate\Http\Response
     */
    public function edit($id_tipo_novedad)
    {
        $titulo = '';
        $tipo_nov_ambientes = TipoNovAmbiente::where('id_tipo_novedad', '=', $id_tipo_novedad)->firstOrFail();
        return view('tipo-nov-ambiente.edit', compact('tipo_nov_ambientes'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  TipoNovAmbiente $TipoNovAmbiente
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id_tipo_novedad)
    {
        request()->validate(TipoNovAmbiente::$rules);
        request()->usermod_at = Auth::user()->id_usuario;
        request()->updated_at = date('Y-m-d h:i:s');

        $datosForm = request()->except(['_token', '_method']);
        TipoNovAmbiente::where('id_tipo_novedad', '=', $id_tipo_novedad)->update($datosForm);
        return redirect()->route('tipo_nov_ambientes.index')->with('success', 'Tipo de Novedad ambiente actualizada correctamente');
    }

    /**
     * @param int $id_tipo_novedad
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    public function destroy($id_tipo_novedad)
    {
        //$area = Area::where('id_area', $id_area)->delete();
        TipoNovAmbiente::where('id_tipo_novedad', '=', $id_tipo_novedad)->update(array('status_at' => 'B'));
        return redirect()->route('tipo_nov_ambientes.index')->with('success', 'Tipo de novedad ambiente deleted successfully');
    }

    public function updateStatus()
    {
        $id = isset($_POST['id']) ? $_POST['id'] : '';
        if (!empty($id)) {
            TipoNovAmbiente::where('id_tipo_novedad', '=', $id)->update(array('status_at' => 'B'));
        }
        return redirect()->route('tipo_nov_ambientes.index')->with('success', 'Tipo de novedad ambiente inactiva correctamente');
    }
}
