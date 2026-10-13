<?php

namespace App\Http\Controllers;

use App\Models\Visita;
use App\Models\DetallePractica;
use App\Models\Usuario;
use App\Models\Documento;
use App\Models\RepositorySql as Sql;
use App\Helpers\QueryFunctions;
use App\Http\Repository\RepositorySql;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Services\DocumentoService;
use League\CommonMark\Node\Block\Document;



/**
 * Class VisitaController
 * @package App\Http\Controllers
 */
class VisitaController extends Controller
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
            $acceso = $this->queryFunctions->getValidarAccesoFormulario($id_rol->id_rol, '4200');
            if ($acceso === 0) return redirect()->route('home')->with('info', 'ACCESO DENEGADO: Su perfil no tiene acceso para este recurso.');
        }
        /*********************************************************************************/
        
        $class = Visita::class;
        $table = 'visitas';
        $userModAtList  = $this->queryFunctions->getUsermodAt($class, $table);
        $usuarioList    = $this->queryFunctions->getUsuarios();
        $visitasList    = $this->queryFunctions->getVisitas();

        $usermod_at     = isset($_GET['usermod_at']) ? $_GET['usermod_at'] : '';
        $status_at      = isset($_GET['status_at']) ? $_GET['status_at'] : 'A';
        $atendido       = isset($_GET['atendido']) ? $_GET['atendido'] : '';

        $visitas = $class::when($usermod_at, function ($query) use ($usermod_at) {
            return $query->orWhere('usermod_at', $usermod_at);
        })
            ->when($status_at, function ($query) use ($status_at) {
                return $query->orWhere('status_at', $status_at);
            })
            ->when($atendido, function ($query) use ($atendido) {
                return $query->orWhere('atendido', 'LIKE', '%' . $atendido . '%');
            })
            ->where('status_at', 'A')
            ->paginate();


        return view('visita.index', compact('visitas', 'userModAtList', 'visitasList', 'usuarioList'))->with('i', (request()->input('page', 1) - 1) * $visitas->perPage());
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id_usuario
     * @return \Illuminate\Http\Response
     */
    public function visitasPorAprendiz($id_usuario)
    {
        $visitas = Visita::where('id_usuario', $id_usuario)->paginate();

        return view('visita.index', compact('visitas'))
            ->with('i', (request()->input('page', 1) - 1) * $visitas->perPage());
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $titulo = '';
        $visita = new Visita();
        $documento = new Documento();
        $visita->id_visita = Sql::getMaxId('visitas', 'id_visita');
        $visita->usermod_at = Auth::user()->id_usuario;
        $visita->updated_at = date('Y-m-d h:i:s');
        $visita->status_at = 'A';

        $id_usuario = request('id_usuario');
        if ($id_usuario) {
            $visita->id_usuario = $id_usuario;
        }

        return view('visita.create', compact('visita', 'documento'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        request()->validate(Visita::$rules);

        $id_usuario = $request->input('id_usuario');
        $fecha = $request->input('fecha');

        // Calcular ID de visita con protección anti-colisión
        $id_visita = Sql::getMaxId('visitas', 'id_visita');
        while (Visita::where('id_visita', $id_visita)->exists()) {
            $id_visita++;
        }

        // Guardar documento si se adjuntó archivo
        $id_documento = null;
        if ($request->hasFile('file')) {
            $doc = DocumentoService::guardarArchivo(
                $request->file('file'),
                $id_usuario,
                'PRA',
                null,
                $request->status_at ?: 'A'
            );
            $id_documento = $doc->id_documento;
        }

        $datos = $request->except(['_token', '_method', 'file', 'oldFile']);
        $datos['id_visita'] = $id_visita;
        $datos['id_documento'] = $id_documento;
        $datos['usermod_at'] = Auth::user()->id_usuario;
        $datos['status_at'] = $request->status_at ?: 'A';

        $visita = Visita::create($datos);

        $aprendiz = DetallePractica::where('id_usuario', $id_usuario)->first();
        if ($aprendiz) {
            if (is_null($aprendiz->fecha_concertacion)) {
                $aprendiz->update(['fecha_concertacion' => $fecha]);
            } elseif (is_null($aprendiz->fecha_primer_visita)) {
                $aprendiz->update(['fecha_primer_visita' => $fecha]);
            } elseif (is_null($aprendiz->fecha_visita_final)) {
                $aprendiz->update(['fecha_visita_final' => $fecha]);
            } elseif (is_null($aprendiz->bitacora)) {
                $aprendiz->update(['bitacora' => $fecha]);
            }
        }

        return redirect()->route('visitas.index')->with('success', 'Visita creada correctamente.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id_visita
     * @return \Illuminate\Http\Response
     */
    public function show($id_visita)
    {
        $visita = Visita::where('id_visita', '=', $id_visita)->firstOrFail();
        $usuario_visitas   = Usuario::selectRaw("CONCAT(id_usuario, ' - ', ' ', nombre, ' ', apellido) AS nombre_completo, id_usuario")
            ->pluck('nombre_completo', 'id_usuario');

        $documento = null;
        if ($visita->id_documento) {
            $documento = Documento::find($visita->id_documento);
        }
        if (!$documento) {
            $documento = Documento::where('id_usuario', $visita->id_usuario)
                ->where('origen', 'PRA')
                ->where('status_at', 'A')
                ->orderByDesc('id_documento')
                ->first();
        }

        return view('visita.show', compact('visita', 'usuario_visitas', 'documento'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id_visita
     * @return \Illuminate\Http\Response
     */
    public function edit($id_visita)
    {
        $titulo = 'EDITAR VISITA';
        $visita = Visita::where('id_visita', '=', $id_visita)->firstOrFail();
        $usuario_visitas   = Usuario::selectRaw("CONCAT(id_usuario, ' - ', ' ', nombre, ' ', apellido) AS nombre_completo, id_usuario")
            ->pluck('nombre_completo', 'id_usuario');

        $documento = null;
        if ($visita->id_documento) {
            $documento = Documento::find($visita->id_documento);
        }
        if (!$documento) {
            $documento = Documento::where('id_usuario', $visita->id_usuario)
                ->where('origen', 'PRA')
                ->where('status_at', 'A')
                ->orderByDesc('id_documento')
                ->first() ?? new Documento();
        }

        return view('visita.edit', compact('visita', 'usuario_visitas', 'documento'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  Visita $visita
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id_visita)
    {
        request()->validate(Visita::$rules);

        $visita = Visita::where('id_visita', '=', $id_visita)->firstOrFail();
        $id_documento = $visita->id_documento;

        if ($request->hasFile('file')) {
            $doc = DocumentoService::guardarArchivo(
                $request->file('file'),
                $request->id_usuario ?: $visita->id_usuario,
                'PRA',
                null,
                $request->status_at ?: 'A'
            );
            $id_documento = $doc->id_documento;
        }

        $datosForm = request()->except(['_token', '_method', 'file', 'oldFile']);
        $datosForm['id_documento'] = $id_documento;
        $datosForm['usermod_at'] = Auth::user()->id_usuario;
        $datosForm['updated_at'] = \Carbon\Carbon::now();

        Visita::where('id_visita', '=', $id_visita)->update($datosForm);

        return redirect()->route('visitas.index')->with('success', 'Visita actualizada correctamente');
    }

    /**
     * @param int $id_visita
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    public function destroy($id_visita)
    {
        //$visita = Visita::where('id_visita', $id_visita)->delete();
        Visita::where('id_visita', '=', $id_visita)->update(array('status_at' => 'B'));
        return redirect()->route('visitas.index')->with('success', 'Visita deleted successfully');
    }

    public function updateStatus()
    {
        $id = isset($_POST['id']) ? $_POST['id'] : '';
        if (!empty($id)) {
            Visita::where('id_visita', '=', $id)->update(array('status_at' => 'B'));
        }
        return redirect()->route('visitas.index')->with('success', 'Visita inactiva correctamente');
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
}
