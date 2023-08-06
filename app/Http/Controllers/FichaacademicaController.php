<?php

namespace App\Http\Controllers;

use App\Models\Fichaacademica;
use App\Models\Programa;
use App\Models\RepositorySql as Sql;
use App\Helpers\QueryFunctions;
use App\Http\Repository\RepositorySql;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use PhpParser\Node\Stmt\TryCatch;

/**
 * Class FichaacademicaController
 * @package App\Http\Controllers
 */
class FichaacademicaController extends Controller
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
        $class                  = Fichaacademica::class;
        $table                  = 'fichaacademicas';
        $userModAtList          = $this->queryFunctions->getUsermodAt($class, $table);
        $fichasAcademicasList   = $this->queryFunctions->getFichas();
        $programasList          = $this->queryFunctions->getProgramas();
        $finicioList            = $this->queryFunctions->getFechasInicio();
        $ffinList               = $this->queryFunctions->getFechasFin();

        $usermod_at         = isset($_GET['usermod_at']) ? $_GET['usermod_at'] : '';
        $status_at          = isset($_GET['status_at']) ? $_GET['status_at'] : 'A';
        $finicio            = isset($_GET['finicio']) ? $_GET['finicio'] : '';
        $ffin               = isset($_GET['ffin']) ? $_GET['ffin'] : '';
        $programa           = isset($_GET['id_programa']) ? $_GET['id_programa'] : '';
        $ficha_academica    = isset($_GET['id_ficha_academica']) ? $_GET['id_ficha_academica'] : '';
        $descripcion        = isset($_GET['descripcion']) ? $_GET['descripcion'] : '';

        /*  $status_at          = !empty($status_at) ? $status_at : 'A'; */


        $fichaacademicas = $class::when($usermod_at, function ($query) use ($usermod_at) {
            return $query->orWhere('usermod_at', $usermod_at);
        })
            ->when($status_at, function ($query) use ($status_at) {
                return $query->orWhere('status_at', $status_at);
            })
            ->when($programa, function ($query) use ($programa) {
                return $query->orWhere('id_programa', $programa);
            })
            ->when($ficha_academica, function ($query) use ($ficha_academica) {
                return $query->orWhere('id_ficha_academica', $ficha_academica);
            })
            ->when($finicio, function ($query) use ($finicio) {
                return $query->orWhere('finicio', $finicio);
            })
            ->when($ffin, function ($query) use ($ffin) {
                return $query->orWhere('ffin', $ffin);
            })
            ->when($descripcion, function ($query) use ($descripcion) {
                return $query->orWhere('descripcion', 'LIKE', '%' . $descripcion . '%');
            })

            ->where('status_at', 'A')
            ->paginate();

        return view('fichaacademica.index', compact('fichaacademicas', 'fichasAcademicasList', 'userModAtList', 'programasList', 'finicioList', 'ffinList'))->with('i', (request()->input('page', 1) - 1) * $fichaacademicas->perPage());
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $titulo = '';
        $fichaacademica = new Fichaacademica();
        $fichaacademica->id_ficha_academica = Sql::getMaxId('fichaacademicas', 'id_ficha_academica');
        $fichaacademica->usermod_at = Auth::user()->id_usuario;
        $fichaacademica->updated_at = date('Y-m-d h:i:s');
        $fichaacademica->status_at = 'A';
        $programas = Programa::pluck('nombre', 'id_programa');
        return view('fichaacademica.create', compact('fichaacademica', 'programas'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        request()->validate(Fichaacademica::$rules);
        $fichaacademica = Fichaacademica::create($request->all());
        return redirect()->route('fichaacademicas.index')->with('success', 'Ficha academica creada correctamente.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id_ficha_academica)
    {
        $fichaacademica = Fichaacademica::where('id_ficha_academica', '=', $id_ficha_academica)->firstOrFail();
        $programas = Programa::pluck('nombre', 'id_programa');
        $data_group = Sql::getGroupFicha($id_ficha_academica);
        return view('fichaacademica.show', compact('fichaacademica', 'programas', 'data_group'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id_ficha_academica)
    {
        $titulo = '';
        $fichaacademica = Fichaacademica::where('id_ficha_academica', '=', $id_ficha_academica)->firstOrFail();
        $programas = Programa::pluck('nombre', 'id_programa');
        return view('fichaacademica.edit', compact('fichaacademica', 'programas'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function import()
    {
        $titulo = '';
        return view('fichaacademica.import');
    }


    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  Fichaacademica $fichaacademica
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id_ficha_academica)
    {
        request()->validate(Fichaacademica::$rules);
        request()->usermod_at = Auth::user()->id_usuario;
        request()->updated_at = date('Y-m-d h:i:s');

        $datosForm = request()->except(['_token', '_method']);
        Fichaacademica::where('id_ficha_academica', '=', $id_ficha_academica)->update($datosForm);
        return redirect()->route('fichaacademicas.index')->with('success', 'Ficha academica actualizada correctamente');
    }

    /**
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    public function destroy($id_ficha_academica)
    {
        $fichaacademica = Fichaacademica::where('id_ficha_academica', $id_ficha_academica)->delete();
        return redirect()->route('fichaacademicas.index')->with('success', 'Ficha academica deleted successfully');
    }

    public function updateStatus()
    {
        $id = isset($_POST['id']) ? $_POST['id'] : '';
        if (!empty($id)) {
            Fichaacademica::where('id_ficha_academica', '=', $id)->update(array('status_at' => 'B'));
        }
        return redirect()->route('fichaacademicas.index')->with('success', 'Ficha academica inactiva correctamente');
    }


    // Metodo para traer el archivo de excel y añadir a la base de datos. 
    public function df14(Request $request)
    {
 
            // El metodo validate me permite validar si el archivo es un archivo de excel, de no ser asi no continua con el proceso
            $request->validate([
                'file' => 'required|mimes:xls,xlsx'
            ]);

            //convierto el archivo de excel en array y elimino las primeras 5 filas 
            $archivo = $request->file('file');
            $datosDf14 = Excel::toArray(null, $archivo)[0];
            $datosDf14 = array_slice($datosDf14, 5);
            
            // Eliminino los datos que hay dento de la tabla para subir los nuevos datos
            DB::table('ficha_import')->truncate();

            // Actualizo la tabla con los datos del DF-14 
            foreach ($datosDf14 as $fila) {
                DB::table('ficha_import')->insert([
                    'CODIGO_SEDE' => $fila[0],
                    'SEDE' => $fila[1],
                    'CODIGO_REGIONAL' => $fila[2],
                    'REGIONAL' => $fila[3],
                    'FICHA' => $fila[4],
                    'ESTADO_FICHA' => $fila[5],
                    'CODIGO_PROGRAMA' => $fila[6],
                    'VERSION_PROGRANA' => $fila[7],
                    'PROGRAMA' => $fila[8],
                    'NIVEL_DE_FORMACION' => $fila[9],
                    'TIPO_DOCUMENTO' => $fila[10],
                    'NUMERO_DOCUMENTO' => $fila[11],
                    'NOMBRE' => $fila[12],
                    'PRIMER_APELLIDO' => $fila[13],
                    'SEGUNDO_APELLIDO' => $fila[14],
                    'ESTADO_APRENDIZ' => $fila[15],
                    'IDENTIFICADOR_CONVENIO' => $fila[16],
                    'AMPLIACION_COVERTURA' => $fila[17],
                    'CONVENIO' => $fila[18]
                ]);
            }
            return redirect()->route('fichaacademicas.index')->with('success', 'Ficha academica creada correctamente');
       
    }
}
