<?php

namespace App\Http\Controllers;

use App\Models\DetallePractica;
use App\Models\Practica;
use App\Models\Grupo;
use App\Models\Fichaacademica;
use App\Models\User;
use App\Models\Programa;
use App\Models\Area;
use App\Models\Usuario;
use App\Models\RepositorySql as Sql;
use App\Helpers\QueryFunctions;
use App\Http\Repository\RepositorySql;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;



/**
 * Class DetallePracticaController
 * @package App\Http\Controllers
 */
class DetallePracticaController extends Controller
{
    public $queryFunctions;

    public function __construct()
    {
        $this->queryFunctions = new QueryFunctions();
    }

    /**
     * Display the specified resource.AAA
     *
     * @param  int $id_practica
     * @return \Illuminate\Http\Response
     */
   
    public function index()
    {

        $class = DetallePractica::class;
        $table = 'detalle_practicas';
        $userModAtList          = $this->queryFunctions->getUsermodAt($class, $table);
        $alternativasList       = $this->queryFunctions->getAlternativas($class, $table);

$usermod_at             = isset($_GET['usermod_at']) ? $_GET['usermod_at'] : '';
        $status_at              = isset($_GET['status_at']) ? $_GET['status_at'] : '';
        $usuario                = isset($_GET['id_usuario']) ? $_GET['id_usuario'] : '';
        $lider                  = isset($_GET['lider']) ? $_GET['lider'] : '';
        $alternativa            = isset($_GET['id_tipo_practica']) ? $_GET['id_tipo_practica'] : '';
        $empresa                = isset($_GET['empresa']) ? $_GET['empresa'] : '';

        $detallePracticas = $class::query()
            ->whereIn('detalle_practicas.id_detalle_practica', function ($query) use ($status_at) {
                $query->selectRaw('MAX(id_detalle_practica)')
                    ->from('detalle_practicas')
                    ->when($status_at, function ($q) use ($status_at) {
                        return $q->where('status_at', $status_at);
                    }, function ($q) {
                        return $q->where('status_at', 'A');
                    })
                    ->groupBy('id_usuario', 'id_practica');
            })
            ->when($status_at, function ($query) use ($status_at) {
                return $query->where('detalle_practicas.status_at', $status_at);
            }, function ($query) {
                return $query->where('detalle_practicas.status_at', 'A');
            })
            ->when($usermod_at, function ($query) use ($usermod_at) {
                return $query->where('usermod_at', $usermod_at);
            })
            ->when($usuario, function ($query) use ($usuario) {
                return $query->where('detalle_practicas.id_usuario', 'LIKE', '%' . $usuario . '%');
            })
            ->when($lider, function ($query) use ($lider) {
                return $query->where('detalle_practicas.lider', 'LIKE', '%' . $lider . '%');
            })
            ->when($alternativa, function ($query) use ($alternativa) {
                return $query->where('detalle_practicas.id_tipo_practica', $alternativa);
            })
            ->when($empresa == 'si', function ($query) {
                return $query->whereNotNull('detalle_practicas.nit_empresa')->where('detalle_practicas.nit_empresa', '!=', '');
            })
            ->when($empresa == 'no', function ($query) {
                return $query->where(function ($q) {
                    return $q->whereNull('detalle_practicas.nit_empresa')
                        ->orWhere('detalle_practicas.nit_empresa', '');
                });
            })
            ->paginate();

        return view('detalle-practica.index', compact('detallePracticas', 'userModAtList', 'alternativasList'))
            ->with('i', (request()->input('page', 1) - 1) * $detallePracticas->perPage());
    }

    public function detallePracticaPorFicha($id_practica)
    {

        $detallePracticas = DetallePractica::where('id_practica', $id_practica)
            ->where('status_at', 'A')
            ->whereIn('id_detalle_practica', function ($query) {
                $query->selectRaw('MAX(id_detalle_practica)')
                    ->from('detalle_practicas')
                    ->where('status_at', 'A')
                    ->groupBy('id_usuario', 'id_practica');
            })
            ->paginate();

        return view('detalle-practica.index', compact('detallePracticas'))
            ->with('i', (request()->input('page', 1) - 1) * $detallePracticas->perPage());
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $detallePractica = new DetallePractica();
        $detallePractica->usermod_at = Auth::user()->usermod_at;
        $detallePractica->id_detalle_practica = Sql::getMaxId('detalle_practicas', 'id_detalle_practica');
        $detallePractica->status_at = 'A';
        $detallePractica->updated_at = now();
        $idPractica = Practica::where('status_at', 'A')->pluck('id_ficha_academica', 'id_practica');
        $idUsuario = Usuario::pluck('nombre', 'id_usuario');

        $instructores = collect();

        $idTipoPractica = DB::table('tipo_practicas')->pluck('nombre', 'id_tipo_practica');
        $lideresActuales = [];

        return view('detalle-practica.create', compact('detallePractica', 'idPractica', 'idUsuario', 'idTipoPractica', 'instructores', 'lideresActuales'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        request()->validate(DetallePractica::$rules);
        $lideresSeleccionados = $this->filtrarLideresSeleccionados($request->input('lideres', []));
        request()->merge(['lider' => $lideresSeleccionados[0] ?? null]);

        $idPractica = $request->id_practica;
        $yaAsignado = DetallePractica::where('id_usuario', $request->id_usuario)
            ->where('id_practica', $idPractica)
            ->where('status_at', 'A')
            ->exists();

        if ($yaAsignado) {
            return Redirect::route('detallePracticaPorFicha', $idPractica)
                ->with('error', 'Este aprendiz ya tiene una práctica asignada en esta ficha.');
        }

        request()->id_detalle_practica = Sql::getMaxId('detalle_practicas', 'id_detalle_practica');
        $dtpracticas = DetallePractica::create($request->all());
        $this->sincronizarLideresDetalle($dtpracticas->id_detalle_practica, $lideresSeleccionados);
        return redirect()->route('detallePracticaPorFicha', $idPractica)
            ->with('success', 'Asignación exitosa.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id_detalle_practica
     * @return \Illuminate\Http\Response
     */
    public function show($id_detalle_practica)
    {
        $detallePractica = DetallePractica::where('id_detalle_practica', $id_detalle_practica)->firstOrFail();

        return view('detalle-practica.show', compact('detallePractica'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id_detalle_practica
     * @return \Illuminate\Http\Response
     */
    public function edit($id_detalle_practica)
    {

        $detallePractica = DetallePractica::where('id_detalle_practica', '=', $id_detalle_practica)->firstOrFail();
        $detallePractica->usermod_at = Auth::user()->usermod_at;
        $detallePractica->status_at = 'A';
        $detallePractica->updated_at = now();
        $idPractica = Practica::where('status_at', 'A')->pluck('id_ficha_academica', 'id_practica');
        //Tener en cuenta la lectura de usuairos, ya que se hara segun la ficha y no todos los usuarios del sistema 
        $idUsuario = Usuario::pluck('nombre', 'id_usuario');

        $instructores = $this->getLideresDePractica($detallePractica->id_practica);

        $idTipoPractica = DB::table('tipo_practicas')->pluck('nombre', 'id_tipo_practica');
        $lideresActuales = $detallePractica->lideres()->pluck('usuarios.id_usuario')->toArray();
        return view('detalle-practica.edit', compact('detallePractica', 'idPractica', 'idUsuario', 'idTipoPractica', 'instructores', 'lideresActuales'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  DetallePractica $detallePractica
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id_detalle_practica)
    {
        request()->validate(DetallePractica::$rules);
        $lideresSeleccionados = $this->filtrarLideresSeleccionados($request->input('lideres', []));
        $detallePracticaActualizar = $request->except(['_token', '_method', 'lideres']);
        $detallePracticaActualizar['lider'] = $lideresSeleccionados[0] ?? null;

        DetallePractica::where('id_detalle_practica', '=', $id_detalle_practica)->update($detallePracticaActualizar);
        $this->sincronizarLideresDetalle($id_detalle_practica, $lideresSeleccionados);
        $id_practica = $request->id_practica;

        return Redirect::route('detallePracticaPorFicha', $id_practica);
    }

    /**
     * @param int $id_detalle_practica  
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    public function destroy($id_detalle_practica)
    {
        $detalle = DetallePractica::where('id_detalle_practica', '=', $id_detalle_practica)->first();
        if ($detalle) {
            DetallePractica::where('id_detalle_practica', '=', $id_detalle_practica)->delete();
            return redirect()->route('detallePracticaPorFicha', $detalle->id_practica)
                ->with('success', 'Detalles de la practica eliminados correctamente');
        }
        return redirect()->route('detalle-practica.index')
            ->with('success', 'Detalles de la practica eliminados correctamente');
    }

    public function updateStatus()
    {
        $id = isset($_POST['id']) ? $_POST['id'] : '';
        if (!empty($id)) {
            $detalle = DetallePractica::where('id_detalle_practica', '=', $id)->first();
            DetallePractica::where('id_detalle_practica', '=', $id)->update(array('status_at' => 'B'));
            if ($detalle) {
                return redirect()->route('detallePracticaPorFicha', $detalle->id_practica)
                    ->with('success', ' Se inactivo el aprendiz de manera correcta correctamente');
            }
        }
        return redirect()->route('detalle-practica.index')->with('success', ' Se inactivo el aprendiz de manera correcta correctamente');
    }

    /**
     * Reemplaza los lideres de un aprendiz en la tabla pivot detalle_practica_lideres.
     */
    private function sincronizarLideresDetalle($id_detalle_practica, array $lideres)
    {
        DB::table('detalle_practica_lideres')->where('id_detalle_practica', $id_detalle_practica)->delete();
        foreach ($lideres as $id_usuario) {
            if ($id_usuario === null || $id_usuario === '' || trim((string) $id_usuario) === '') {
                continue;
            }
            DB::table('detalle_practica_lideres')->insert([
                'id_detalle_practica' => $id_detalle_practica,
                'id_usuario' => $id_usuario,
                'status_at' => 'A',
            ]);
        }
    }

    private function filtrarLideresSeleccionados($lideres)
    {
        return array_values(array_filter($lideres, function ($id) {
            return $id !== null && $id !== '' && trim((string) $id) !== '';
        }));
    }

    /**
     * Retorna los lideres de seguimiento asignados a una practica/ficha
     * (tabla pivot practica_lideres) con su nombre completo.
     */
    private function getLideresDePractica($id_practica)
    {
        return Practica::where('practicas.id_practica', $id_practica)
            ->where('practicas.status_at', 'A')
            ->join('practica_lideres', 'practica_lideres.id_practica', '=', 'practicas.id_practica')
            ->join('usuarios', 'usuarios.id_usuario', '=', 'practica_lideres.id_usuario')
            ->where('practica_lideres.status_at', 'A')
            ->where('usuarios.status_at', 'A')
            ->selectRaw("CONCAT(usuarios.id_usuario, ' - ', ' ', usuarios.nombre, ' ', usuarios.apellido) AS nombre_completo, usuarios.id_usuario")
            ->orderBy('usuarios.nombre')
            ->pluck('nombre_completo', 'id_usuario');
    }

    public function getLideresSelect2(Request $request)
    {
        $id_practica = $request->input('id_practica');
        $search = $request->input('q');

        $query = Practica::where('practicas.id_practica', $id_practica)
            ->where('practicas.status_at', 'A')
            ->join('practica_lideres', 'practica_lideres.id_practica', '=', 'practicas.id_practica')
            ->join('usuarios', 'usuarios.id_usuario', '=', 'practica_lideres.id_usuario')
            ->where('practica_lideres.status_at', 'A')
            ->where('usuarios.status_at', 'A');

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('usuarios.id_usuario', 'LIKE', '%' . $search . '%')
                    ->orWhere('usuarios.nombre', 'LIKE', '%' . $search . '%')
                    ->orWhere('usuarios.apellido', 'LIKE', '%' . $search . '%');
            });
        }

        $data = $query->get();

        $results = [];
        foreach ($data as $item) {
            $results[] = ['id' => $item->id_usuario, 'text' => '( ' . $item->id_usuario . ' ) - ' . $item->nombre . ' ' . $item->apellido];
        }

        return response()->json($results);
    }

    public function getAprendicesSelect2(Request $request)
    {
        $id_practica = $request->input('id_practica');
        $search = $request->input('q');

        $id_ficha_academica = Practica::where('id_practica', $id_practica)->value('id_ficha_academica');

        $query = Grupo::where('grupos.id_ficha_academica', $id_ficha_academica)
            ->where('grupos.status_at', 'A')
            ->join('usuarios', 'usuarios.id_usuario', '=', 'grupos.id_usuario')
            ->where('usuarios.status_at', 'A');

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('usuarios.id_usuario', 'LIKE', '%' . $search . '%')
                    ->orWhere('usuarios.nombre', 'LIKE', '%' . $search . '%')
                    ->orWhere('usuarios.apellido', 'LIKE', '%' . $search . '%');
            });
        }

        $data = $query->paginate(20);

        $results = [];
        foreach ($data as $item) {
            $results[] = ['id' => $item->id_usuario, 'text' => '( ' . $item->id_usuario . ' ) - ' . $item->nombre . ' ' . $item->apellido];
        }

        return response()->json($results);
    }
}
