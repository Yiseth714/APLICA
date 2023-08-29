<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\RepositorySql as Sql;
use App\Helpers\QueryFunctions;
use App\Http\Repository\RepositorySql;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Debug_Structure as st;


/**
 * Class CategoriaController
 * @package App\Http\Controllers
 */
class CategoriaController extends Controller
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
        $class = Categoria::class;
        $table = 'categorias';
        $userModAtList = $this->queryFunctions->getUsermodAt($class, $table);

        $categoriasList      = $this->queryFunctions->getCategorias();
        $usermod_at     = isset($_GET['usermod_at']) ? $_GET['usermod_at'] : '';
        $status_at      = isset($_GET['status_at']) ? $_GET['status_at'] : 'A';
        $id_categoria   = isset($_GET['id_categoria']) ? $_GET['id_categoria'] : '';
        $categoria      = isset($_GET['nombre']) ? $_GET['nombre'] : '';

        $categorias = $class::when($usermod_at, function ($query) use ($usermod_at) {
            return $query->orWhere('usermod_at', $usermod_at);
        })
            ->when($status_at, function ($query) use ($status_at) {
                return $query->orWhere('status_at', $status_at);
            })
            ->when($categoria, function ($query) use ($categoria) {
                return $query->orWhere('nombre', $categoria);
            })

            ->where('status_at', 'A')
            ->paginate();


        return view('categoria.index', compact('categoria', 'categorias', 'userModAtList', 'categoriasList'))->with('i', (request()->input('page', 1) - 1) * $categorias->perPage());
    }

     /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $titulo = '';
        $categoria = new Categoria();
        $categoria->id_categoria = Sql::getMaxId('categorias', 'id_categoria'); 
        $categoria->usermod_at = Auth::user()->id_usuario;
        $categoria->updated_at = date('Y-m-d h:i:s');
        $categoria->status_at = 'A';
        // st::rlog($maxId);
        return view('categoria.create', compact('categoria'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        request()->validate(Categoria::$rules);
        $categoria = categoria::create($request->all());
        return redirect()->route('categorias.index')->with('success', 'Categoria creada correctamente.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id_categoria
     * @return \Illuminate\Http\Response
     */
    public function show($id_categoria)
    {
        // st::rlog($id_categoria);
        $categoria = Categoria::where('id_categoria', '=', $id_categoria)->firstOrFail();
        return view('categoria.show', compact('categoria'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id_area
     * @return \Illuminate\Http\Response
     */
    public function edit($id_categoria)
    {
        $titulo = '';
        $categoria = Categoria::where('id_categoria', '=', $id_categoria)->firstOrFail();
        return view('categoria.edit', compact('categoria'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  Categoria $categoria
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id_categoria)
    {
        request()->validate(Categoria::$rules);
        request()->usermod_at = Auth::user()->id_usuario;
        request()->updated_at = date('Y-m-d h:i:s');

        $datosForm = request()->except(['_token','_method']);
        Categoria::where('id_categoria', '=', $id_categoria)->update($datosForm);
        return redirect()->route('categorias.index')->with('success', 'Categoria actualizada correctamente');
    }

    /**
     * @param int $id_categoria
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    public function destroy($id_categoria)
    {
        //$categoria = Categoria::where('id_categoria', $id_categoria)->delete();
        Categoria::where('id_categoria', '=', $id_categoria)->update(array('status_at' => 'B'));
        return redirect()->route('categorias.index')->with('success', 'Categoria deleted successfully');
    }

    public function updateStatus(){
        $id = isset($_POST['id']) ? $_POST['id'] : '';
        if (!empty($id)) {
            Categoria::where('id_categoria', '=', $id)->update(array('status_at' => 'B'));
        }
        return redirect()->route('categorias.index')->with('success', 'Categoria inactiva correctamente');

    }

}
