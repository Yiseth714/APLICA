<?php

namespace App\Http\Controllers;

use App\Models\Documento;
use App\Models\RepositorySql as Sql;
use App\Helpers\QueryFunctions;
use App\Http\Repository\RepositorySql;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Class DocumentoController
 * @package App\Http\Controllers
 */
class DocumentoController extends Controller
{
    public $queryFunctions;

    public function __construct()
    {
        $this->queryFunctions = new QueryFunctions();

        $this->middleware('web');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $class = Documento::class;
        $table = 'documentos';
        $userModAtList  = $this->queryFunctions->getUsermodAt($class, $table);
        $documentosList = $this->queryFunctions->getDocumentos();
        $urlList = $this->queryFunctions->getUrl();
        $tipoNovedadList = $this->queryFunctions->getTipoNovedadNovedades($class, $table);
        $nombreDocumentoList = $this->queryFunctions->getNombreDocumento($class, $table);

        $usermod_at     = isset($_GET['usermod_at']) ? $_GET['usermod_at'] : '';
        $status_at      = isset($_GET['status_at']) ? $_GET['status_at'] : 'A';
        $id_documento      = isset($_GET['id_documento']) ? $_GET['id_documento'] : '';
        $id_novedad       = isset($_GET['id_novedad']) ? $_GET['id_novedad'] : '';
        $url      = isset($_GET['url']) ? $_GET['url'] : '';
        $nombre    = isset($_GET['nombre']) ? $_GET['nombre'] : '';
        /*  $status_at      = !empty($status_at) ? $status_at : 'A'; */

        $documentos = $class::when($usermod_at, function ($query) use ($usermod_at) {
            return $query->orWhere('usermod_at', $usermod_at);
        })
            ->when($status_at, function ($query) use ($status_at) {
                return $query->orWhere('status_at', $status_at);
            })
            ->when($id_documento, function ($query) use ($id_documento) {
                return $query->orWhere('id_documento', $id_documento);
            })
            ->when($nombre, function ($query) use ($nombre) {
                return $query->orWhere('nombre', $nombre);
            })
            ->when($url, function ($query) use ($url) {
                return $query->orWhere('url', $url);
            })
            // ->when($descripcion, function ($query) use ($descripcion) {
            //     return $query->orWhere('descripcion', 'LIKE', '%' . $descripcion . '%');
            // })
            ->where('status_at', 'A')
            ->paginate();


        return view('documento.index', compact('nombreDocumentoList', 'urlList', 'documentos', 'userModAtList', 'documentosList', 'tipoNovedadList'))->with('i', (request()->input('page', 1) - 1) * $documentos->perPage());
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    
    public function create()
    {
        $titulo = '';
        $documento = new Documento();
        $documento->id_documento = Sql::getMaxId('documentos', 'id_documento');
        $novedadList = $this->queryFunctions->getNovedades()->pluck('justificacion', 'id_novedad');
        $documento->usermod_at = Auth::user()->id_usuario;
        $documento->updated_at = date('Y-m-d h:i:s');
        $documento->status_at = 'A';

        return view('documento.create', compact('documento', 'novedadList'));
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
       
        request()->validate(Documento::$rules);
        // $documento = Documento::create($request->all());
        // dd($request);

        $urlFile = '';

        if ($request->hasFile('file')) {
            $urlFile = $request->file('file')->store('uploads/documentos', 'public');
        } 
        
        Documento::create([
            'id_documento' => $request->id_documento,
            'id_novedad' => $request->id_novedad,
            'nombre' => $request->nombre,
            'url' => $urlFile,
            'created_at' => Auth::user()->id_usuario,
            'usermod_at' => Auth::user()->id_usuario,
            'status_at' => $request->status_at,
            'updated_at' => date('Y-m-d h:i:s'),

            // Resto de los campos del documento
        ]);

        return redirect()->route('documentos.index')->with('success', 'Documento creado correctamente.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id_documento)
    {
        $documento = Documento::where('id_documento', '=', $id_documento)->firstOrFail();
        return view('documento.show', compact('documento'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id_documento)
    {
        $titulo = '';
        $novedadList = $this->queryFunctions->getNovedades()->pluck('justificacion', 'id_novedad');
        $documento = Documento::where('id_documento', '=', $id_documento)->firstOrFail();
        return view('documento.edit', compact('documento', 'novedadList'));  //con estas dos lineas lo que se está es recuperando la información
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  Documento $documento
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id_documento)
    {
        request()->validate(Documento::$rulesupdate);

        $urlFile = '';

        if ($request->hasFile('file')) {
            $urlFile = $request->file('file')->store('uploads/documentos', 'public');
        } else {
            $urlFile = $request->oldFile;
        }
        Documento::where('id_documento', '=', $id_documento)->update([
            'id_documento' => $request->id_documento,
            'id_novedad' => $request->id_novedad,
            'nombre' => $request->nombre,
            'url' => $urlFile,
            'usermod_at' => Auth::user()->id_usuario,
            'status_at' => $request->status_at,
            'updated_at' => date('Y-m-d h:i:s'),
            // Resto de los campos del documento
        ]);

        return redirect()->route('documentos.index')->with('success', 'Documento actualizado correctamente');
    }

    /**
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    public function destroy($id_documento)
    {
        $documento = Documento::where('id_documento', $id_documento)->delete();
        return redirect()->route('documentos.index')->with('success', 'Documento deleted successfully');
    }

    public function updateStatus()
    {
        $id = isset($_POST['id']) ? $_POST['id'] : '';
        if (!empty($id)) {
            Documento::where('id_documento', '=', $id)->update(array('status_at' => 'B'));
        }
        return redirect()->route('documentos.index')->with('success', 'Documento inactivo correctamente');
    }
}
