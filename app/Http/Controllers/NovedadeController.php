<?php

namespace App\Http\Controllers;

use App\Models\Novedade;
use App\Models\Tiponovedade;
use App\Models\Asistencia;
use App\Models\Fichaacademica;
use App\Models\RepositorySql as Sql;
use App\Helpers\QueryFunctions;
use App\Http\Repository\RepositorySql;
use App\Models\Documento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use League\CommonMark\Node\Block\Document;

/**
 * Class NovedadeController
 * @package App\Http\Controllers
 */
class NovedadeController extends Controller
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
        $class = Novedade::class;
        $table = 'novedades';
        $table1 = 'fichaacademicas';
        $userModAtList              = $this->queryFunctions->getUsermodAt($class, $table);
        $novedadesList              = $this->queryFunctions->getNovedades();
        $tipoNovedadList            = $this->queryFunctions->getTipoNovedadNovedades($class, $table);
        $categoriasNovedadesList    = $this->queryFunctions->getCategoriasNovedades($class, $table);
        $asisteciasNovedadesList    = $this->queryFunctions->getAsistenciasNovedades($class, $table);
        $usuariosList               = $this->queryFunctions->getUsuariosNovedades($class, $table);
        $justificacionesList        = $this->queryFunctions->getJustificacionNovedades($class, $table);
        $fichasAcademicasList       = $this->queryFunctions->getFichasNovedades($table1);

        $usermod_at         = isset($_GET['usermod_at']) ? $_GET['usermod_at'] : '';
        $status_at          = isset($_GET['status_at']) ? $_GET['status_at'] : 'A';
        $novedad            = isset($_GET['id_novedad']) ? $_GET['id_novedad'] : '';
        $tipo_novedad       = isset($_GET['id_tipo_novedad']) ? $_GET['id_tipo_novedad'] : '';
        $categorias         = isset($_GET['categoria']) ? $_GET['categoria'] : '';
        $usuario_novedad    = isset($_GET['id_usuario']) ? $_GET['id_usuario'] : '';
        $asistencias        = isset($_GET['id_asistencia']) ? $_GET['id_asistencia'] : '';
        $justificacion      = isset($_GET['justificacion']) ? $_GET['justificacion'] : '';
        $ficha_academica    = isset($_GET['id_ficha_academica']) ? $_GET['id_ficha_academica'] : '';

        $novedades = $class::when($ficha_academica, function ($query) use ($ficha_academica) {
            // Subconsulta para obtener las novedades asociadas a la ficha académica
            $query->whereIn('id_asistencia', function ($subquery) use ($ficha_academica) {
                $subquery->select('id_asistencia')
                    ->from('asistencias')
                    ->where('id_ficha_academica', $ficha_academica);
            });
        })

            ->when($usermod_at, function ($query) use ($usermod_at) {
                return $query->orWhere('novedades.usermod_at', $usermod_at);
            })
            ->when($status_at, function ($query) use ($status_at) {
                return $query->orWhere('status_at', $status_at);
            })
            ->when($novedad, function ($query) use ($novedad) {
                return $query->orWhere('id_novedad', $novedad);
            })
            ->when($tipo_novedad, function ($query) use ($tipo_novedad) {
                return $query->orWhere('id_tipo_novedad', $tipo_novedad);
            })
            ->when($categorias, function ($query) use ($categorias) {
                return $query->orWhere('categoria', $categorias);
            })
            ->when($asistencias, function ($query) use ($asistencias) {
                return $query->orWhere('id_asistencia', $asistencias);
            })
            ->when($usuario_novedad, function ($query) use ($usuario_novedad) {
                return $query->orWhere('id_usuario', $usuario_novedad);
            })
            ->when($justificacion, function ($query) use ($justificacion) {
                return $query->orWhere('justificacion', $justificacion);
            })
            ->where('status_at', 'A')
            ->paginate();

        return view('novedade.index', compact('fichasAcademicasList', 'usuariosList', 'asisteciasNovedadesList', 'categoriasNovedadesList', 'tipoNovedadList', 'novedades', 'novedadesList', 'userModAtList'))->with('i', (request()->input('page', 1) - 1) * $novedades->perPage());
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    // public function create()
    // {
    //     $titulo = '';
    //     $novedade = new Novedade();
    //     $documento->url = 'url';
    //     $novedade->id_novedad = Sql::getMaxId('novedades', 'id_novedad');
    //     $novedade->usermod_at = Auth::user()->id_usuario;
    //     $novedade->updated_at = date('Y-m-d h:i:s');
    //     $novedade->status_at = 'A';
    //     $tiponovedade = Tiponovedade::pluck('nombre', 'id_tipo_novedad');
    //     $asistencia = Asistencia::pluck('id_ficha_academica', 'id_asistencia');

    //     // dd($novedade);
    //     return view('novedade.create', compact('novedade', 'tiponovedade', 'asistencia', 'documento'));
    // }

    // /**
    //  * Store a newly created resource in storage.
    //  *
    //  * @param  \Illuminate\Http\Request $request
    //  * @return \Illuminate\Http\Response
    //  */
    // public function store(Request $request)
    // {
    //     $urlFile = '';

    //     if ($request->hasFile('file')) {
    //         $urlFile = $request->file('file')->store('uploads/documentos', 'public');
    //     } 

    //     Novedade::create([
    //         'id_novedad' => $request->id_novedad,
    //         'id_tipo_novedad' => $request->id_tipo_novedad,
    //         'categoria' => $request->categoria,
    //         'id_asistencia' => $request->id_asistencia,
    //         'id_usuario' => $request->id_usuario,
    //         'justificacion' => $request->justificacion,
    //         'url' => $urlFile,
    //         'created_at' => Auth::user()->id_usuario,
    //         'usermod_at' => Auth::user()->id_usuario,
    //         'status_at' => $request->status_at,
    //         'updated_at' => date('Y-m-d h:i:s'),

    //         // Resto de los campos del documento
    //     ]);
    //     // request()->validate(Novedade::$rules);
    //     // $novedade = Novedade::create($request->all());
    //     return redirect()->route('novedades.index')->with('success', 'Novedad creada correctamente.');
    // }

    public function create()
    {
        $titulo = '';
        $novedade = new Novedade();
        $documento = new Documento(); // Agrega esta línea para crear un objeto de Documento
        $novedade->id_novedad = Sql::getMaxId('novedades', 'id_novedad');
        $novedade->usermod_at = Auth::user()->id_usuario;
        $novedade->updated_at = date('Y-m-d h:i:s'); // Utiliza Carbon para obtener la fecha y hora actual
        $novedade->status_at = 'A';
        $tiponovedade = Tiponovedade::pluck('nombre', 'id_tipo_novedad');
        $asistencia = Asistencia::pluck('id_ficha_academica', 'id_asistencia');

        return view('novedade.create', compact('novedade', 'tiponovedade', 'asistencia', 'documento'));
    }

    public function store(Request $request)
    {
        $urlFile = '';

        if ($request->hasFile('file')) {
            $urlFile = $request->file('file')->store('uploads/documentos', 'public');
        }

        $novedade = Novedade::create([
            'id_tipo_novedad' => $request->id_tipo_novedad,
            'categoria' => $request->categoria,
            'id_asistencia' => $request->id_asistencia,
            'id_usuario' => $request->id_usuario,
            'justificacion' => $request->justificacion,
            'created_at' => Auth::user()->id_usuario, // Utiliza Carbon para obtener la fecha y hora actual
            'usermod_at' => Auth::user()->id_usuario,
            'status_at' => $request->status_at,
            'updated_at' => date('Y-m-d h:i:s'), // Utiliza Carbon para obtener la fecha y hora actual
            // Resto de los campos de Novedad
        ]);

        if ($urlFile) {
            Documento::create([
                'id_novedad' => $novedade->id_novedad,
                'url' => $urlFile,
                // Resto de los campos de Documento
            ]);
        }

        return redirect()->route('novedades.index')->with('success', 'Novedad creada correctamente.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id_novedad)
    {
        $novedade = Novedade::where('id_novedad', '=', $id_novedad)->firstOrFail();
        return view('novedade.show', compact('novedade'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id_novedad)
    {
        $titulo = '';
        $novedade = Novedade::where('id_novedad', '=', $id_novedad)->firstOrFail();
        $tiponovedade = Tiponovedade::pluck('nombre', 'id_tipo_novedad');
        $asistencia = Asistencia::pluck('id_ficha_academica', 'id_asistencia');
        return view('novedade.edit', compact('novedade', 'tiponovedade', 'asistencia'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  Novedade $novedade
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id_novedad)
    {
        request()->validate(Novedade::$rules);
        request()->usermod_at = Auth::user()->id_usuario;
        request()->updated_at = date('Y-m-d h:i:s');

        $datosForm = request()->except(['_token', '_method']);
        Novedade::where('id_novedad', '=', $id_novedad)->update($datosForm);
        return redirect()->route('novedades.index')->with('success', 'Novedad actualizada correctamente');
    }

    /**
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    public function destroy($id_novedad)
    {
        $novedade = Novedade::where('id_novedad', $id_novedad)->delete();
        return redirect()->route('novedades.index')->with('success', 'Novedad deleted successfully');
    }

    public function updateStatus()
    {
        $id = isset($_POST['id']) ? $_POST['id'] : '';
        if (!empty($id)) {
            Novedade::where('id_novedad', '=', $id)->update(array('status_at' => 'B'));
        }
        return redirect()->route('novedades.index')->with('success', 'Novedad inactiva correctamente');
    }
}
