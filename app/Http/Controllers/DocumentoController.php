<?php

namespace App\Http\Controllers;

use App\Models\Documento;
use App\Models\Usuario;
use App\Models\RepositorySql as Sql;
use App\Helpers\QueryFunctions;
use App\Http\Repository\RepositorySql;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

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
        //Codigo de validación de acceso al modulo y formulario
        /*********************************************************************************/
        $active_user = Auth::user()->id_usuario;
        $id_rol = $this->queryFunctions->getPerfil_id($active_user);
        if ($id_rol === null) return redirect()->route('home')->with('info', 'ACCESO DENEGADO: Su perfil no tiene permisos de acceso para este módulo.');
        
        $acceso1 = $this->queryFunctions->getValidarAccesoModulo($id_rol->id_rol, '2000');
        $acceso2 = $this->queryFunctions->getValidarAccesoModulo($id_rol->id_rol, '4000');
        
        if ( ($acceso1 === 0) && ($acceso2 === 0) ) return redirect()->route('home')->with('info', 'ACCESO DENEGADO: Su perfil no tiene permisos de accceso para este módulo.');
        
        else{
            $acceso1 = $this->queryFunctions->getValidarAccesoFormulario($id_rol->id_rol, '2800');
            $acceso2 = $this->queryFunctions->getValidarAccesoFormulario($id_rol->id_rol, '4300');

            if ( ($acceso1 === 0) && ($acceso2 === 0) ) return redirect()->route('home')->with('info', 'ACCESO DENEGADO: Su perfil no tiene acceso para este recurso.');
        }
        /*********************************************************************************/
        
        $class = Documento::class;
        $table = 'documentos';
        $userModAtList          = $this->queryFunctions->getUsermodAt($class, $table);
        $documentosList         = $this->queryFunctions->getDocumentos();
        $usuarioList            = $this->queryFunctions->getUsuarios();
        $urlList                = $this->queryFunctions->getUrl();
        $nombreDocumentoList    = $this->queryFunctions->getNombreDocumento($class, $table);

        $usermod_at         = isset($_GET['usermod_at']) ? $_GET['usermod_at'] : '';
        $status_at          = isset($_GET['status_at']) ? $_GET['status_at'] : 'A';
        $id_documento       = isset($_GET['id_documento']) ? $_GET['id_documento'] : '';
        $id_usuario         = isset($_GET['id_usuario']) ? $_GET['id_usuario'] : '';
        $origen             = isset($_GET['origen']) ? $_GET['origen'] : '';
        $url                = isset($_GET['url']) ? $_GET['url'] : '';
        $nombre             = isset($_GET['nombre']) ? $_GET['nombre'] : '';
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
            ->when($id_usuario, function ($query) use ($id_usuario) {
                return $query->orWhere('id_usuario', $id_usuario);
            })
            ->when($origen, function ($query) use ($origen) {
                return $query->orWhere('origen', $origen);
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


        return view('documento.index', compact('nombreDocumentoList', 'urlList', 'documentos', 'userModAtList', 'documentosList', 'usuarioList'))->with('i', (request()->input('page', 1) - 1) * $documentos->perPage());
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id_usuario
     * @return \Illuminate\Http\Response
     */
    public function detallePracticaDocumento($id_usuario)
    {
        $documentos = Documento::where('id_usuario', $id_usuario)->paginate();

        return view('documento.index', compact('documentos'))
            ->with('i', (request()->input('page', 1) - 1) * $documentos->perPage());
    }



    /**
     * Sirve el archivo fisico de un documento en linea.
     *
     * Evita depender del enlace simbolico public/storage, que en despliegue
     * puede no existir, y devuelve un 404 controlado cuando el archivo ya no
     * esta disponible en el servidor en lugar de una excepcion.
     *
     * @param  int $id_documento
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse|\Illuminate\Http\RedirectResponse
     */
    public function descargar($id_documento)
    {
        $documento = Documento::where('id_documento', '=', $id_documento)->firstOrFail();

        if (empty($documento->url) || !Storage::disk('public')->exists($documento->url)) {
            return back()->with('info', 'El archivo no esta disponible en el servidor. Por favor vuelva a cargarlo.');
        }

        $path = Storage::disk('public')->path($documento->url);

        // 'inline' para que el navegador lo previsualice en vez de descargarlo.
        $response = response()->file($path);
        $nombre = $documento->nombre ?: basename($documento->url);
        if (!str_contains($nombre, '.')) {
            $nombre .= '.' . pathinfo($documento->url, PATHINFO_EXTENSION);
        }

        return $response->setContentDisposition('inline', $nombre, mb_convert_encoding($nombre, 'ASCII', 'UTF-8'));
    }

    /**
     * Show the form for editing a resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function visorpdf($pdf)
    {
        //Codigo de validación de acceso al modulo y formulario
        /*********************************************************************************/
        $active_user = Auth::user()->id_usuario;
        $id_rol = $this->queryFunctions->getPerfil_id($active_user);
        if ($id_rol === null) return redirect()->route('home')->with('info', 'ACCESO DENEGADO: Su perfil no tiene permisos de acceso para este módulo.');
        
        $acceso = $this->queryFunctions->getValidarAccesoModulo($id_rol->id_rol, '9000');
        if ($acceso === 0) return redirect()->route('home')->with('info', 'ACCESO DENEGADO: Su perfil no tiene permisos de accceso para este módulo.');
        
        else{
            $acceso = $this->queryFunctions->getValidarAccesoFormulario($id_rol->id_rol, '9100');
            if ($acceso === 0) return redirect()->route('home')->with('info', 'ACCESO DENEGADO: Su perfil no tiene acceso para este recurso.');
        }
        /*********************************************************************************/
        
        $ruta = '../../docs/' . $pdf;
        return view('documento.visorpdf', compact('ruta'));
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
        $documento->origen = 'DOC';
        $documento->id_usuario = Auth::user()->id_usuario;
        $documento->usermod_at = Auth::user()->id_usuario;
        $documento->updated_at = date('Y-m-d h:i:s');
        $documento->status_at = 'A';

        return view('documento.create', compact('documento'));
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
        request()->id_documento = Sql::getMaxId('documentos', 'id_documento');
        // $documento = Documento::create($request->all());

        $urlFile = '';

        if ($request->hasFile('file')) {
            $urlFile = $request->file('file')->store('uploads/documentos', 'public');
        }

        Documento::create([
            'id_documento' => $request->id_documento,
            'id_usuario' => $request->id_usuario,
            'origen' => $request->origen,
            'nombre' => $request->nombre,
            'url' => $urlFile,
            'created_at' => Auth::user()->id_usuario,
            'usermod_at' => Auth::user()->id_usuario,
            'status_at' => $request->status_at,
            'updated_at' => date('Y-m-d h:i:s'),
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
        $documento      = Documento::where('id_documento', '=', $id_documento)->firstOrFail();
        $usuario_docs   = Usuario::selectRaw("CONCAT(id_usuario, ' - ', ' ', nombre, ' ', apellido) AS nombre_completo, id_usuario")
            ->pluck('nombre_completo', 'id_usuario');

        return view('documento.show', compact('documento', 'usuario_docs'));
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
        $documento = Documento::where('id_documento', '=', $id_documento)->firstOrFail();
        $usuario_docs   = Usuario::selectRaw("CONCAT(id_usuario, ' - ', ' ', nombre, ' ', apellido) AS nombre_completo, id_usuario")
            ->pluck('nombre_completo', 'id_usuario');

        return view('documento.edit', compact('documento', 'usuario_docs'));  //con estas dos lineas lo que se está es recuperando la información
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
            'id_usuario' => $request->id_usuario,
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
