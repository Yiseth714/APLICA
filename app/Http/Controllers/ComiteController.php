<?php

namespace App\Http\Controllers;

use App\Models\Comite;
use App\Models\RepositorySql as Sql;
use App\Helpers\QueryFunctions;
use App\Http\Repository\RepositorySql;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Debug_Structure as st;
use App\Models\Estadocomite;
use App\Models\Motivocitacione;
use App\Models\Tipodecisione;

/**
 * Class ComiteController
 * @package App\Http\Controllers
 */
class ComiteController extends Controller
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
        $class = Comite::class;
        $table = 'comites';
        $comitesList            = $this->queryFunctions->getAgendas();
        $finicioList            = $this->queryFunctions->getFechaInicioComites($class, $table);
        $ffinList               = $this->queryFunctions->getFechaFinComites($class, $table);
        $descargosList          = $this->queryFunctions->getDescargosComites($class, $table);
        $idTipoDecisionesList   = $this->queryFunctions->getIdTipoDecisionComites($class, $table);
        $decisionList           = $this->queryFunctions->getDecisionComites($class, $table);
        $apelacionList          = $this->queryFunctions->getApelacionComites($class, $table);
        $idEstadoList           = $this->queryFunctions->getIdEstadoComites($class, $table);
        $idMotivoCitacionList   = $this->queryFunctions->getIdMotivoCitacionComites($class, $table);
        $userModAtList          = $this->queryFunctions->getUsermodAt($class, $table);

        $usermod_at             = isset($_GET['usermod_at']) ? $_GET['usermod_at'] : '';
        $status_at              = isset($_GET['status_at']) ? $_GET['status_at'] : 'A';
        $comite                 = isset($_GET['id_comite']) ? $_GET['id_comite'] : '';
        $finicio                = isset($_GET['finicio']) ? $_GET['finicio'] : '';
        $ffin                   = isset($_GET['ffin']) ? $_GET['ffin'] : '';
        $descargos              = isset($_GET['descargos']) ? $_GET['descargos'] : '';
        $id_tipo_decision       = isset($_GET['id_tipo_decision']) ? $_GET['id_tipo_decision'] : '';
        $decision               = isset($_GET['decision']) ? $_GET['decision'] : '';
        $apelacion              = isset($_GET['apelacion']) ? $_GET['apelacion'] : '';
        $id_estado_comite       = isset($_GET['id_estado_comite']) ? $_GET['id_estado_comite'] : '';
        $id_motivo_citacion     = isset($_GET['id_motivo_citacion']) ? $_GET['id_motivo_citacion'] : '';

        $comites = $class::when($usermod_at, function ($query) use ($usermod_at) {
            return $query->orWhere('usermod_at', $usermod_at);
        })
            ->when($status_at, function ($query) use ($status_at) {
                return $query->orWhere('status_at', $status_at);
            })
            ->when($comite, function ($query) use ($comite) {
                return $query->orWhere('id_comite', $comite);
            })
            ->when($finicio, function ($query) use ($finicio) {
                return $query->orWhere('finicio', $finicio);
            })
            ->when($ffin, function ($query) use ($ffin) {
                return $query->orWhere('ffin', $ffin);
            })
            ->when($descargos, function ($query) use ($descargos) {
                return $query->orWhere('descargos', $descargos);
            })
            ->when($id_tipo_decision, function ($query) use ($id_tipo_decision) {
                return $query->orWhere('id_tipo_decision', $id_tipo_decision);
            })
            ->when($decision, function ($query) use ($decision) {
                return $query->orWhere('decision', $decision);
            })
            ->when($apelacion, function ($query) use ($apelacion) {
                return $query->orWhere('apelacion', $apelacion);
            })
            ->when($id_estado_comite, function ($query) use ($id_estado_comite) {
                return $query->orWhere('id_estado_comite', $id_estado_comite);
            })
            ->when($id_motivo_citacion, function ($query) use ($id_motivo_citacion) {
                return $query->orWhere('id_motivo_citacion', $id_motivo_citacion);
            })

            ->where('status_at', 'A')
            ->paginate();

        return view('comite.index', compact('comites', 'finicioList', 'comitesList', 'ffinList', 'descargosList', 'userModAtList', 'idTipoDecisionesList', 'decisionList', 'apelacionList', 'idEstadoList', 'idMotivoCitacionList'))
            ->with('i', (request()->input('page', 1) - 1) * $comites->perPage());
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $titulo = '';
        $comite = new Comite();
        $comite->id_comite = Sql::getMaxId('comites', 'id_comite');
        $comite->usermod_at = Auth::user()->id_usuario;
        $comite->updated_at = date('Y-m-d h:i:s');
        $comite->status_at = 'A';
        $tipodecisiones = Tipodecisione::pluck('nombre', 'id_tipo_decision');
        $estadocomites = Estadocomite::pluck('nombre', 'id_estado_comite');
        $motivocitaciones = Motivocitacione::pluck('justificacion', 'id_motivo_citacion');
        return view('comite.create', compact('comite', 'tipodecisiones', 'motivocitaciones', 'estadocomites'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        request()->validate(Comite::$rules);

        $comite = Comite::create($request->all());

        return redirect()->route('comites.index')
            ->with('success', 'Comite created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $comite = Comite::find($id);

        return view('comite.show', compact('comite'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $comite = Comite::find($id);

        return view('comite.edit', compact('comite'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  Comite $comite
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Comite $comite)
    {
        request()->validate(Comite::$rules);

        $comite->update($request->all());

        return redirect()->route('comites.index')
            ->with('success', 'Comite updated successfully');
    }

    /**
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    public function destroy($id)
    {
        $comite = Comite::find($id)->delete();

        return redirect()->route('comites.index')
            ->with('success', 'Comite deleted successfully');
    }
}
