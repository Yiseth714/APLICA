<?php

namespace App\Http\Controllers;

use App\Models\Desercione;
use App\Models\RepositorySql as Sql;
use App\Helpers\QueryFunctions;
use App\Http\Repository\RepositorySql;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Debug_Structure as st;
use App\Models\Usuario;
use App\Notifications\RutaDesercion;
use App\Notifications\RutaDesercionInterna;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;

/**
 * Class DesercioneController
 * @package App\Http\Controllers
 */
class DesercioneController extends Controller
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

        $active_user = Auth::user()->id_usuario;
        $pefil_user = Sql::getPerfil($active_user);

        foreach ($pefil_user as $perfil) {
            if (($perfil->nombre === 'Administrador') || ($perfil->nombre === 'Coordinador') ) {

                $class                  = Desercione::class;
                $table                  = 'deserciones';
                $userModAtList          = $this->queryFunctions->getUsermodAt($class, $table);
                $desercionesList        = $this->queryFunctions->getDeserciones();

                $usermod_at         = isset($_GET['usermod_at']) ? $_GET['usermod_at'] : '';
                $status_at          = isset($_GET['status_at']) ? $_GET['status_at'] : 'A';

                $deserciones = $class::when($usermod_at, function ($query) use ($usermod_at) {
                    return $query->orWhere('usermod_at', $usermod_at);
                })
                    ->when($status_at, function ($query) use ($status_at) {
                        return $query->orWhere('status_at', $status_at);
                    })

                    ->where('status_at', 'A')
                    ->paginate();

                return view('desercione.index', compact('deserciones', 'userModAtList', 'desercionesList'))
                    ->with('i', (request()->input('page', 1) - 1) * $deserciones->perPage());
            } else {
                return view('home');
            }
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function create(Request $request)
    {
        $idUsuario = $request->input('id_usuario');
        $deserciones = new Desercione();
        $deserciones->id_desercion = Sql::getMaxId('deserciones', 'id_desercion');
        $deserciones->usermod_at = Auth::user()->id_usuario;
        $deserciones->updated_at = date('Y-m-d h:i:s');
        $deserciones->status_at = 'A';
        $deserciones->id_usuario = $idUsuario;
        $data = $this->queryFunctions->getValidarDesercionUsuario($idUsuario);
        $usuario_grupo = Usuario::selectRaw("CONCAT(id_usuario, ' - ', ' ', nombre, ' ', apellido) AS nombre_completo, id_usuario")
            ->pluck('nombre_completo', 'id_usuario');

        if ($data !== null && $data->id_usuario == $idUsuario) {
            $idAsistencia = request('id_asistencia');
            return redirect()->route('asistencias.edit', ['asistencia' => $idAsistencia])
                ->with('danger', 'El aprendiz ya cuenta con ruta de deserción registrada en esta asistencia.');
        } else {
            return view('desercione.create', compact('deserciones', 'idUsuario', 'data', 'usuario_grupo'));
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // Validar los datos del request
        $validatedData = $request->validate(Desercione::$rules_create);

        // Obtener el próximo ID (asumiendo que Sql::getMaxId funciona correctamente)
        $validatedData['id_desercion'] = Sql::getMaxId('deserciones', 'id_desercion');

        // Crear el registro con los datos validados
        // dd($validatedData);
        $deserciones = Desercione::create($validatedData);

        // Notificaciones por correo. Se intentan envíos independientes: uno al
        // aprendiz y una copia interna (coordinación y personal encargado). La
        // copia interna se envía siempre, exista o no un correo válido en el
        // aprendiz, para que ningún caso quede sin registro aunque el aprendiz
        // no cuente con correo. Un fallo de correo nunca debe bloquear ni
        // revertir la ruta de deserción ya registrada.
        $aprendiz = Usuario::find($request->id_usuario);
        $ficha = $aprendiz ? $aprendiz->grupos()->where('status_at', 'A')->first() : null;

        $advertencias = [];
        $notificadoAprendiz = false;
        $notificadoInterno = false;

        // 1) Aprendiz destinatario.
        $correoAprendiz = trim((string) ($aprendiz->correo ?? ''));

        if ($aprendiz && filter_var($correoAprendiz, FILTER_VALIDATE_EMAIL)) {
            try {
                Notification::route('mail', $correoAprendiz)
                    ->notify(new RutaDesercion($deserciones, $aprendiz, $ficha));

                $notificadoAprendiz = true;
                Log::info('Notificación de ruta de deserción enviada al aprendiz.', [
                    'id_desercion' => $deserciones->id_desercion,
                    'id_usuario' => $aprendiz->id_usuario,
                    'correo' => $correoAprendiz,
                ]);
            } catch (\Throwable $e) {
                $advertencias[] = 'No se pudo enviar el correo al aprendiz (' . $e->getMessage() . ').';

                Log::error('Falló el envío del correo de ruta de deserción al aprendiz.', [
                    'id_desercion' => $deserciones->id_desercion,
                    'id_usuario' => $aprendiz->id_usuario,
                    'correo' => $correoAprendiz,
                    'excepcion' => $e->getMessage(),
                ]);
            }
        } else {
            $advertencias[] = 'El aprendiz no tiene un correo electrónico registrado en el sistema.';

            Log::warning('Ruta de deserción creada sin notificación al aprendiz: correo ausente o inválido.', [
                'id_desercion' => $deserciones->id_desercion,
                'id_usuario' => $request->id_usuario,
                'correo' => $correoAprendiz,
            ]);
        }

        // 2) Copia interna combinada: coordinación + personal encargado.
        $correosInternos = array_values(array_unique(array_merge(
            config('notificaciones.desercion.correos_coordinacion', ['contactocai@sena.edu.co']),
            config('notificaciones.desercion.correos_encargados', ['pagonzales@sena.edu.co'])
        )));

        if (empty($correosInternos)) {
            $advertencias[] = 'No hay correos internos configurados (coordinación/encargados), por lo que no se envió la copia.';

            Log::warning('Ruta de deserción creada sin copia interna: la lista de correos está vacía.', [
                'id_desercion' => $deserciones->id_desercion,
            ]);
        } else {
            try {
                // Si el aprendiz no existiera, la copia se envía igual con un
                // objeto vacío para que coordinación nunca se quede sin registro.
                Notification::route('mail', $correosInternos)
                    ->notify(new RutaDesercionInterna($deserciones, $aprendiz ?? new Usuario, $ficha));

                $notificadoInterno = true;
                Log::info('Copia de la ruta de deserción enviada a coordinación y encargados.', [
                    'id_desercion' => $deserciones->id_desercion,
                    'correos' => $correosInternos,
                ]);
            } catch (\Throwable $e) {
                $advertencias[] = 'No se pudo enviar la copia interna (' . $e->getMessage() . ').';

                Log::error('Falló el envío de la copia de ruta de deserción a coordinación/encargados.', [
                    'id_desercion' => $deserciones->id_desercion,
                    'correos' => $correosInternos,
                    'excepcion' => $e->getMessage(),
                ]);
            }
        }

        if ($notificadoAprendiz && $notificadoInterno) {
            $mensaje = 'Ruta de deserción creada correctamente. Se notificó al aprendiz y se envió copia a coordinación y personal encargado.';
            $tipoAlerta = 'success';
        } elseif ($notificadoInterno && !$notificadoAprendiz) {
            $mensaje = 'Ruta de deserción creada correctamente. Se notificó a coordinación y personal encargado (el aprendiz no cuenta con correo registrado).';
            $tipoAlerta = 'success';
        } else {
            $mensaje = 'Ruta de deserción creada. Observaciones en el envío de correos: ' . implode(' ', $advertencias);
            $tipoAlerta = 'warning';
        }

        // Redireccionar con mensaje de resultado
        return redirect()->route('asistencias.edit', $request->id_asistencia)
            ->with($tipoAlerta, $mensaje);
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id_desercion)
    {
        $deserciones = Desercione::where('id_desercion', '=', $id_desercion)->firstOrFail();
        $usuario_grupo = Usuario::selectRaw("CONCAT(id_usuario, ' - ', ' ', nombre, ' ', apellido) AS nombre_completo, id_usuario")
            ->pluck('nombre_completo', 'id_usuario');

        return view('desercione.show', compact('deserciones', 'usuario_grupo'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id_desercion)
    {
        $titulo = '';
        $deserciones = Desercione::where('id_desercion', '=', $id_desercion)->firstOrFail();
        $usuario_grupo = Usuario::selectRaw("CONCAT(id_usuario, ' - ', ' ', nombre, ' ', apellido) AS nombre_completo, id_usuario")
            ->pluck('nombre_completo', 'id_usuario');

        return view('desercione.edit', compact('deserciones', 'usuario_grupo'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  Desercione $desercione
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id_desercion)
    {
        // Validar excluyendo id_usuario
        $validatedData = $request->validate(
            array_diff_key(Desercione::$rules_update, ['id_usuario' => null])
        );

        // Campos de auditoría
        $updateData = array_merge($validatedData, [
            'usermod_at' => Auth::id(),
            'updated_at' => now()
        ]);

        Desercione::where('id_desercion', $id_desercion)
                  ->update($updateData);

        return redirect()->route('deserciones.index')
               ->with('success', 'Ruta de deserción actualizada correctamente');
    }

    /**
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    public function destroy($id)
    {
        $deserciones = Desercione::find($id)->delete();

        return redirect()->route('deserciones.index')
            ->with('success', 'Desercione deleted successfully');
    }


    public function updateStatus()
    {
        $id = isset($_POST['id']) ? $_POST['id'] : '';
        if (!empty($id)) {
            Desercione::where('id_desercion', '=', $id)->update(array('status_at' => 'B'));
        }
        return redirect()->route('deserciones.index')->with('success', 'Ruta inactiva correctamente');
    }

    public function exportToPdf($id_desercion)
    {
        // Obtener los datos (similar a tu método show)
        $desercion = Desercione::where('id_desercion', '=', $id_desercion)->firstOrFail();
        $usuario_grupo = Usuario::selectRaw("CONCAT(id_usuario, ' - ', ' ', nombre, ' ', apellido) AS nombre_completo, id_usuario")
            ->pluck('nombre_completo', 'id_usuario');

        // Datos para el encabezado/footer
        $empresa = [
            'nombre' => 'Nombre de tu Empresa',
            'logo' => public_path('images/logo.png'), // Asegúrate de tener un logo en public/images/
            'fecha' => now()->format('d/m/Y')
        ];

        // Generar el PDF
        $pdf = PDF::loadView('desercione.pdf', compact('desercion', 'usuario_grupo', 'empresa'));

        return $pdf->download('reporte_desercion_'.$id_desercion.'.pdf');
    }
}
