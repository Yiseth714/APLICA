<?php

namespace App\Http\Controllers;

use App\Models\Novedade;
use App\Models\Tiponovedade;
use App\Models\Asistencia;
use App\Models\Ambiente;
use App\Models\Fichaacademica;
use App\Models\Grupo;
use App\Models\Usuario;
use App\Models\RepositorySql as Sql;
use App\Helpers\QueryFunctions;
use App\Http\Repository\RepositorySql;
use App\Models\Documento;
use App\Notifications\NovedadAprendiz;
use App\Notifications\NovedadCoordinacion;
use App\Notifications\NovedadCoordinador;
use App\Notifications\NovedadInstructor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use App\Services\DocumentoService;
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
        //Codigo de validación de acceso al modulo y formulario
        /*********************************************************************************/
        $active_user = Auth::user()->id_usuario;
        $id_rol = $this->queryFunctions->getPerfil_id($active_user);
        if ($id_rol === null) return redirect()->route('home')->with('info', 'ACCESO DENEGADO: Su perfil no tiene permisos de acceso para este módulo.');

        $acceso = $this->queryFunctions->getValidarAccesoModulo($id_rol->id_rol, '2000');
        if ($acceso === 0) return redirect()->route('home')->with('info', 'ACCESO DENEGADO: Su perfil no tiene permisos de accceso para este módulo.');

        else{
            $acceso = $this->queryFunctions->getValidarAccesoFormulario($id_rol->id_rol, '2600');
            if ($acceso === 0) return redirect()->route('home')->with('info', 'ACCESO DENEGADO: Su perfil no tiene acceso para este recurso.');
        }
        /*********************************************************************************/

        $class = Novedade::class;
        $table = 'novedades';
        $table1 = 'fichaacademicas';
        $userModAtList              = $this->queryFunctions->getUsermodAt($class, $table);
        $novedadesList              = $this->queryFunctions->getNovedades();
        $tipoNovedadList            = $this->queryFunctions->getTipoNovedadNovedades($class, $table);
        $categoriasList             = $this->queryFunctions->getCategoriasNovedades($class, $table);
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

        return view('novedade.index', compact('fichasAcademicasList', 'usuariosList', 'asisteciasNovedadesList', 'categoriasList', 'tipoNovedadList', 'novedades', 'novedadesList', 'userModAtList'))->with('i', (request()->input('page', 1) - 1) * $novedades->perPage());
    }

    public function create()
    {
        $titulo = '';
        $novedade = new Novedade();
        $documento = new Documento();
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
        $rules = [
            'id_tipo_novedad' => 'required',
            'categoria' => 'required',
            'id_usuario' => 'required',
            'justificacion' => 'required',
            'id_ficha_academica' => 'required',
            'fechadia' => 'required',
            'id_asistencia' => 'required',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $id_asistencia = '';
        // Una ficha puede tener varias asistencias el mismo día, así que la
        // novedad se archiva en la sesión que eligió el usuario. Se valida que
        // esa sesión pertenezca realmente a la ficha y fecha indicadas.
        $asistencia = Asistencia::where('id_asistencia', '=', $request->id_asistencia)
            ->where('id_ficha_academica', '=', $request->id_ficha_academica)
            ->where('fecha', '=', $request->fechadia)
            ->first();

        if ($asistencia !== null) {

            $id_asistencia  = $asistencia->id_asistencia;

            $id_novedad = Sql::getMaxId('novedades', 'id_novedad');
            while (Novedade::where('id_novedad', $id_novedad)->exists()) {
                $id_novedad++;
            }

            // El documento es opcional: se guarda de forma permanente si se adjunta archivo.
            $id_documento = null;
            if ($request->hasFile('file')) {
                $doc = DocumentoService::guardarArchivo(
                    $request->file('file'),
                    $request->id_usuario,
                    'ASI',
                    null,
                    $request->status_at ?: 'A'
                );
                $id_documento = $doc->id_documento;
            }

            // El creador se toma de la sesión activa y se persiste de forma
            // permanente. No se reutiliza usermod_at porque ese campo se
            // sobrescribe con cada edición.
            $auth = Auth::user();
            $perfilCreador = $auth ? $auth->usuario : null;
            $nombreCreador = $perfilCreador
                ? trim(($perfilCreador->nombre ?? '') . ' ' . ($perfilCreador->apellido ?? ''))
                : trim((string) ($auth->name ?? ''));

            $novedade = Novedade::create([
                'id_novedad' => $id_novedad,
                'id_tipo_novedad' => $request->id_tipo_novedad,
                'categoria' => $request->categoria,
                'id_asistencia' => $id_asistencia,
                'id_usuario' => $request->id_usuario,
                'justificacion' => $request->justificacion,
                'id_documento' => $id_documento,
                'id_creador' => $auth->id_usuario ?? null,
                'nombre_creador' => $nombreCreador !== '' ? $nombreCreador : null,
                'usermod_at' => $auth->id_usuario ?? null,
                'status_at' => $request->status_at,
                'updated_at' => date('Y-m-d h:i:s'), // Utiliza Carbon para obtener la fecha y hora actual
                // Resto de los campos de Novedad
            ]);

            // Notificar por correo. Siempre se intentan dos envíos independientes:
            // uno al aprendiz destinatario y una copia a coordinación, de modo que ningún
            // caso quede sin registro aunque el aprendiz no tenga correo válido.
            // Un fallo de correo nunca debe bloquear ni revertir la novedad ya registrada.
            $usuario = Usuario::find($request->id_usuario);
            $tipoNovedad = Tiponovedade::where('id_tipo_novedad', $request->id_tipo_novedad)->first();
            $ficha = Fichaacademica::where('id_ficha_academica', $request->id_ficha_academica)->first();

            $advertencias = [];
            $notificadoAprendiz = false;
            $notificadoCoordinacion = false;
            $notificadoInstructor = false;
            $notificadoCoordinador = false;

            // 1) Aprendiz destinatario.
            $correoAprendiz = trim((string) ($usuario->correo ?? ''));

            if ($usuario && filter_var($correoAprendiz, FILTER_VALIDATE_EMAIL)) {
                try {
                    Notification::route('mail', $correoAprendiz)
                        ->notify(new NovedadAprendiz($novedade, $usuario, $asistencia, $tipoNovedad, $ficha));

                    $notificadoAprendiz = true;
                    Log::info('Notificación de novedad enviada al aprendiz.', [
                        'id_novedad' => $novedade->id_novedad,
                        'id_usuario' => $usuario->id_usuario,
                        'correo' => $correoAprendiz,
                    ]);
                } catch (\Throwable $e) {
                    $advertencias[] = 'No se pudo enviar el correo al aprendiz (' . $e->getMessage() . ').';

                    Log::error('Falló el envío del correo de novedad al aprendiz.', [
                        'id_novedad' => $novedade->id_novedad,
                        'id_usuario' => $usuario->id_usuario,
                        'correo' => $correoAprendiz,
                        'excepcion' => $e->getMessage(),
                    ]);
                }
            } else {
                $advertencias[] = 'El aprendiz no tiene un correo electrónico registrado en el sistema.';

                Log::warning('Novedad creada sin notificación al aprendiz: correo ausente o inválido.', [
                    'id_novedad' => $novedade->id_novedad,
                    'id_usuario' => $request->id_usuario,
                    'correo' => $correoAprendiz,
                ]);
            }

            // 2) Copia a coordinación, independientemente del correo del aprendiz.
            $correosCoordinacion = config('notificaciones.novedades.correos_coordinacion', ['contactocai@sena.edu.co']);

            if (empty($correosCoordinacion)) {
                $advertencias[] = 'No hay correos de coordinación configurados, por lo que no se envió la copia.';

                Log::warning('Novedad creada sin copia a coordinación: la lista de correos está vacía.', [
                    'id_novedad' => $novedade->id_novedad,
                ]);
            } else {
                try {
                    // Si el usuario no llegara a existir, la copia se envía igual
                    // con un objeto vacío para que coordinación nunca se quede sin registro.
                    Notification::route('mail', $correosCoordinacion)
                        ->notify(new NovedadCoordinacion($novedade, $usuario ?? new Usuario, $asistencia, $tipoNovedad, $ficha));

                    $notificadoCoordinacion = true;
                    Log::info('Copia de la novedad enviada a coordinación.', [
                        'id_novedad' => $novedade->id_novedad,
                        'correos' => $correosCoordinacion,
                    ]);
                } catch (\Throwable $e) {
                    $advertencias[] = 'No se pudo enviar la copia a coordinación (' . $e->getMessage() . ').';

                    Log::error('Falló el envío de la copia de novedad a coordinación.', [
                        'id_novedad' => $novedade->id_novedad,
                        'correos' => $correosCoordinacion,
                        'excepcion' => $e->getMessage(),
                    ]);
                }
            }

            // 3) Copia al usuario que registra la novedad (instructor con sesión
            //    iniciada). Se toma el correo de la cuenta de acceso, que existe
            //    incluso cuando el usuario no tiene fila en "usuarios".
            $correoInstructor = config('notificaciones.novedades.copiar_instructor')
                ? trim((string) (Auth::user()->email ?? ''))
                : '';

            if ($correoInstructor === '') {
                // Copia opcional desactivada o sin correo: no se registra en las
                // advertencias para no degradar el mensaje de éxito.
                Log::warning('Novedad creada sin copia al instructor: función desactivada o cuenta sin correo.', [
                    'id_novedad' => $novedade->id_novedad,
                ]);
            } else {
                try {
                    Notification::route('mail', $correoInstructor)
                        ->notify(new NovedadInstructor($novedade, $usuario ?? new Usuario, $asistencia, $tipoNovedad, $ficha));

                    $notificadoInstructor = true;
                    Log::info('Copia de la novedad enviada al instructor.', [
                        'id_novedad' => $novedade->id_novedad,
                        'correo' => $correoInstructor,
                    ]);
                } catch (\Throwable $e) {
                    $advertencias[] = 'No se pudo enviar la copia al instructor (' . $e->getMessage() . ').';

                    Log::error('Falló el envío de la copia de novedad al instructor.', [
                        'id_novedad' => $novedade->id_novedad,
                        'correo' => $correoInstructor,
                        'excepcion' => $e->getMessage(),
                    ]);
                }
            }

            // 4) Copia fija al coordinador/a para el tipo de novedad configurado
            //    ("LLamado de Atención Dos"). Hereda el cuerpo de la copia a
            //    coordinación, que ya informa si el aprendiz recibió el correo.
            $idTipoNovedad = (int) $novedade->id_tipo_novedad;
            $tiposCopiaCoordinador = config('notificaciones.novedades.tipos_copia_coordinador', [116]);
            $correoCoordinador = config('notificaciones.novedades.correo_coordinador');

            if (in_array($idTipoNovedad, $tiposCopiaCoordinador, true)) {
                if (!$correoCoordinador) {
                    $advertencias[] = 'No hay correo de coordinador/a configurado para este tipo de novedad.';

                    Log::warning('Novedad creada sin copia al coordinador/a: correo no configurado.', [
                        'id_novedad' => $novedade->id_novedad,
                    ]);
                } elseif ($correoInstructor !== '' && strcasecmp($correoCoordinador, $correoInstructor) === 0 && $notificadoInstructor) {
                    // Evita enviar dos correos al mismo buzón cuando el
                    // instructor que registra es también el coordinador/a.
                    $notificadoCoordinador = true;

                    Log::info('Copia al coordinador/a omitida: coincide con el instructor ya notificado.', [
                        'id_novedad' => $novedade->id_novedad,
                        'correo' => $correoCoordinador,
                    ]);
                } else {
                    try {
                        Notification::route('mail', $correoCoordinador)
                            ->notify(new NovedadCoordinador($novedade, $usuario ?? new Usuario, $asistencia, $tipoNovedad, $ficha));

                        $notificadoCoordinador = true;
                        Log::info('Copia de la novedad enviada al coordinador/a.', [
                            'id_novedad' => $novedade->id_novedad,
                            'correo' => $correoCoordinador,
                        ]);
                    } catch (\Throwable $e) {
                        $advertencias[] = 'No se pudo enviar la copia al coordinador/a (' . $e->getMessage() . ').';

                        Log::error('Falló el envío de la copia de novedad al coordinador/a.', [
                            'id_novedad' => $novedade->id_novedad,
                            'correo' => $correoCoordinador,
                            'excepcion' => $e->getMessage(),
                        ]);
                    }
                }
            }

            if ($notificadoAprendiz && $notificadoCoordinacion && $notificadoInstructor) {
                $mensaje = 'Novedad registrada exitosamente. Se notificó al aprendiz, a coordinación y al instructor.';
                $tipoAlerta = 'success';
            } elseif ($notificadoCoordinacion && !$notificadoAprendiz && $notificadoInstructor) {
                $mensaje = 'Novedad registrada exitosamente. Se notificó a coordinación y al instructor (el aprendiz no cuenta con correo registrado).';
                $tipoAlerta = 'success';
            } elseif ($notificadoCoordinacion && $notificadoAprendiz) {
                $mensaje = 'Novedad registrada exitosamente. Se notificó al aprendiz y se envió copia a coordinación.';
                $tipoAlerta = 'success';
            } elseif ($notificadoCoordinacion && !$notificadoAprendiz) {
                $mensaje = 'Novedad registrada exitosamente. Se notificó a coordinación (el aprendiz no cuenta con correo registrado).';
                $tipoAlerta = 'success';
            } else {
                $mensaje = 'Novedad registrada. Observaciones en el envío de correos: ' . implode(' ', $advertencias);
                $tipoAlerta = 'warning';
            }

            if ($notificadoCoordinador) {
                $mensaje .= ' Además, se envió copia al coordinador/a.';
            }

            if (in_array($idTipoNovedad, $tiposCopiaCoordinador, true) && !$notificadoCoordinador) {
                $tipoAlerta = 'warning';
                $mensaje = 'Novedad registrada. Observaciones en el envío de correos: ' . implode(' ', $advertencias);
            }

            return redirect()->route('novedades.index')
                ->with($tipoAlerta, $mensaje);
        } else {
            return redirect()->route('novedades.index')->with('danger', 'FALLO: La sesión de asistencia seleccionada no pertenece a esa ficha o a esa fecha.');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id_novedad)
    {
        $novedade = Novedade::with(['creador', 'usuarios', 'asistencia'])
            ->where('id_novedad', '=', $id_novedad)
            ->firstOrFail();
        $tiponovedade = Tiponovedade::pluck('nombre', 'id_tipo_novedad');
        $documento = $novedade->id_documento ? Documento::find($novedade->id_documento) : $this->queryFunctions->getDocumentoPorNovedad($id_novedad);

        return view('novedade.show', compact('novedade', 'tiponovedade', 'documento'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id_novedad)
    {
        $titulo = 'EDITAR NOVEDAD';
        $novedade = Novedade::where('id_novedad', '=', $id_novedad)->firstOrFail();
        $tiponovedade = Tiponovedade::pluck('nombre', 'id_tipo_novedad');
        $documento = $novedade->id_documento ? Documento::find($novedade->id_documento) : $this->queryFunctions->getDocumentoPorNovedad($id_novedad);

        return view('novedade.edit', compact('novedade', 'tiponovedade', 'documento'));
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
        $rules = [
            'id_tipo_novedad' => 'required',
            'categoria' => 'required',
            'id_usuario' => 'required',
            'justificacion' => 'required',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $novedade = Novedade::where('id_novedad', '=', $id_novedad)->firstOrFail();
        $id_documento = $novedade->id_documento;

        if ($request->hasFile('file')) {
            $doc = DocumentoService::guardarArchivo(
                $request->file('file'),
                $request->id_usuario ?: $novedade->id_usuario,
                'ASI',
                null,
                $request->status_at ?: 'A'
            );
            $id_documento = $doc->id_documento;
        }

        $datosForm = $request->except(['_token', '_method', 'file', 'oldFile', 'id_creador', 'nombre_creador']);
        $datosForm['id_documento'] = $id_documento;
        $datosForm['usermod_at'] = Auth::user()->id_usuario;
        $datosForm['updated_at'] = \Carbon\Carbon::now();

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

    /**
     * Fichas académicas activas para el Select2 del formulario de novedades.
     *
     * Devuelve paginación para que Select2 cargue el siguiente bloque al hacer scroll
     * y así queden accesibles las ~550 fichas activas sin payloads grandes.
     */
    public function getFichasSelect2(Request $request)
    {
        $search = $request->input('q');
        $page = max(1, (int) $request->input('page', 1));

        $data = Fichaacademica::where('status_at', 'A')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('id_ficha_academica', 'LIKE', '%' . $search . '%')
                        ->orWhere('descripcion', 'LIKE', '%' . $search . '%');
                });
            })
            ->orderBy('id_ficha_academica')
            ->paginate(20, ['*'], 'page', $page);

        $results = [];
        foreach ($data as $item) {
            $results[] = [
                'id' => $item->id_ficha_academica,
                'text' => '( ' . $item->id_ficha_academica . ' ) - ' . $item->descripcion,
            ];
        }

        return response()->json([
            'results' => $results,
            'pagination' => [
                'more' => $data->hasMorePages(),
            ],
        ]);
    }

    /**
     * Resuelve el texto de una ficha para repoblarla tras un error de validación.
     */
    public function getFichaSelect2(Request $request)
    {
        $id = $request->input('id');
        $item = Fichaacademica::where('id_ficha_academica', $id)
            ->where('status_at', 'A')
            ->first();

        if ($item) {
            return response()->json([
                'id' => $item->id_ficha_academica,
                'text' => '( ' . $item->id_ficha_academica . ' ) - ' . $item->descripcion,
            ]);
        }

        return response()->json(null);
    }

    /**
     * Aprendices activos de una ficha académica para el Select2 de novedades.
     */
    public function getAprendicesSelect2(Request $request)
    {
        $id_ficha_academica = $request->input('id_ficha_academica');
        $search = $request->input('q');

        if (empty($id_ficha_academica)) {
            return response()->json([]);
        }

        $data = Grupo::where('grupos.id_ficha_academica', $id_ficha_academica)
            ->where('grupos.status_at', 'A')
            ->join('usuarios', 'usuarios.id_usuario', '=', 'grupos.id_usuario')
            ->where('usuarios.status_at', 'A')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('usuarios.id_usuario', 'LIKE', '%' . $search . '%')
                        ->orWhere('usuarios.nombre', 'LIKE', '%' . $search . '%')
                        ->orWhere('usuarios.apellido', 'LIKE', '%' . $search . '%');
                });
            })
            ->orderBy('usuarios.apellido')
            ->orderBy('usuarios.nombre')
            ->paginate(20);

        $results = [];
        foreach ($data as $item) {
            $results[] = [
                'id' => $item->id_usuario,
                'text' => '( ' . $item->id_usuario . ' ) - ' . $item->nombre . ' ' . $item->apellido,
            ];
        }

        return response()->json($results);
    }

    /**
     * Sesiones (asistencias) de una ficha en una fecha concreta.
     *
     * Una ficha puede tener más de una asistencia por día, así que la novedad
     * ya no puede resolverse con ficha + fecha: hay que elegir en cuál de las
     * sesiones ocurrió.
     */
    public function getAsistenciasSelect2(Request $request)
    {
        $id_ficha_academica = $request->input('id_ficha_academica');
        $fecha = $request->input('fecha');

        if (empty($id_ficha_academica) || empty($fecha)) {
            return response()->json([]);
        }

        $ambientes = Ambiente::pluck('nombre', 'id_ambiente');

        $data = Asistencia::where('id_ficha_academica', $id_ficha_academica)
            ->where('fecha', $fecha)
            ->orderBy('hinicio')
            ->orderBy('id_asistencia')
            ->get(['id_asistencia', 'hinicio', 'hfin', 'id_ambiente', 'status_at']);

        $results = [];
        foreach ($data as $item) {
            $ambiente = $ambientes[$item->id_ambiente] ?? 'Sin ambiente';
            $results[] = [
                'id' => $item->id_asistencia,
                'text' => trim(($item->hinicio ?? '') . ' - ' . ($item->hfin ?? '') . ' | ' . $ambiente)
                    . ($item->status_at === 'A' ? '' : ' (inactiva)'),
            ];
        }

        return response()->json($results);
    }
}
