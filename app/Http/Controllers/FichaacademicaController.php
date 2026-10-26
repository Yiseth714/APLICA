<?php

namespace App\Http\Controllers;

use App\Models\Fichaacademica;
use App\Models\Programa;
use App\Models\RepositorySql as Sql;
use App\Helpers\QueryFunctions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Redirect;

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
        //Codigo de validación de acceso al modulo y formulario
        /*********************************************************************************/
        $active_user = Auth::user()->id_usuario;
        $id_rol = $this->queryFunctions->getPerfil_id($active_user);
        if ($id_rol === null) return redirect()->route('home')->with('info', 'ACCESO DENEGADO: Su perfil no tiene permisos de acceso para este módulo.');

        $acceso = $this->queryFunctions->getValidarAccesoModulo($id_rol->id_rol, '2000');
        if ($acceso === 0) return redirect()->route('home')->with('info', 'ACCESO DENEGADO: Su perfil no tiene permisos de accceso para este módulo.');

        else{
            $acceso = $this->queryFunctions->getValidarAccesoFormulario($id_rol->id_rol, '2300');
            if ($acceso === 0) return redirect()->route('home')->with('info', 'ACCESO DENEGADO: Su perfil no tiene acceso para este recurso.');
        }
        /*********************************************************************************/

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

        $fichaacademicas = $class::when($usermod_at, function ($query) use ($usermod_at) {
            return $query->where('usermod_at', $usermod_at);
        })
            ->when($status_at, function ($query) use ($status_at) {
                return $query->where('status_at', $status_at);
            })
            ->when($programa, function ($query) use ($programa) {
                return $query->where('id_programa', $programa);
            })
            ->when($ficha_academica, function ($query) use ($ficha_academica) {
                return $query->where('id_ficha_academica', $ficha_academica);
            })
            ->when($finicio, function ($query) use ($finicio) {
                return $query->where('finicio', 'LIKE', '%' . $finicio . '%');
            })
            ->when($ffin, function ($query) use ($ffin) {
                return $query->where('ffin', $ffin);
            })
            ->when($descripcion, function ($query) use ($descripcion) {
                return $query->where('descripcion', 'LIKE', '%' . $descripcion . '%');
            })

            ->where('status_at', 'A')
            ->orderBy('id_ficha_academica', 'desc')
            ->paginate();

        return view('fichaacademica.index', compact('fichaacademicas', 'fichasAcademicasList', 'userModAtList', 'programasList', 'finicioList', 'ffinList'))->with('i', (request()->input('page', 1) - 1) * $fichaacademicas->perPage());
    }

    /**
     * Muestra los aprendices de la ficha seleccionada con sus indicadores de
     * novedades y asistencia (inasistencias, retardos, faltas, excusas y fugas),
     * además de la ruta de deserción activa.
     *
     * @param  string $id_ficha_academica
     * @return \Illuminate\Http\Response
     */
    public function novedades($id_ficha_academica)
    {
        //Codigo de validación de acceso al modulo y formulario
        /*********************************************************************************/
        $active_user = Auth::user()->id_usuario;
        $id_rol = $this->queryFunctions->getPerfil_id($active_user);
        if ($id_rol === null) return redirect()->route('home')->with('info', 'ACCESO DENEGADO: Su perfil no tiene permisos de acceso para este módulo.');

        $acceso = $this->queryFunctions->getValidarAccesoModulo($id_rol->id_rol, '2000');
        if ($acceso === 0) return redirect()->route('home')->with('info', 'ACCESO DENEGADO: Su perfil no tiene permisos de accceso para este módulo.');

        else{
            $acceso = $this->queryFunctions->getValidarAccesoFormulario($id_rol->id_rol, '2300');
            if ($acceso === 0) return redirect()->route('home')->with('info', 'ACCESO DENEGADO: Su perfil no tiene acceso para este recurso.');
        }
        /*********************************************************************************/

        $fichaacademica = Fichaacademica::where('id_ficha_academica', '=', $id_ficha_academica)->firstOrFail();
        $programas = Programa::pluck('nombre', 'id_programa');

        // Conteo de novedades por aprendiz, acotado a la ficha seleccionada.
        $novedadesSub = DB::table('novedades as n')
            ->join('asistencias as a', 'a.id_asistencia', '=', 'n.id_asistencia')
            ->where('a.id_ficha_academica', $id_ficha_academica)
            ->where('a.status_at', 'A')
            ->where('n.status_at', 'A')
            ->groupBy('n.id_usuario')
            ->selectRaw('n.id_usuario, COUNT(*) as novedades');

        // Métricas de asistencia calculadas sobre el histórico de asistencias
        // (misma fuente usada por la analítica): inasistencias = falto,
        // faltas = falto - fuga (las excusas no se descuentan).
        $asistenciaSub = DB::table('asistencias as a')
            ->join('asistencias_read as ar', 'ar.id_asistencia', '=', 'a.id_asistencia')
            ->where('a.id_ficha_academica', $id_ficha_academica)
            ->where('a.status_at', 'A')
            ->groupBy('ar.id_usuario')
            ->selectRaw("ar.id_usuario,
                SUM(CAST(ar.falto AS INTEGER)) as inasistencias,
                SUM(CAST(ar.retardo AS INTEGER)) as retardos,
                GREATEST(SUM(CAST(ar.falto AS INTEGER)) - SUM(CAST(ar.fuga AS INTEGER)), 0) as faltas,
                SUM(CAST(ar.excusa AS INTEGER)) as excusas,
                SUM(CAST(ar.fuga AS INTEGER)) as fugas");

        $aprendices = DB::table('grupos as g')
            ->join('usuarios as u', 'u.id_usuario', '=', 'g.id_usuario')
            ->leftJoinSub($novedadesSub, 'nv', 'nv.id_usuario', '=', 'u.id_usuario')
            ->leftJoinSub($asistenciaSub, 'asist', 'asist.id_usuario', '=', 'u.id_usuario')
            ->leftJoin('deserciones as d', function ($join) {
                $join->on('d.id_usuario', '=', 'u.id_usuario')->where('d.status_at', 'A');
            })
            ->where('g.id_ficha_academica', $id_ficha_academica)
            ->where('g.status_at', 'A')
            ->where('u.status_at', 'A')
            ->select('u.id_usuario', 'u.nombre', 'u.apellido')
            ->selectRaw('COALESCE(nv.novedades, 0) as novedades')
            ->selectRaw('COALESCE(asist.inasistencias, 0) as inasistencias')
            ->selectRaw('COALESCE(asist.retardos, 0) as retardos')
            ->selectRaw('COALESCE(asist.faltas, 0) as faltas')
            ->selectRaw('COALESCE(asist.excusas, 0) as excusas')
            ->selectRaw('COALESCE(asist.fugas, 0) as fugas')
            ->selectRaw('(d.id_desercion IS NOT NULL) as desercion_activa')
            ->groupBy(
                'u.id_usuario',
                'u.nombre',
                'u.apellido',
                'nv.novedades',
                'asist.inasistencias',
                'asist.retardos',
                'asist.faltas',
                'asist.excusas',
                'asist.fugas',
                'd.id_desercion'
            )
            ->orderBy('u.apellido')
            ->orderBy('u.nombre')
            ->paginate(50);

        return view('fichaacademica.novedades', compact('fichaacademica', 'programas', 'aprendices'))
            ->with('i', (request()->input('page', 1) - 1) * $aprendices->perPage());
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
        $instructores = $this->queryFunctions->getUsuarioFiltradoRol('3');
        $fichaacademica->usermod_at = Auth::user()->id_usuario;
        $fichaacademica->updated_at = date('Y-m-d h:i:s');
        $fichaacademica->status_at = 'A';
        $programas = Programa::pluck('nombre', 'id_programa');
        return view('fichaacademica.create', compact('fichaacademica', 'programas','instructores'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        request()->validate(Fichaacademica::$rules_store);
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
        $instructores = $this->queryFunctions->getUsuarioFiltradoRol('3');
        $fichaacademica = Fichaacademica::where('id_ficha_academica', '=', $id_ficha_academica)->firstOrFail();
        $programas = Programa::pluck('nombre', 'id_programa');
        return view('fichaacademica.edit', compact('fichaacademica', 'programas', 'instructores'));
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
        request()->validate(Fichaacademica::$rules_edit);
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


    // Metodo para traer el archivo de excel y añadir a la base de datos todos los registros.
    public function df14(Request $request)
    {
        try {
            // El metodo validate me permite validar si el archivo es un archivo de excel, de no ser asi no continua con el proceso
            $request->validate([
                'file' => 'required|mimes:xls,xlsx'
            ]);
            // Convierto el archivo de excel en array y elimino las primeras 5 filas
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
            // Convertir datos a minuscula
            DB::statement('UPDATE ficha_import SET "SEDE" = LOWER("SEDE")');
            DB::statement('UPDATE ficha_import SET "REGIONAL" = LOWER("REGIONAL")');
            DB::statement('UPDATE ficha_import SET "ESTADO_FICHA" = LOWER("ESTADO_FICHA")');
            DB::statement('UPDATE ficha_import SET "PROGRAMA" = LOWER("PROGRAMA")');
            DB::statement('UPDATE ficha_import SET "NIVEL_DE_FORMACION" = LOWER("NIVEL_DE_FORMACION")');
            DB::statement('UPDATE ficha_import SET "TIPO_DOCUMENTO" = LOWER("TIPO_DOCUMENTO")');
            DB::statement('UPDATE ficha_import SET "NOMBRE" = LOWER("NOMBRE")');
            DB::statement('UPDATE ficha_import SET "PRIMER_APELLIDO" = LOWER("PRIMER_APELLIDO")');
            DB::statement('UPDATE ficha_import SET "SEGUNDO_APELLIDO" = LOWER("SEGUNDO_APELLIDO")');
            DB::statement('UPDATE ficha_import SET "ESTADO_APRENDIZ" = LOWER("ESTADO_APRENDIZ")');

            ///////// insertar usuarios /////////////////////////////////////////////////////////////////////////
            $ids_usuarios = DB::table('usuarios')->pluck('id_usuario');
            $documentoId = DB::table('ficha_import')->where('ESTADO_FICHA', 'en ejecucion')->orWhere('ESTADO_FICHA', 'creada')->pluck('NUMERO_DOCUMENTO');
            // Guardo los documentos que no existen en una variable
            $idNoExsistente = $documentoId->diff($ids_usuarios);
            // Guarda los elementos que existen en una variable
            $existentes = $documentoId->intersect($ids_usuarios);
            if (!empty($existentes)) {
                // Cambio el estado de los usuarios existentes
                foreach ($existentes as $usuarioExistente) {
                    DB::statement("UPDATE usuarios SET status_at = 'A' WHERE id_usuario = '$usuarioExistente'");
                }
            }
            if (!empty($idNoExsistente)) {
                foreach ($idNoExsistente as  $usuarioNuevo) {
                    DB::statement("INSERT INTO usuarios ( id_usuario, id_rol, nombre, apellido, correo, telefono, direccion, usermod_at, status_at, created_at, updated_at)
                    SELECT \"NUMERO_DOCUMENTO\", 4, \"NOMBRE\", CONCAT(\"PRIMER_APELLIDO\", ' ', \"SEGUNDO_APELLIDO\"), NULL, NULL, NULL, '75084677', 'A', now(), now()
                    FROM ficha_import WHERE \"NUMERO_DOCUMENTO\" = '$usuarioNuevo'
                    ON CONFLICT (id_usuario) DO UPDATE SET
                        id_rol = EXCLUDED.id_rol,
                        nombre = EXCLUDED.nombre,
                        apellido = EXCLUDED.apellido,
                        status_at = 'A',
                        updated_at = now()");
                }
            }

            /////////// Insertar area ///////////////////////////////////////////////////////////////////////////
            $id_area = DB::table('areas')->distinct()->pluck('id_area');
            $id_sede = DB::table('ficha_import')->where('ESTADO_FICHA', 'en ejecucion')->distinct()->pluck('CODIGO_SEDE');

            // Guardo las sedes que no existen en la base de datos segun el id del area
            $sedes_no_exsistente = $id_sede->diff($id_area);
            // Guarda los elementos que existen en una variable
            $sedes_existentes = $id_sede->intersect($id_area);

            if (!empty($sedes_no_exsistente)) {
                foreach ($sedes_no_exsistente as $nueva_sede) {
                    DB::statement("INSERT INTO areas(id_area, nombre, descripcion, usermod_at, status_at, created_at, updated_at)
                    SELECT DISTINCT CAST(\"CODIGO_SEDE\" AS INTEGER), \"SEDE\", \"SEDE\", '75084677', 'A', now(), now() FROM ficha_import WHERE \"CODIGO_SEDE\" = '$nueva_sede'");
                }
            }
            if (!empty($sedes_existentes)) {
                foreach ($sedes_existentes as $sede_existente) {
                    DB::statement("UPDATE areas SET status_at = 'A' WHERE id_area = CAST('$sede_existente' AS INTEGER)");
                }
            }
            $id_programa = DB::table('programas')->pluck('id_programa');
            $id_programa_df14 = DB::table('ficha_import')
                ->whereIn('ESTADO_FICHA', ['en ejecucion', 'creada'])
                ->select('CODIGO_PROGRAMA')
                ->distinct()
                ->pluck('CODIGO_PROGRAMA');
            // Guardo llos programas que no existen en la base de datos segun el id
            $programa_no_exsistente = $id_programa_df14->diff($id_programa);
            // Guarda los elementos que existen en una variable
            $programa_existentes = $id_programa_df14->intersect($id_programa);
            if (!empty($programa_no_exsistente)) {
                foreach ($programa_no_exsistente as $nuevo_programa) {
                    DB::statement("INSERT INTO programas (id_programa, id_area, nombre, descripcion, coordinador,usermod_at, status_at, created_at, updated_at)
                    SELECT DISTINCT CAST(\"CODIGO_PROGRAMA\" AS INTEGER), CAST(\"CODIGO_SEDE\" AS INTEGER), \"PROGRAMA\", \"PROGRAMA\", 'nini', '75084677', 'A', now(), now() FROM ficha_import WHERE \"CODIGO_PROGRAMA\" = '$nuevo_programa'");
                }
            }
            if (!empty($programa_existentes)) {
                foreach ($programa_existentes as $programa_existente) {
                    DB::statement("UPDATE programas SET status_at = 'A' WHERE id_programa = CAST('$programa_existente' AS INTEGER)");
                }
            }

            // Resincronizar la secuencia de grupos: el CRUD histórico asignó ids manuales
            // y pudo dejar grupos_id_grupo_seq por detrás de MAX(id_grupo).
            if (DB::connection()->getDriverName() === 'pgsql') {
                DB::statement("SELECT setval(pg_get_serial_sequence('grupos', 'id_grupo'), COALESCE((SELECT MAX(id_grupo) FROM grupos), 0))");
            }

            //////////////////////// Insertar ficha y grupo //////////////////////////////////////////////////////////////
            $id_ficha_academica = DB::table('fichaacademicas')->pluck('id_ficha_academica');
            $id_ficha_df14 = DB::table('ficha_import')
                ->whereIn('ESTADO_FICHA', ['en ejecucion', 'creada'])
                ->select('FICHA')
                ->distinct()
                ->pluck('FICHA');
            // Guardo las fichas que no existen en ua variable
            $ficha_no_exsistente = $id_ficha_df14->diff($id_ficha_academica);
            if (!empty($id_ficha_academica)) {
                foreach ($id_ficha_academica as $ficha_existente) {
                    // En esta variable almaceno los aprendices del import que estan en el sistema y los posibles nuevos integrantes
                    $aprendices_ficha_existente_import = DB::table("ficha_import")->where('FICHA', $ficha_existente)->distinct()->pluck('NUMERO_DOCUMENTO');
                    //traigo los aprendices de la ficha ya existente
                    $aprendices_ficha_existente_sistema = DB::table("grupos")->where('id_ficha_academica', $ficha_existente)->distinct()->pluck('id_usuario');
                    // traigo la diferencia entre estas dos fichas en funcion de los aprendices para solo añadir al grupo los aprendices que quedan como nuevos en la ficha.
                    $aprendices_nuevos = $aprendices_ficha_existente_import->diff($aprendices_ficha_existente_sistema);
                    if (!empty($aprendices_nuevos)) {
                        foreach ($aprendices_nuevos as $id_usuario_nuevo_grupo_existente) {
                            $exists = DB::table('grupos')
                                ->where('id_usuario', $id_usuario_nuevo_grupo_existente)
                                ->where('id_ficha_academica', $ficha_existente)
                                ->exists();
                            if (!$exists) {
                                DB::statement("INSERT INTO grupos (id_ficha_academica, id_usuario, usermod_at, status_at, created_at, updated_at)
                                SELECT B.id_ficha_academica, A.\"NUMERO_DOCUMENTO\", '75084677', 'A', now(), now()
                                FROM ficha_import A
                                INNER JOIN fichaacademicas B ON CAST(B.id_ficha_academica AS VARCHAR) = A.\"FICHA\"
                                WHERE A.\"ESTADO_APRENDIZ\" = 'formacion' AND B.status_at = 'A' AND A.\"NUMERO_DOCUMENTO\" = '$id_usuario_nuevo_grupo_existente'");
                            }
                        }
                    }
                }
            }

            if (!empty($ficha_no_exsistente)) {
                foreach ($ficha_no_exsistente as $nueva_ficha) {
                    // Sentencia SQL para la cracion de una nueva ficha dentro del sistema.
                    DB::statement("INSERT INTO fichaacademicas (id_ficha_academica, id_programa, finicio, ffin, descripcion, usermod_at, status_at, created_at, updated_at)
                    SELECT DISTINCT CAST(\"FICHA\" AS INTEGER), CAST(\"CODIGO_PROGRAMA\" AS INTEGER), now(), now(), \"PROGRAMA\", '75084677', 'A', now(), now() FROM ficha_import WHERE \"FICHA\" = '$nueva_ficha'");
                    // traigo todos los aprendices de la ficha que creé y los almaceno en una colleccion
                    $aprendices_ficha_nueva = DB::table("ficha_import")->where('FICHA', $nueva_ficha)->pluck('NUMERO_DOCUMENTO');

                    foreach ($aprendices_ficha_nueva as $id_usuario_grupo) {
                        DB::statement("INSERT INTO grupos (id_ficha_academica, id_usuario, usermod_at, status_at, created_at, updated_at)
                                    SELECT B.id_ficha_academica, A.\"NUMERO_DOCUMENTO\", '75084677', 'A', now(), now()
                                    FROM ficha_import A
                                    INNER JOIN fichaacademicas B ON CAST(B.id_ficha_academica AS VARCHAR) = A.\"FICHA\"
                                    WHERE A.\"ESTADO_APRENDIZ\" = 'formacion' AND B.status_at = 'A' AND A.\"NUMERO_DOCUMENTO\" = '$id_usuario_grupo' ");
                    }
                }
            }

            //////////////////////// Regularizacion de datos duplicados en grupos para fichas academicas ///////////////////////////////////////////////
            DB::statement("DELETE FROM grupos t1
            USING grupos t2
            WHERE t1.id_grupo > t2.id_grupo AND t1.id_ficha_academica = t2.id_ficha_academica AND t1.id_usuario = t2.id_usuario");

            //////////////////////// Formato al contenido para datos cargados ///////////////////////////////////////////////
            /* Area */
            DB::statement("UPDATE areas SET nombre = INITCAP(nombre)");
            DB::statement("UPDATE areas SET descripcion = INITCAP(descripcion)");

            /* Programas */
            DB::statement("UPDATE programas SET nombre = INITCAP(nombre)");
            DB::statement("UPDATE programas SET descripcion = INITCAP(descripcion)");

            /* Nombre y apellidos de usuario */
            DB::statement("UPDATE usuarios SET nombre = INITCAP(nombre)");
            DB::statement("UPDATE usuarios SET apellido = INITCAP(apellido)");

            return redirect()->route('fichaacademicas.index')->with('success', 'Actualización de formato DF-14 exitos');
        } catch (\Throwable $th) {
            return redirect::back()->with('error', 'Error al cargar DF-14' . $th->getMessage())->withInput();
        }
    }
}
