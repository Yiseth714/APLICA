<?php

namespace App\Http\Controllers;

use App\Helpers\QueryFunctions;
use App\Models\RepositorySql as Sql;
use App\Models\Motivocitacione;
use App\Models\Parte;
use App\Models\Usuario;
use Illuminate\Database\PDO\SqlServerDriver;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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
        $class                  = Motivocitacione::class;
        $table                  = 'motivocitaciones';
        $userModAtList          = $this->queryFunctions->getUsermodAt($class, $table);
        $idMotivoCitacionList   = $this->queryFunctions->getIdMotivoCitacionComites($class, $table);
        $motivoCitacionesList   = $this->queryFunctions->getMotivoSolicitud($class, $table);
        $usermod_at             = isset($_GET['usermod_at']) ? $_GET['usermod_at'] : '';
        $status_at              = isset($_GET['status_at']) ? $_GET['status_at'] : 'A';
        $esFalta                = isset($_GET['es_falta']) ? $_GET['es_falta'] : '';
        $prioridad              = isset($_GET['prioridad']) ? $_GET['prioridad'] : '';
        $id_motivo_citacion     = isset($_GET['id_motivo_citacion']) ? $_GET['id_motivo_citacion'] : 'A';

        $motivocitaciones = Motivocitacione::selectRaw("CONCAT(id_motivo_citacion, ' - ', ' ', solicitante, ' - ', usuarios.nombre, ' ', usuarios.apellido) AS solicitante_nombre, id_motivo_citacion")
            ->join('usuarios', 'motivocitaciones.solicitante', '=', 'usuarios.id_usuario')
            ->where('motivocitaciones.status_at', 'A')
            ->pluck('solicitante_nombre', 'id_motivo_citacion');

        $usuario = Usuario::selectRaw("CONCAT(nombre, ' ', apellido) AS nombre_completo")
            ->pluck('nombre_completo');

        $motivocitaciones = $class::when($usermod_at, function ($query) use ($usermod_at) {
            return $query->orWhere('usermod_at', $usermod_at);
        })
            ->when($status_at, function ($query) use ($status_at) {
                return $query->orWhere('status_at', $status_at);
            })
            ->when($id_motivo_citacion, function ($query) use ($id_motivo_citacion) {
                return $query->orWhere('id_motivo_citacion', $id_motivo_citacion);
            })
            ->when($esFalta, function ($query) use ($esFalta) {
                return $query->orWhere('es_falta', $esFalta);
            })
            ->when($prioridad, function ($query) use ($prioridad) {
                return $query->orWhere('prioridad', $prioridad);
            })
            /* ->when($id_permiso, function ($query) use ($id_permiso) {
            return $query->orWhere('id_permiso', $id_permiso);
        }) */
            ->where('status_at', 'A')
            ->paginate();

        return view('motivocitacione.index', compact('motivocitaciones', 'idMotivoCitacionList', 'userModAtList', 'motivoCitacionesList'))
            ->with('i', (request()->input('page', 1) - 1) * $motivocitaciones->perPage());
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $titulo = '';
        $partes = [];
        $motivocitacione = new Motivocitacione();
        $motivocitacione->id_motivo_citacion = Sql::getMaxId('motivocitaciones', 'id_motivo_citacion');
        $motivocitacione->usermod_at = Auth::user()->id_usuario;
        $motivocitacione->updated_at = date('Y-m-d h:i:s');
        $motivocitacione->status_at = 'A';

        $solicitantes = Usuario::where('id_rol', 3) // ID del rol de instructor
            ->selectRaw("CONCAT(id_usuario, ' - ', ' ', nombre, ' ', apellido) AS nombre_completo, id_usuario")
            ->pluck('nombre_completo', 'id_usuario');
        $usuarios = Sql::getUserSolicitud($motivocitacione->id_motivo_citacion);

        return view('motivocitacione.create', compact('partes', 'motivocitacione', 'solicitantes'));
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

        $datos = $request->input('id_datos_usuario');

        if ($datos !== null) {
            
            foreach ($datos as $usuario) {
                $parte = new Parte();
                $parte->id_parte = Sql::getMaxId('partes', 'id_parte');
                $parte->usermod_at = Auth::user()->id_usuario;
                $parte->status_at = 'A';
                $parte->id_usuario = $usuario;
                $parte->id_motivo_citacion = $motivocitacione->id_motivo_citacion;
                $parte->save();
            }
        }

        return redirect()->route('motivocitaciones.index')
            ->with('success', 'Solicitud creada correctamente.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id_motivo_citacion)
    {
        $motivocitacione = Motivocitacione::where('id_motivo_citacion', '=', $id_motivo_citacion)->firstOrFail();
        $solicitantes = Usuario::where('id_rol', 3) // ID del rol de instructor
            ->selectRaw("CONCAT(id_usuario, ' - ', ' ', nombre, ' ', apellido) AS nombre_completo, id_usuario")
            ->pluck('nombre_completo', 'id_usuario');

        $partes = Parte::where('partes.id_motivo_citacion', $id_motivo_citacion)
            ->where('partes.status_at', 'A')
            ->join('usuarios', 'partes.id_usuario', '=', 'usuarios.id_usuario')
            ->select('partes.id_usuario', 'usuarios.nombre', 'usuarios.apellido', 'partes.status_at')
            ->get();


        return view('motivocitacione.show', compact('motivocitacione', 'solicitantes', 'partes'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id_motivo_citacion)
    {
        $titulo = '';
        $motivocitacione = Motivocitacione::where('id_motivo_citacion', '=', $id_motivo_citacion)->firstOrFail();
        $solicitantes = Usuario::where('id_rol', 3) // ID del rol de instructor
            ->selectRaw("CONCAT(id_usuario, ' - ', ' ', nombre, ' ', apellido) AS nombre_completo, id_usuario")
            ->pluck('nombre_completo', 'id_usuario');
        $partes = Parte::where('partes.id_motivo_citacion', $id_motivo_citacion)
            ->where('partes.status_at', 'A')
            ->join('usuarios', 'partes.id_usuario', '=', 'usuarios.id_usuario')
            ->select('partes.id_usuario', 'usuarios.nombre', 'usuarios.apellido', 'partes.status_at')
            ->get();

        return view('motivocitacione.edit', compact('motivocitacione', 'solicitantes', 'partes'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  Motivocitacione $motivocitacione
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id_motivo_citacion)
    {
        request()->validate(Motivocitacione::$rules);
        request()->usermod_at = Auth::user()->id_usuario;
        request()->updated_at = date('Y-m-d h:i:s');

        $datosForm = request()->except(['_token', '_method', 'id_datos_usuario', 'status_at_usuarios']);
        Motivocitacione::where('id_motivo_citacion', '=', $id_motivo_citacion)->update($datosForm);

        $datos = $request->input('id_datos_usuario');
        $status_ats = $request->input('status_at_usuarios');

        if ($datos !== null) {
            foreach ($datos as $index => $usuario) {
                // Obtener el valor de status_at correspondiente al usuario actual
                $status_at = $status_ats[$index];

                // Verifica si ya existe un registro con el mismo comite_id y user_id
                $existingParte = Parte::where('id_motivo_citacion', $id_motivo_citacion)
                    ->where('id_usuario', $usuario)
                    ->first();

                if (!$existingParte) {
                    // Si no existe, crea un nuevo registro
                    $parte = new Parte();
                    $parte->id_parte = Sql::getMaxId('partes', 'id_parte');
                    $parte->usermod_at = Auth::user()->id_usuario;
                    $parte->status_at = $status_at; // Asigna el valor de status_at correspondiente
                    $parte->id_usuario = $usuario;
                    $parte->id_motivo_citacion = $id_motivo_citacion;
                    $parte->save();
                } elseif ($existingParte->status_at === 'B') {
                    // Si el estado actual es "B", actualiza el estado del registro existente a "A"
                    $existingParte->status_at = 'A'; // Cambiar a "A" en lugar de "$status_at"
                    $existingParte->save();
                } else {
                    $existingParte->status_at = $status_at; // Cambiar a "A" en lugar de "$status_at"
                    $existingParte->save();
                }
            }
        }

        return redirect()->route('motivocitaciones.index')
            ->with('success', 'Solcitud actualizada correctamente');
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

    public function updateStatus()
    {
        $id = isset($_POST['id']) ? $_POST['id'] : '';
        if (!empty($id)) {
            Motivocitacione::where('id_motivo_citacion', '=', $id)->update(array('status_at' => 'B'));
        }
        return redirect()->route('motivocitaciones.index')->with('success', 'Solicitud inactiva correctamente');
    }

    public function getUsuariosSelect2(Request $request)
    {
        $search = $request->input('q');
        $data = Usuario::where('id_usuario', 'LIKE', '%' . $search . '%')

            ->when($search, function ($query) use ($search) {
                return $query->orWhere('nombre', 'LIKE', '%' . $search . '%');
            })
            ->when($search, function ($query) use ($search) {
                return $query->orWhere('apellido', 'LIKE', '%' . $search . '%');
            })

            ->paginate(20);

        // $data = Usuario::where('nombre', 'LIKE', '%' . $search . '%')->get();

        $results = [];
        foreach ($data as $item) {
            $results[] = ['id' => $item->id_usuario, 'text' =>  '( ' . $item->id_usuario . ' ) - ' . $item->nombre . ' ' . $item->apellido]; // Replace 'name' with the actual attribute you want to display in the dropdown
        }

        return response()->json($results);
    }

    public function getUsuarioSelect2(Request $request)
    {
        $id = $request->input('id');
        $item = Usuario::find($id);

        if ($item) {
            return response()->json(['id' => $item->id_usuario, 'text' =>  '( ' . $item->id_usuario . ' ) - ' . $item->nombre . ' ' . $item->apellido]); // Replace 'name' with the actual attribute you want to display in the dropdown
        }

        return response()->json(null);
    }

    public function getPartesSelect2(Request $request)
    {
        $search = $request->input('q');
        $data = Usuario::where('id_rol', 3) // Agregar el filtro por id_rol
            ->where(function ($query) use ($search) {
                $query->where('id_usuario', 'LIKE', '%' . $search . '%')
                    ->orWhere('nombre', 'LIKE', '%' . $search . '%')
                    ->orWhere('apellido', 'LIKE', '%' . $search . '%');
            })
            ->paginate(20);

        $results = [];
        foreach ($data as $item) {
            $results[] = ['id' => $item->id_usuario, 'text' => '( ' . $item->id_usuario . ' ) - ' . $item->nombre . ' ' . $item->apellido];
        }

        return response()->json($results);
    }

    public function getParteSelect2(Request $request)
    {
        $id = $request->input('id');
        $item = Usuario::where('id_rol', 3) // Agregar el filtro por id_rol
            ->find($id);

        if ($item) {
            return response()->json(['id' => $item->id_usuario, 'text' =>  '( ' . $item->id_usuario . ' ) - ' . $item->nombre . ' ' . $item->apellido]); // Replace 'name' with the actual attribute you want to display in the dropdown
        }

        return response()->json(null);
    }
}
