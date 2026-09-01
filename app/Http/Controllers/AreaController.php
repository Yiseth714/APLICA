<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\RepositorySql as Sql;
use App\Helpers\QueryFunctions;
use App\Http\Repository\RepositorySql;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Debug_Structure as st;


/**
 * Class AreaController
 * @package App\Http\Controllers
 */
class AreaController extends Controller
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
            $acceso = $this->queryFunctions->getValidarAccesoFormulario($id_rol->id_rol, '2100');
            if ($acceso === 0) return redirect()->route('home')->with('info', 'ACCESO DENEGADO: Su perfil no tiene acceso para este recurso.');
        }
        /*********************************************************************************/

        $class = Area::class;
        $table = 'areas';
        $userModAtList = $this->queryFunctions->getUsermodAt($class, $table);

        $areasList      = $this->queryFunctions->getAreas();
        $usermod_at     = isset($_GET['usermod_at']) ? $_GET['usermod_at'] : '';
        $status_at      = isset($_GET['status_at']) ? $_GET['status_at'] : 'A';
        $area           = isset($_GET['nombre']) ? $_GET['nombre'] : '';
        $descripcion    = isset($_GET['descripcion']) ? $_GET['descripcion'] : '';

        $areas = $class::when($usermod_at, function ($query) use ($usermod_at) {
            return $query->orWhere('usermod_at', $usermod_at);
        })
            ->when($status_at, function ($query) use ($status_at) {
                return $query->orWhere('status_at', $status_at);
            })
            ->when($area, function ($query) use ($area) {
                return $query->orWhere('nombre', $area);
            })
            ->when($descripcion, function ($query) use ($descripcion) {
                return $query->orWhere('descripcion', 'LIKE', '%' . $descripcion . '%');
            })

            ->where('status_at', 'A')
            ->paginate();


        return view('area.index', compact('areas', 'userModAtList', 'areasList'))->with('i', (request()->input('page', 1) - 1) * $areas->perPage());
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        // st::rlog($id_area);
        $titulo = '';
        $area = new Area();
        $area->usermod_at = Auth::user()->id_usuario;
        $area->updated_at = date('Y-m-d h:i:s');
        $area->status_at = 'A';
        return view('area.create', compact('area'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        request()->validate(Area::$rules_store);
        $area = Area::create($request->all());
        return redirect()->route('areas.index')->with('success', 'Area creada correctamente.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id_area
     * @return \Illuminate\Http\Response
     */
    public function show($id_area)
    {
        $area = Area::where('id_area', '=', $id_area)->firstOrFail();
        return view('area.show', compact('area'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id_area
     * @return \Illuminate\Http\Response
     */
    public function edit($id_area)
    {
        $titulo = '';
        $area = Area::where('id_area', '=', $id_area)->firstOrFail();
        return view('area.edit', compact('area'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  Area $area
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id_area)
    {
        request()->validate(Area::$rules_edit);
        request()->usermod_at = Auth::user()->id_usuario;
        request()->updated_at = date('Y-m-d h:i:s');

        $datosForm = request()->except(['_token', '_method']);
        Area::where('id_area', '=', $id_area)->update($datosForm);
        return redirect()->route('areas.index')->with('success', 'Area actualizada correctamente');
    }

    /**
     * @param int $id_area
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    public function destroy($id_area)
    {
        //$area = Area::where('id_area', $id_area)->delete();
        Area::where('id_area', '=', $id_area)->update(array('status_at' => 'B'));
        return redirect()->route('areas.index')->with('success', 'Area deleted successfully');
    }

    public function updateStatus()
    {
        $id = isset($_POST['id']) ? $_POST['id'] : '';
        if (!empty($id)) {
            Area::where('id_area', '=', $id)->update(array('status_at' => 'B'));
        }
        return redirect()->route('areas.index')->with('success', 'Area inactiva correctamente');
    }
}
