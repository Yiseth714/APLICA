<?php

namespace App\Http\Controllers;

use App\Helpers\QueryFunctions;
use App\Models\Motivocitacione;
use App\Models\Usuario;
use Illuminate\Http\Request;

/**
 * Class MotivocitacioneController
 * @package App\Http\Controllers
 */
class MotivocitacioneController extends Controller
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
        $class                 = Motivocitacione::class;
        $table                 = 'motivocitaciones';
        $userModAtList         = $this->queryFunctions->getUsermodAt($class, $table);
        $motivoCitacionesList  = $this->queryFunctions->getMotivoCitaciones();
        
        $usermod_at     = isset($_GET['usermod_at']) ? $_GET['usermod_at'] : '';
        $status_at      = isset($_GET['status_at']) ? $_GET['status_at'] : 'A';
        // $programa       = isset($_GET['nombre']) ? $_GET['nombre'] : '';
        // $id_area        = isset($_GET['id_area']) ? $_GET['id_area'] : '';
        // $descripcion    = isset($_GET['descripcion']) ? $_GET['descripcion'] : '';
        $solicitante    = isset($_GET['solicitante']) ? $_GET['solicitante'] : '';
       

        $usuarios = Usuario::where('id_rol', '=', '3')
            ->get();

        $motivocitaciones = $class::when($usermod_at, function ($query) use ($usermod_at) {
            return $query->orWhere('usermod_at', $usermod_at);
        })
            ->when($status_at, function ($query) use ($status_at) {
                return $query->orWhere('status_at', $status_at);
            })
            ->when($solicitante, function ($query, $solicitante) {
                return $query->orWhere('solicitante', $solicitante);
            })
            // ->when($programa, function ($query) use ($programa) {
            //     return $query->orWhere('nombre', $programa);
            // })
            // ->when($id_area, function ($query) use ($id_area) {
            //     return $query->orWhere('id_area', $id_area);
            // })
            // ->when($descripcion, function ($query) use ($descripcion) {
            //     return $query->orWhere('descripcion', 'LIKE', '%' . $descripcion . '%');
            // })
            /* ->when($id_permiso, function ($query) use ($id_permiso) {
            return $query->orWhere('id_permiso', $id_permiso);
        }) */
            ->where('status_at', 'A')
            ->paginate();

        return view('motivocitacione.index', compact('motivocitaciones', 'motivoCitacionesList', 'usuarios', 'userModAtList'))
            ->with('i', (request()->input('page', 1) - 1) * $motivocitaciones->perPage());
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $motivocitacione = new Motivocitacione();
        $usuarios = Usuario::whereIn('id_rol', [3])
        ->pluck('nombre', 'id_usuario')
        ->map(function ($nombre, $id_usuario) {
            $apellido = Usuario::where('id_usuario', $id_usuario)->value('apellido');
            return $id_usuario . ' - ' . $nombre . ' ' . $apellido;
        });
        // HACER LO MISMO CON EL CREATE DE PROGRAMA

        return view('motivocitacione.create', compact('motivocitacione', 'usuarios'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        request()->validate(Motivocitacione::$rules);

        $motivocitacione = Motivocitacione::create($request->all());

        return redirect()->route('motivocitaciones.index')
            ->with('success', 'Motivocitacione created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $motivocitacione = Motivocitacione::find($id);

        return view('motivocitacione.show', compact('motivocitacione'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $motivocitacione = Motivocitacione::find($id);

        return view('motivocitacione.edit', compact('motivocitacione'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  Motivocitacione $motivocitacione
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Motivocitacione $motivocitacione)
    {
        request()->validate(Motivocitacione::$rules);

        $motivocitacione->update($request->all());

        return redirect()->route('motivocitaciones.index')
            ->with('success', 'Motivocitacione updated successfully');
    }

    /**
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    public function destroy($id)
    {
        $motivocitacione = Motivocitacione::find($id)->delete();

        return redirect()->route('motivocitaciones.index')
            ->with('success', 'Motivocitacione deleted successfully');
    }
}
