<?php

namespace App\Http\Controllers;

use App\Models\Tiponovedade;
use App\Models\RepositorySql as Sql;
use App\Helpers\QueryFunctions;
use App\Http\Repository\RepositorySql;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Class TiponovedadeController
 * @package App\Http\Controllers
 */
class TiponovedadeController extends Controller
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
            $acceso = $this->queryFunctions->getValidarAccesoFormulario($id_rol->id_rol, '2700');
            if ($acceso === 0) return redirect()->route('home')->with('info', 'ACCESO DENEGADO: Su perfil no tiene acceso para este recurso.');
        }
        /*********************************************************************************/
        
        $class              = Tiponovedade::class;
        $table              = 'tiponovedades';
        $userModAtList      = $this->queryFunctions->getUsermodAt($class, $table);
        $tipoNovedadList    = $this->queryFunctions->getTiponovedades();

        $usermod_at                  = isset($_GET['usermod_at']) ? $_GET['usermod_at'] : '';
        $status_at                   = isset($_GET['status_at']) ? $_GET['status_at'] : 'A';
        $tipo_novedad                = isset($_GET['nombre']) ? $_GET['nombre'] : '';
        $id_tipo_novedad             = isset($_GET['id_tipo_novedad']) ? $_GET['id_tipo_novedad'] : '';
        $descripcion_tipo_novedad    = isset($_GET['descripcion']) ? $_GET['descripcion'] : '';
            /*  $status_at      = !empty($status_at) ? $status_at : 'A' */;

        $tiponovedades = $class::when($usermod_at, function ($query) use ($usermod_at) {
            return $query->orWhere('usermod_at', $usermod_at);
        })
            ->when($status_at, function ($query) use ($status_at) {
                return $query->orWhere('status_at', $status_at);
            })
            ->when($tipo_novedad, function ($query) use ($tipo_novedad) {
                return $query->orWhere('nombre', $tipo_novedad);
            })
            ->when($id_tipo_novedad, function ($query) use ($id_tipo_novedad) {
                return $query->orWhere('id_tipo_novedad', $id_tipo_novedad);
            })
            ->when($descripcion_tipo_novedad, function ($query) use ($descripcion_tipo_novedad) {
                return $query->orWhere('descripcion', 'LIKE', '%' . $descripcion_tipo_novedad . '%');
            })

            ->where('status_at', 'A')
            ->paginate();

        return view('tiponovedade.index', compact('tiponovedades', 'userModAtList', 'tipoNovedadList'))->with('i', (request()->input('page', 1) - 1) * $tiponovedades->perPage());
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $titulo = '';
        $tiponovedade = new Tiponovedade();
        $tiponovedade->id_tipo_novedad = Sql::getMaxId('tiponovedades', 'id_tipo_novedad');
        $tiponovedade->usermod_at = Auth::user()->id_usuario;
        $tiponovedade->updated_at = date('Y-m-d h:i:s');
        $tiponovedade->status_at = 'A';
        return view('tiponovedade.create', compact('tiponovedade'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        request()->validate(Tiponovedade::$rules);
        request()->id_tipo_novedad = Sql::getMaxId('tiponovedades', 'id_tipo_novedad');
        $tiponovedade = Tiponovedade::create($request->all());
        return redirect()->route('tiponovedades.index')->with('success', 'Tipo de novedad creada correctamente.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id_tipo_novedad)
    {
        $tiponovedade = Tiponovedade::where('id_tipo_novedad', '=', $id_tipo_novedad)->firstOrFail();
        return view('tiponovedade.show', compact('tiponovedade'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id_tipo_novedad)
    {
        $titulo = '';
        $tiponovedade = Tiponovedade::where('id_tipo_novedad', '=', $id_tipo_novedad)->firstOrFail();
        return view('tiponovedade.edit', compact('tiponovedade'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  Tiponovedade $tiponovedade
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id_tipo_novedad)
    {
        request()->validate(Tiponovedade::$rules);
        request()->usermod_at = Auth::user()->id_usuario;
        request()->updated_at = date('Y-m-d h:i:s');

        $datosForm = request()->except(['_token', '_method']);
        Tiponovedade::where('id_tipo_novedad', '=', $id_tipo_novedad)->update($datosForm);
        return redirect()->route('tiponovedades.index')->with('success', 'Tipo de novedad actualizada correctamente');
    }

    /**
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    public function destroy($id_tipo_novedad)
    {
        $tiponovedade = Tiponovedade::where('id_tipo_novedad', $id_tipo_novedad)->delete();
        return redirect()->route('tiponovedades.index')->with('success', 'Tipo de novedad deleted successfully');
    }

    public function updateStatus()
    {
        $id = isset($_POST['id']) ? $_POST['id'] : '';
        if (!empty($id)) {
            Tiponovedade::where('id_tipo_novedad', '=', $id)->update(array('status_at' => 'B'));
        }
        return redirect()->route('tiponovedades.index')->with('success', 'Tipo de novedad inactiva correctamente');
    }
}
