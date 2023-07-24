<?php

namespace App\Http\Controllers;

use App\Models\Permiso;
use App\Models\RepositorySql as Sql;
use App\Helpers\QueryFunctions;
use App\Http\Repository\RepositorySql;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Class PermisoController
 * @package App\Http\Controllers
 */
class PermisoController extends Controller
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
        $class          = Permiso::class;
        $table          = 'permisos';
        $userModAtList  = $this->queryFunctions->getUsermodAt($class, $table);
        $permisosList   = $this->queryFunctions->getPermisos();

        $usermod_at     = isset($_GET['usermod_at']) ? $_GET['usermod_at'] : '';
        $status_at      = isset($_GET['status_at']) ? $_GET['status_at'] : '';
        $nombre         = isset($_GET['permiso']) ? $_GET['permiso'] : '';
        $descripcion    = isset($_GET['descripcion_permiso']) ? $_GET['descripcion_permiso'] : '';
        /* $status_at      = !empty($status_at) ? $status_at : 'A'; */

        $permisos = $class::when($usermod_at, function ($query) use ($usermod_at) {
            return $query->orWhere('usermod_at', $usermod_at);
        })
            ->when($status_at, function ($query) use ($status_at) {
                return $query->orWhere('status_at', $status_at);
            })
            ->when($nombre, function ($query) use ($nombre) {
                return $query->orWhere('nombre', $nombre);
            })
            ->when($descripcion, function ($query) use ($descripcion) {
                return $query->orWhere('descripcion', 'LIKE', '%' . $descripcion . '%');
            })
            ->paginate();

        return view('permiso.index', compact('permisos', 'userModAtList', 'permisosList'))->with('i', (request()->input('page', 1) - 1) * $permisos->perPage());
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $titulo = '';
        $permiso = new Permiso();
        $permiso->id_permiso = Sql::getMaxId('permisos', 'id_permiso'); 
        $permiso->usermod_at = Auth::user()->id_usuario;
        $permiso->updated_at = date('Y-m-d h:i:s');
        $permiso->status_at = 'A';
        return view('permiso.create', compact('permiso'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        request()->validate(Permiso::$rules);
        $permiso = Permiso::create($request->all());
        return redirect()->route('permisos.index')->with('success', 'Permiso creado correctamente.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id_permiso)
    {
        $permiso = Permiso::where('id_permiso', '=', $id_permiso)->firstOrFail();
        return view('permiso.show', compact('permiso'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id_permiso)
    {
        $titulo = '';
        $permiso = Permiso::where('id_permiso', '=', $id_permiso)->firstOrFail();
        return view('permiso.edit', compact('permiso'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  Permiso $permiso
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id_permiso)
    {
        request()->validate(Permiso::$rules);
        request()->usermod_at = Auth::user()->id_usuario;
        request()->updated_at = date('Y-m-d h:i:s');
        
        $datosForm = request()->except(['_token', '_method']);
        Permiso::where('id_permiso', '=', $id_permiso)->update($datosForm);
        return redirect()->route('permisos.index')->with('success', 'Permiso actualizado correctamente');
    }

    /**
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    public function destroy($id_permiso)
    {
        $permiso = Permiso::where('id_permiso', $id_permiso)->delete();
        return redirect()->route('permisos.index')->with('success', 'Permiso deleted successfully');
    }

    public function updateStatus(){
        $id = isset($_POST['id']) ? $_POST['id'] : '';
        if (!empty($id)) {
            Permiso::where('id_permiso', '=', $id)->update(array('status_at' => 'B'));
        }
        return redirect()->route('permisos.index')->with('success', 'El permiso se inactivó');

    }
}
