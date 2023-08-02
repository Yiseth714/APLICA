<?php

namespace App\Http\Controllers;

use App\Models\Comite;
use Illuminate\Http\Request;
use App\Models\RepositorySql as Sql;
use App\Helpers\QueryFunctions;
use App\Http\Repository\RepositorySql;
use Illuminate\Support\Facades\Auth;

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

        $this->middleware('web');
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
        $userModAtList  = $this->queryFunctions->getUsermodAt($class, $table);
        $comitesList = $this->queryFunctions->getComites();
        // $urlList = $this->queryFunctions->getUrl();
        // $tipoNovedadList = $this->queryFunctions->getTipoNovedadNovedades($class, $table);
        // $nombreDocumentoList = $this->queryFunctions->getNombreDocumento($class, $table);

        $usermod_at     = isset($_GET['usermod_at']) ? $_GET['usermod_at'] : '';
        $status_at      = isset($_GET['status_at']) ? $_GET['status_at'] : 'A';
        $id_comite      = isset($_GET['id_comite']) ? $_GET['id_comite'] : '';
        // $id_novedad       = isset($_GET['id_novedad']) ? $_GET['id_novedad'] : '';
        // $url      = isset($_GET['url']) ? $_GET['url'] : '';
        // $nombre    = isset($_GET['nombre']) ? $_GET['nombre'] : '';
        /*  $status_at      = !empty($status_at) ? $status_at : 'A'; */

        $comites = $class::when($usermod_at, function ($query) use ($usermod_at) {
            return $query->orWhere('usermod_at', $usermod_at);
        })
            ->when($status_at, function ($query) use ($status_at) {
                return $query->orWhere('status_at', $status_at);
            })
            ->when($id_comite, function ($query) use ($id_comite) {
                return $query->orWhere('id_comite', $id_comite);
            })
            // ->when($nombre, function ($query) use ($nombre) {
            //     return $query->orWhere('nombre', $nombre);
            // })
            // ->when($url, function ($query) use ($url) {
            //     return $query->orWhere('url', $url);
            // })
            // ->when($descripcion, function ($query) use ($descripcion) {
            //     return $query->orWhere('descripcion', 'LIKE', '%' . $descripcion . '%');
            // })
            ->paginate();


        return view('comite.index', compact('comites', 'userModAtList', 'comitesList'))->with('i', (request()->input('page', 1) - 1) * $comites->perPage());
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
        //  $novedadList = $this->queryFunctions->getNovedades()->pluck('justificacion', 'id_novedad');
        $comite->usermod_at = Auth::user()->id_usuario;
        $comite->updated_at = date('Y-m-d h:i:s');
        $comite->status_at = 'A';

        return view('comite.create', compact('comite'));
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        // request()->validate(Comite::$rules);
        // $documento = Comite::create($request->all());
        // dd($request);

        //   $urlFile = '';

        //   if ($request->hasFile('file')) {
        //       $urlFile = $request->file('file')->store('uploads/documentos', 'public');
        //   } 

        //       Comite::create([
        //           'id_comite' => $request->id_comite,
        //         //   'id_novedad' => $request->id_novedad,
        //           'finicio' => $request->finicio,
        //           'ffin' => $request->ffin,
        //         //   'url' => $urlFile,
        //           'created_at' => Auth::user()->id_usuario,
        //           'usermod_at' => Auth::user()->id_usuario,
        //           'status_at' => $request->status_at,
        //           'updated_at' => date('Y-m-d h:i:s'),

        //           // Resto de los campos del documento
        //       ]);

        //       return redirect()->route('comites.index')->with('success', 'Comité creado correctamente.');
        //   }

        //   /**
        //    * Display the specified resource.
        //    *
        //    * @param  int $id
        //    * @return \Illuminate\Http\Response
        //    */

        request()->validate(Comite::$rules);
        $comite = Comite::create($request->all());
        return redirect()->route('comites.index')->with('success', 'Comite creado correctamente.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show(Comite $id_comite)
    {
        $comite = Comite::where('id_comite', '=', $id_comite)->firstOrFail();
        return view('comite.show', compact('comite'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Comite $id_comite)
    {
        $titulo = '';
        // $novedadList = $this->queryFunctions->getNovedades()->pluck('justificacion', 'id_novedad');
        $comite = Comite::where('id_comite', '=', $id_comite)->firstOrFail();
        return view('documento.edit', compact('comite'));  //con estas dos lineas lo que se está es recuperando la información
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  Comite $documento
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Comite $id_comite)
    {
        request()->validate(Comite::$rules);
        request()->usermod_at = Auth::user()->id_usuario;
        request()->updated_at = date('Y-m-d h:i:s');

        $datosForm = request()->except(['_token', '_method']);
        Comite::where('id_comite', '=', $id_comite)->update($datosForm);
        return redirect()->route('comites.index')->with('success', 'Comité actualizado correctamente');
    }

    /**
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    public function destroy(Comite $id_comite)
    {
        //$area = Area::where('id_area', $id_area)->delete();
        Comite::where('id_comite', '=', $id_comite)->update(array('status_at' => 'B'));
        return redirect()->route('areas.index')->with('success', 'Area deleted successfully');
    }

    public function updateStatus(){
        $id = isset($_POST['id']) ? $_POST['id'] : '';
        if (!empty($id)) {
            Comite::where('id_comite', '=', $id)->update(array('status_at' => 'B'));
        }
        return redirect()->route('comites.index')->with('success', 'Comité inactivo correctamente');

    }
}
