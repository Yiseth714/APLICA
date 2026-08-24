<?php

namespace App\Http\Controllers;

use App\Models\Inventario;
use App\Models\RepositorySql as Sql;
use App\Helpers\QueryFunctions;
use App\Http\Repository\RepositorySql;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Debug_Structure as st;
use App\Models\Ambiente;
use App\Models\Categoria;

/**
 * Class InventarioController
 * @package App\Http\Controllers
 */
class InventarioController extends Controller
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
            $acceso = $this->queryFunctions->getValidarAccesoFormulario($id_rol->id_rol, '6300');
            if ($acceso === 0) return redirect()->route('home')->with('info', 'ACCESO DENEGADO: Su perfil no tiene acceso para este recurso.');
        }
        /*********************************************************************************/
        
        $class = Inventario::class;
        $table = 'inventarios';
        $userModAtList              = $this->queryFunctions->getUsermodAt($class, $table);
        $inventariosList            = $this->queryFunctions->getInventarios();
        $categoriasList             = $this->queryFunctions->getCategoriaInventario($class, $table);
        $ambienteList               = $this->queryFunctions->getAmbientes();
        $usermod_at                 = isset($_GET['usermod_at']) ? $_GET['usermod_at'] : '';
        $status_at                  = isset($_GET['status_at']) ? $_GET['status_at'] : 'A';
        $id_numero_placa            = isset($_GET['id_numero_placa']) ? $_GET['id_numero_placa'] : '';
        $nombre                     = isset($_GET['nombre']) ? $_GET['nombre'] : '';
        $descripcion                = isset($_GET['descripcion']) ? $_GET['descripcion'] : '';
        $categoria                  = isset($_GET['id_categoria']) ? $_GET['id_categoria'] : '';
        $id_ambiente                = isset($_GET['id_ambiente']) ? $_GET['id_ambiente'] : '';
        // dd($ambiente);

        $inventarios = $class::when($usermod_at, function ($query) use ($usermod_at) {
            return $query->orWhere('usermod_at', $usermod_at);
        })
            ->when($status_at, function ($query) use ($status_at) {
                return $query->orWhere('status_at', $status_at);
            })
            ->when($id_numero_placa, function ($query) use ($id_numero_placa) {
                return $query->orWhere('id_numero_placa', 'LIKE', '%' . $id_numero_placa . '%');
            })
            ->when($nombre, function ($query) use ($nombre) {
                return $query->orWhere('nombre', $nombre);
            })
            ->when($descripcion, function ($query) use ($descripcion) {
                return $query->orWhere('descripcion', 'LIKE', '%' . $descripcion . '%');
            })
            ->when($categoria, function ($query) use ($categoria) {
                return $query->orWhere('id_categoria', $categoria);
            })
            ->when($id_ambiente, function ($query) use ($id_ambiente) {
                return $query->orWhere('id_ambiente', $id_ambiente);
            })

            ->where('status_at', 'A')
            ->paginate();


        return view('inventario.index', compact('inventarios', 'userModAtList', 'inventariosList', 'categoriasList', 'ambienteList'))->with('i', (request()->input('page', 1) - 1) * $inventarios->perPage());
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $titulo = '';
        $inventario = new Inventario();
        // $inventario->id_numero_placa = Sql::getMaxId('inventarios', 'id_numero_placa'); 
        $inventario->usermod_at = Auth::user()->id_usuario;
        $inventario->updated_at = date('Y-m-d h:i:s');
        $inventario->status_at = 'A';
        $ambiente = Ambiente::pluck('nombre', 'id_ambiente');
        $categoria = Categoria::pluck('nombre', 'id_categoria');

        return view('inventario.create', compact('inventario', 'categoria', 'ambiente'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        request()->validate(Inventario::$rules_store);
        $inventario = Inventario::create($request->all());
        return redirect()->route('inventarios.index')->with('success', 'Inventario creado correctamente.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id_numero_placa
     * @return \Illuminate\Http\Response
     */
    public function show($id_numero_placa)
    {
        $inventario = Inventario::where('id_numero_placa', '=', $id_numero_placa)->firstOrFail();
        $categoria = Categoria::pluck('nombre', 'id_categoria');
        $ambientes = Ambiente::pluck('nombre', 'id_ambiente');

        return view('inventario.show', compact('inventario', 'categoria', 'ambientes'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id_numero_placa
     * @return \Illuminate\Http\Response
     */
    public function edit($id_numero_placa)
    {
        $titulo = '';
        $inventario = Inventario::where('id_numero_placa', '=', $id_numero_placa)->firstOrFail();
        $categoria = Categoria::pluck('nombre', 'id_categoria');
        $ambiente = Ambiente::pluck('nombre', 'id_ambiente');

        return view('inventario.edit', compact('inventario', 'categoria', 'ambiente'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  Inventario $inventario
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id_numero_placa)
    {
        request()->validate(Inventario::$rules_edit);
        request()->usermod_at = Auth::user()->id_usuario;
        request()->updated_at = date('Y-m-d h:i:s');

        $datosForm = request()->except(['_token', '_method']);
        Inventario::where('id_numero_placa', '=', $id_numero_placa)->update($datosForm);
        return redirect()->route('inventarios.index')->with('success', 'Inventario actualizado correctamente');
    }

    /**
     * @param int $id_numero_placa
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    public function destroy($id_numero_placa)
    {
        //$inventario = Inventario::where('id_numero_placa', $id_numero_placa)->delete();
        Inventario::where('id_numero_placa', '=', $id_numero_placa)->update(array('status_at' => 'B'));
        return redirect()->route('inventarios.index')->with('success', 'Inventario deleted successfully');
    }

    public function updateStatus()
    {
        $id = isset($_POST['id']) ? $_POST['id'] : '';
        if (!empty($id)) {
            Inventario::where('id_numero_placa', '=', $id)->update(array('status_at' => 'B'));
        }
        return redirect()->route('inventarios.index')->with('success', 'Inventario inactivo correctamente');
    }
}
