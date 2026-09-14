<?php

namespace App\Http\Controllers;

use App\Models\Fichaacademica;
use App\Models\Practica;
use App\Models\User;
use App\Models\Programa;
use App\Models\Area;
use App\Models\Usuario;
use App\Models\RepositorySql as Sql;
use App\Helpers\QueryFunctions;
use App\Http\Repository\RepositorySql;
use App\Models\DetallePractica;
use App\Models\Grupo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Class PracticaController
 * @package App\Http\Controllers
 */
class PracticaController extends Controller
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
        
        $acceso = $this->queryFunctions->getValidarAccesoModulo($id_rol->id_rol, '4000');
        if ($acceso === 0) return redirect()->route('home')->with('info', 'ACCESO DENEGADO: Su perfil no tiene permisos de accceso para este módulo.');
        
        else{
            $acceso = $this->queryFunctions->getValidarAccesoFormulario($id_rol->id_rol, '4100');
            if ($acceso === 0) return redirect()->route('home')->with('info', 'ACCESO DENEGADO: Su perfil no tiene acceso para este recurso.');
        }
        /*********************************************************************************/

        $class                  = Practica::class;
        $table                  = 'practicas';
        $userModAtList          = $this->queryFunctions->getUsermodAt($class, $table);
        $fichasAcademicasList   = $this->queryFunctions->getFichas();
        $responsableList        = $this->queryFunctions->getUsuariosPracticas();


        $usermod_at      = isset($_GET['usermod_at']) ? $_GET['usermod_at'] : '';
        $status_at       = isset($_GET['status_at']) ? $_GET['status_at'] : 'A';
        $ficha           = isset($_GET['id_ficha_academica']) ? $_GET['id_ficha_academica'] : '';
        $responsable     = isset($_GET['responsable']) ? $_GET['responsable'] : '';
        $lider           = isset($_GET['lider']) ? $_GET['lider'] : '';
        // $coordinador  = isset($_GET['coordinador']) ? $_GET['coordinador'] : '';
        /*  $status_at   = !empty($status_at) ? $status_at : 'A'; */

        $practicas = $class::when($usermod_at, function ($query) use ($usermod_at) {
            return $query->orWhere('usermod_at', $usermod_at);
        })
            ->when($status_at, function ($query) use ($status_at) {
                return $query->orWhere('status_at', $status_at);
            })
            ->when($ficha, function ($query) use ($ficha) {
                return $query->orWhere('id_ficha_academica', $ficha);
            })
            ->when($responsable, function ($query) use ($responsable) {
                return $query->orWhere('responsable', $responsable);
            })

            ->where('practicas.status_at', 'A')
            ->paginate();

        return view('practica.index', compact('practicas', 'fichasAcademicasList', 'userModAtList', 'responsableList'))
            ->with('i', (request()->input('page', 1) - 1) * $practicas->perPage());
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $titulo = '';
        $practica = new Practica();
        $practica->usermod_at = Auth::user()->usermod_at;
        $practica->id_practica = Sql::getMaxId('practicas', 'id_practica');
        $practica->status_at = 'A';
        $practica->updated_at = now();
        $usuarios = Usuario::whereIn('id_rol', [3])
            ->pluck('nombre', 'id_usuario')
            ->map(function ($nombre, $id_usuario) {
                $apellido = Usuario::where('id_usuario', $id_usuario)->value('apellido');
                return $id_usuario . ' - ' . $nombre . ' ' . $apellido;
            });
        $lideres = Usuario::whereIn('id_rol', [3])
            ->pluck('nombre', 'id_usuario')
            ->map(function ($nombre, $id_usuario) {
                $apellido = Usuario::where('id_usuario', $id_usuario)->value('apellido');
                return $id_usuario . ' - ' . $nombre . ' ' . $apellido;
            });
        $fichasAcademicas = Fichaacademica::pluck("id_ficha_academica");
        $lideresActuales = [];

        return view('practica.create', compact('usuarios', 'lideres', 'fichasAcademicas', 'practica', 'lideresActuales'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // Valida los datos de la práctica
        request()->validate(Practica::$rules);

        $lideresSeleccionados = $request->input('lideres', []);
        $request->merge(['lider' => $lideresSeleccionados[0] ?? null]);

        // Verifica si la ficha académica ya existe en la base de datos
        $fichaExistente = Practica::where('id_practica', $request->id_practica)->first();
        if ($fichaExistente) {
            // La ficha ya existe, puedes manejar el error o redireccionar con un mensaje
            return redirect()->route('practicas.create')->with('danger', 'No se pudo crear la practica.');
        } else {
            // La ficha no existe, puedes crear la práctica (su lider principal es el primero seleccionado)
            $practica = Practica::create($request->all());
            $this->sincronizarLideresPractica($practica->id_practica, $lideresSeleccionados);
            // Traemos los usuarios de la ficha academica creada 
            $usermod_at = Auth::user()->usermod_at;
            $usuariosDeLaPractica = Grupo::where('id_ficha_academica', '=', $request->id_ficha_academica)->pluck('id_usuario');
            $idDetallePractica = DB::table('detalle_practicas')->max('id_detalle_practica');
            foreach ($usuariosDeLaPractica as $idUsuario) {
                $idDetallePractica++;
                DetallePractica::create([
                    'id_detalle_practica' => $idDetallePractica,
                    'id_practica' => $request->id_practica,
                    'id_usuario' => $idUsuario,
                    'lider' => $lideresSeleccionados[0] ?? null,
                    'usermod_at' => $usermod_at,
                    'status_at' => 'A'
                ]);
                // Cada aprendiz hereda los lideres de la practica
                $this->sincronizarLideresDetalle($idDetallePractica, $lideresSeleccionados);
            }
            return redirect()->route('practicas.index')->with('success', 'Práctica creada exitosamente.');
        }
    }


    /**
     * Display the specified resource.
     *
     * @param  int $id_practica
     * @return \Illuminate\Http\Response
     */
    public function show($id_practica)
    {

        $practica = Practica::where('id_practica', '=', $id_practica)->firstOrFail();
        return view('practica.show', compact('practica'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id_practica
     * @return \Illuminate\Http\Response
     */
    public function edit($id_practica)
    {
        $titulo = '';
        $usuarios = Usuario::where('id_rol', 3)->selectRaw("CONCAT(id_usuario, ' - ', ' ', nombre, ' ', apellido) AS nombre_completo, id_usuario")
            ->pluck('nombre_completo', 'id_usuario');
        $lideres = Usuario::where('id_rol', 3)->selectRaw("CONCAT(id_usuario, ' - ', ' ', nombre, ' ', apellido) AS nombre_completo, id_usuario")
            ->pluck('nombre_completo', 'id_usuario');
        $fichasAcademicas = Fichaacademica::all()->pluck('id_ficha_academica');
        $practica = Practica::where('id_practica', '=', $id_practica)->firstOrFail();
        $practica->updated_at = now()->format('Y-m-d h:i:s');
        $lideresActuales = $practica->lideres()->pluck('usuarios.id_usuario')->toArray();
        return view('practica.edit', compact('practica', 'fichasAcademicas', 'usuarios', 'lideres', 'lideresActuales'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  Practica $practica
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id_practica)
    {
        request()->validate(Practica::$rules);
        request()->usermod_at = Auth::user()->id_usuario;
        request()->updated_at = date('Y-m-d h:i:s');

        $lideresSeleccionados = $request->input('lideres', []);
        $datosForm = $request->except(['_token', '_method', 'lideres']);
        $datosForm['lider'] = $lideresSeleccionados[0] ?? null;
        Practica::where('id_practica', '=', $id_practica)->update($datosForm);
        $this->sincronizarLideresPractica($id_practica, $lideresSeleccionados);
        // Actualiza el lider principal de cada aprendiz sin tocar sus lideres asignados manualmente
        DetallePractica::where('id_practica', $id_practica)->update(['lider' => $datosForm['lider']]);
        return redirect()->route('practica.index')->with('success', 'Práctica actualizada correctamente');
    }

    /**
     * @param int $id_practica
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */

    public function updateStatus()
    {
        $id = isset($_POST['id']) ? $_POST['id'] : '';

        if (!empty($id)) {
            Practica::where('id_practica', '=', $id)->update(array('status_at' => 'B'));
        }
        return redirect()->route('practica.index')->with('success', 'Práctica inactiva correctamente');
    }

    public function destroy($id_practica)
    {
        $practica = Practica::where('id_practica', '=', $id_practica)->delete();
        return redirect()->route('practicas.index')
            ->with('success', 'Practica deleted successfully');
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

    /**
     * Reemplaza los lideres de una practica en la tabla pivot practica_lideres.
     */
    private function sincronizarLideresPractica($id_practica, array $lideres)
    {
        DB::table('practica_lideres')->where('id_practica', $id_practica)->delete();
        foreach ($lideres as $id_usuario) {
            DB::table('practica_lideres')->insert([
                'id_practica' => $id_practica,
                'id_usuario' => $id_usuario,
                'status_at' => 'A',
            ]);
        }
    }

    /**
     * Reemplaza los lideres de un aprendiz en la tabla pivot detalle_practica_lideres.
     */
    private function sincronizarLideresDetalle($id_detalle_practica, array $lideres)
    {
        DB::table('detalle_practica_lideres')->where('id_detalle_practica', $id_detalle_practica)->delete();
        foreach ($lideres as $id_usuario) {
            DB::table('detalle_practica_lideres')->insert([
                'id_detalle_practica' => $id_detalle_practica,
                'id_usuario' => $id_usuario,
                'status_at' => 'A',
            ]);
        }
    }
}
