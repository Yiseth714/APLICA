<?php

namespace App\Http\Controllers;

use App\Models\Reglamento;
use App\Models\RepositorySql as Sql;
use App\Helpers\QueryFunctions;
use App\Http\Repository\RepositorySql;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Debug_Structure as st;

/**
 * Class ReglamentoController
 * @package App\Http\Controllers
 */
class ReglamentoController extends Controller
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
        $class                  = Reglamento::class;
        $table                  = 'reglamentos';
        $reglamentosList        = $this->queryFunctions->getReglamentos();
        $capitulosList          = $this->queryFunctions->getCapitulosReglamentos($class, $table);
        $articulosList          = $this->queryFunctions->getArticulosReglamentos($class, $table);
        $userModAtList          = $this->queryFunctions->getUsermodAt($class, $table);
        
        $usermod_at             = isset($_GET['usermod_at']) ? $_GET['usermod_at'] : '';
        $status_at              = isset($_GET['status_at']) ? $_GET['status_at'] : 'A';
        $reglamento             = isset($_GET['id_reglamento']) ? $_GET['id_reglamento'] : '';
        $capitulo               = isset($_GET['capitulo']) ? $_GET['capitulo'] : '';
        $articulo               = isset($_GET['articulo']) ? $_GET['articulo'] : '';
        $hora_agenda            = isset($_GET['hora']) ? $_GET['hora'] : '';
        $descripcion            = isset($_GET['descripcion']) ? $_GET['descripcion'] : '';

        $reglamentos = $class::when($usermod_at, function ($query) use ($usermod_at) {
            return $query->orWhere('usermod_at', $usermod_at);
        })
            ->when($status_at, function ($query) use ($status_at) {
                return $query->orWhere('status_at', $status_at);
            })
            ->when($reglamento, function ($query) use ($reglamento) {
                return $query->orWhere('id_reglamento', $reglamento);
            })
            ->when($capitulo, function ($query) use ($capitulo) {
                return $query->orWhere('capitulo', $capitulo);
            })
            ->when($articulo, function ($query) use ($articulo) {
                return $query->orWhere('articulo', $articulo);
            })
            ->when($descripcion, function ($query) use ($descripcion) {
                return $query->orWhere('descripcion', 'LIKE', '%' . $descripcion . '%');
            })

            ->where('status_at', 'A')
            ->paginate();

        return view('reglamento.index', compact('reglamentos', 'userModAtList', 'articulosList', 'capitulosList', 'reglamentosList'))
            ->with('i', (request()->input('page', 1) - 1) * $reglamentos->perPage());
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $titulo = '';
        $reglamento = new Reglamento();
        $reglamento->id_reglamento = Sql::getMaxId('reglamentos', 'id_reglamento');
        $reglamento->usermod_at = Auth::user()->id_usuario;
        $reglamento->updated_at = date('Y-m-d h:i:s');
        $reglamento->status_at = 'A';

        return view('reglamento.create', compact('reglamento'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        request()->validate(Reglamento::$rules);

        $reglamento = Reglamento::create($request->all());

        return redirect()->route('reglamentos.index')
            ->with('success', 'Reglamento creado correctamente.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id_reglamento)
    {
        // st::rlog($id_reglamento);
        $reglamento = Reglamento::where('id_reglamento', '=', $id_reglamento)->firstOrFail();

        return view('reglamento.show', compact('reglamento'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id_reglamento)
    {
        $titulo = '';
        $reglamento = Reglamento::where('id_reglamento', '=', $id_reglamento)->firstOrFail();

        return view('reglamento.edit', compact('reglamento'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  Reglamento $reglamento
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id_reglamento)
    {
        request()->validate(Reglamento::$rules);
        request()->usermod_at = Auth::user()->id_usuario;
        request()->updated_at = date('Y-m-d h:i:s');

        $datosForm = request()->except(['_token', '_method']);
        Reglamento::where('id_reglamento', '=', $id_reglamento)->update($datosForm);

        return redirect()->route('reglamentos.index')
            ->with('success', 'Reglamento actualizado correctamente');
    }

    /**
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    public function destroy($id_reglamento)
    {
        Reglamento::where('id_reglamento', '=', $id_reglamento)->update(array('status_at' => 'B'));
        return redirect()->route('reglamentos.index')->with('success', 'Area deleted successfully');
    }

    public function updateStatus()
    {
        $id = isset($_POST['id']) ? $_POST['id'] : '';
        if (!empty($id)) {
            Reglamento::where('id_reglamento', '=', $id)->update(array('status_at' => 'B'));
        }
        return redirect()->route('reglamentos.index')->with('success', 'Reglamento dado de baja correctamente');
    }
}
