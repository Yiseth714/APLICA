<?php

namespace App\Helpers;

use App\Models\Agenda;
use App\Models\Area;
use App\Models\Asistencia;
use App\Models\Comite;
use App\Models\Desercione;
use App\Models\Documento;
use App\Models\Fichaacademica;
use App\Models\Grupo;
use App\Models\Novedade;
use App\Models\TipoNovedade;
use App\Models\Permiso;
use App\Models\Programa;
use App\Models\Role;
use App\Models\Usuario;
use App\Models\Ambiente;
use App\Models\Categoria;
use App\Models\Inventario;
use App\Models\AsignacionAmbiente;
use App\Models\DetalleAsignacione;
use App\Models\DetallePractica;
use App\Models\Estadocomite;
use App\Models\Motivocitacione;
use App\Models\Parte;
use App\Models\Planmejoramiento;
use App\Models\Practica;
use App\Models\Tipodecisione;
use App\Models\TipoNovAmbiente;
use App\Models\User;
use App\Models\Visita;
use Illuminate\Support\Facades\DB;

class QueryFunctions
{
    public function __construct()
    {
        // Lógica del constructor
        // Puedes inicializar propiedades, configurar variables, etc.
    }

    /*******************************************************************************/
    public function getUsermodAt($class, $table)
    {
        return $class::join('usuarios as u', "$table.usermod_at", '=', 'u.id_usuario')
            ->select('u.id_usuario', 'u.nombre', 'u.apellido')
            ->distinct()
            ->get();
    }

    public function getIdMotivoCitacion($class, $table)
    {
        return Motivocitacione::selectRaw("CONCAT(id_motivo_citacion, ' - ', ' ', solicitante, ' - ', usuarios.nombre, ' ', usuarios.apellido) AS solicitante_nombre, id_motivo_citacion")
            ->join('usuarios', 'motivocitaciones.solicitante', '=', 'usuarios.id_usuario')
            ->where('motivocitaciones.status_at', 'A')
            ->pluck('solicitante_nombre', 'id_motivo_citacion');
    }

    public function getIdMotivoCitacionComites($class, $table)
    {
        return Motivocitacione::selectRaw("CONCAT(id_motivo_citacion, ' - ', ' ', solicitante, ' - ', usuarios.nombre, ' ', usuarios.apellido) AS solicitante_nombre, id_motivo_citacion")
            ->join('usuarios', 'motivocitaciones.solicitante', '=', 'usuarios.id_usuario')
            ->pluck('solicitante_nombre', 'id_motivo_citacion');
    }

    public function getUsuarioFiltradoRol($rol)
    {
        return Usuario::where('id_rol', $rol)
            ->selectRaw("CONCAT(id_usuario, ' - ', ' ', nombre, ' ', apellido) AS nombre_completo, id_usuario")
            ->OrderBy('nombre')
            ->pluck('nombre_completo', 'id_usuario');
    }

    public function getInventariosCantPorAmbiente($id_ambiente)
    {
        return Inventario::where('id_ambiente', $id_ambiente)
            ->selectRaw("nombre, COUNT(*) as cantidad")
            ->groupBy('nombre')
            ->orderBy('nombre')
            ->get();
    }

    public function getMotivocitacionesComites()
    {
        return Motivocitacione::selectRaw("CONCAT(id_motivo_citacion, ' - ', ' ', solicitante, ' - ', usuarios.nombre, ' ', usuarios.apellido) AS solicitante_nombre, id_motivo_citacion")
            ->join('usuarios', 'motivocitaciones.solicitante', '=', 'usuarios.id_usuario')
            ->where('motivocitaciones.status_at', 'B')
            ->pluck('solicitante_nombre', 'id_motivo_citacion');
    }

    public function getMotivocitacionesUsuarios()
    {
        return Motivocitacione::selectRaw("CONCAT(id_motivo_citacion, ' - ', ' ', solicitante, ' - ', usuarios.nombre, ' ', usuarios.apellido) AS solicitante_nombre, id_motivo_citacion")
            ->join('usuarios', 'motivocitaciones.solicitante', '=', 'usuarios.id_usuario')
            ->where('motivocitaciones.status_at', 'A')
            ->pluck('solicitante_nombre', 'id_motivo_citacion');
    }
    
    public function getPartesParaComite($id_comite)
    {
        return Parte::where('partes.id_comite', $id_comite)
            ->where('partes.status_at', 'A')
            ->join('usuarios', 'partes.id_usuario', '=', 'usuarios.id_usuario')
            ->select('partes.id_usuario', 'usuarios.nombre', 'usuarios.apellido', 'partes.status_at')
            ->get();
    }

    public function getPartesParaMotivaciones($id_motivo_citacion)
    {
        return Parte::where('partes.id_motivo_citacion', $id_motivo_citacion)
            ->where('partes.status_at', 'A')
            ->join('usuarios', 'partes.id_usuario', '=', 'usuarios.id_usuario')
            ->select('partes.id_usuario', 'usuarios.nombre', 'usuarios.apellido', 'partes.status_at')
            ->get();
    }

    public function getDocumentoPorNovedad($id_novedad)
    {
        $novedad = \App\Models\Novedade::find($id_novedad);
        if ($novedad && $novedad->id_documento) {
            $doc = Documento::where('id_documento', $novedad->id_documento)->first();
            if ($doc) {
                return $doc;
            }
        }

        return Documento::join('novedades', 'novedades.id_documento', '=', 'documentos.id_documento')
            ->where('novedades.id_novedad', $id_novedad)
            ->where('documentos.status_at', 'A')
            ->select('documentos.*')
            ->first() ?? new Documento();
    }

    /**
     * Normaliza una hora al formato HH:MM en mayúsculas.
     *
     * "asistencias.hinicio"/"hfin" son character(5) y en la base conviven
     * "06:00" con "6:00  " (rellenado con espacios). Sin normalizar, dos
     * horarios visualmente idénticos no compararían igual.
     */
    public static function normalizarHora($hora)
    {
        $hora = trim((string) $hora);
        if (!preg_match('/^(\d{1,2}):(\d{2})$/', $hora, $m)) {
            return $hora;
        }
        return sprintf('%02d:%02d', (int) $m[1], (int) $m[2]);
    }

    /**
     * Detecta una asistencia duplicada.
     *
     * Se permiten varias asistencias para la misma ficha y fecha (p.ej. una
     * mañana y otra tarde). Lo único que no puede repetirse es exactamente
     * la misma sesión: misma ficha, misma fecha, mismo instructor y mismo
     * horario.
     *
     * @param mixed $excluir Id de asistencia a ignorar, para no contar a sí
     *                        misma durante una actualización.
     */
    public function getvalidarDobleAsistencia($id_ficha, $fecha, $instructor, $hinicio = null, $hfin = null, $excluir = null)
    {
        $query = Asistencia::selectRaw("COUNT(*) AS cant")
            ->where('id_ficha_academica', $id_ficha)
            ->where('fecha', $fecha)
            ->where('instructor', $instructor)
            ->where('status_at', '=', 'A');

        if ($excluir !== null) {
            $query->where('id_asistencia', '!=', $excluir);
        }

        if ($hinicio !== null && $hfin !== null) {
            // Se compara contra la columna normalizada, no contra el valor crudo.
            $query->whereRaw("lpad(btrim(hinicio), 5, '0') = ?", [self::normalizarHora($hinicio)])
                ->whereRaw("lpad(btrim(hfin), 5, '0') = ?", [self::normalizarHora($hfin)]);
        }

        return $query->get();
    }

    public function getSolicitanteAsignacion($class, $table)
    {
        return AsignacionAmbiente::select('solicitante')->distinct()->get();
    }

    public function getValidarDesercionUsuario($idUsuario)
    {
        $sql = DB::table('deserciones')
            ->join('usuarios', 'deserciones.id_usuario', '=', 'usuarios.id_usuario')
            ->select('deserciones.id_usuario', 'usuarios.nombre', 'usuarios.apellido')
            ->where('deserciones.id_usuario', $idUsuario)
            ->where('deserciones.status_at', 'A')
            ->first();

        return $sql;
    }

    public function getCoordinadoresProgramas($class, $table)
    {
        $coordinadores = DB::table('programas')
            ->select('programas.coordinador', DB::raw("CONCAT(usuarios.nombre, ' ', usuarios.apellido) AS nombre_completo"))
            ->join('usuarios', 'programas.coordinador', '=', 'usuarios.id_usuario')
            ->distinct()
            ->get();

        return $coordinadores;
    }
    public function getInstructorAsistencias($class, $table)
    {
        $instructores = DB::table('asistencias')
            ->select('asistencias.instructor', DB::raw("CONCAT(usuarios.nombre, ' ', usuarios.apellido) AS nombre_completo"))
            ->join('usuarios', 'asistencias.instructor', '=', 'usuarios.id_usuario')
            ->distinct()
            ->get();

        return $instructores;
    }

    public function getAmbienteAsistencias($class, $table)
    {
        return $class::join('ambientes as a', "$table.id_ambiente", '=', 'a.id_ambiente')
            ->select('a.id_ambiente', 'a.nombre')
            ->distinct()
            ->get();
    }
    public function getCategoriaInventario($class, $table)
    {
        return $class::join('categorias as c', "$table.id_categoria", '=', 'c.id_categoria')
            ->select('c.id_categoria', 'c.nombre')
            ->distinct()
            ->get();
    }

    public function getAmbientesAsig($class, $table)
    {
        return $class::join('ambientes as as', "$table.id_ambiente", '=', 'as.id_ambiente')
            ->select('as.id_ambiente', 'as.nombre')
            ->distinct()
            ->get();
    }
    
    public function getValidarAccesoModulo($id_rol, $id_modulo)
    {
        $acceso = DB::table('permisos')
        ->select('id_modulo')
        ->where('id_rol', $id_rol)
        ->where('id_modulo', $id_modulo)
        ->where('status_at', '=', 'A')
        ->distinct()
        ->get();

        $acceso1 = $acceso[0] ?? 0;  

        return $acceso1;
    }

    public function getValidarAccesoFormulario($id_rol, $id_formulario)
    {
        $acceso = DB::table('permisos')
        ->select('id_formulario')
        ->where('id_rol', $id_rol)
        ->where('id_formulario', $id_formulario)
        ->where('status_at', '=', 'A')
        ->distinct()
        ->get();

        $acceso1 = $acceso[0] ?? 0;  

        return $acceso1;
    }
    
    static function getPerfil_id($active_user)
    {
        $respose = DB::table('roles as t')
        ->join('usuarios as u', 'u.id_rol', '=', 't.id_rol')
        ->where('u.id_usuario', $active_user)
        ->where('t.status_at', '=', 'A')
        ->select('t.id_rol')
        ->first();

        return $respose;
    }

    /*******************************************************************************/
    public function getFichasNovedades($table1)
    {
        return Fichaacademica::select('id_ficha_academica')->distinct()->get();  //con esta creo listas que sean de campos intermedios 
    }

    public function getFichasGrupo($class, $table)
    {
        return Grupo::select('id_ficha_academica')->distinct()->get();  //con esta creo listas que sean de campos intermedios 
    }

    public function getUsuariosGrupos($class, $table)
    {
        return Grupo::select('id_usuario')->distinct()->get();  //con esta creo listas que sean de campos intermedios 
    }

    public function getFichasAsistencias($class, $table)
    {
        return Asistencia::select('id_ficha_academica')->distinct()->get();  //con esta creo listas que sean de campos intermedios 
    }

    public function getFechasAsistencias($class, $table)
    {
        return Asistencia::select('fecha')->distinct()->get();  //con esta creo listas que sean de campos intermedios 
    }

    public function getHoraInicioAsistencias($class, $table)
    {
        return Asistencia::select('hinicio')->distinct()->get();  //con esta creo listas que sean de campos intermedios 
    }

    public function getHoraFinAsistencias($class, $table)
    {
        return Asistencia::select('hfin')->distinct()->get();  //con esta creo listas que sean de campos intermedios 
    }

    public function getTipoNovedadNovedades($class, $table)
    {
        return Novedade::select('id_tipo_novedad')->distinct()->get();  //con esta creo listas que sean de campos intermedios 
    }

    public function getCategoriasNovedades($class, $table)
    {
        return Novedade::select('categoria')->distinct()->get();  //con esta creo listas que sean de campos intermedios 
    }

    public function getAsistenciasNovedades($class, $table)
    {
        return Novedade::select('id_asistencia')->distinct()->get();  //con esta creo listas que sean de campos intermedios 
    }

    public function getUsuariosNovedades($class, $table)
    {
        return Novedade::where('status_at', 'A')->select('id_usuario')->distinct()->get();  //con esta creo listas que sean de campos intermedios 
    }

    public function getJustificacionNovedades($class, $table)
    {
        return Novedade::select('justificacion')->distinct()->get();  //con esta creo listas que sean de campos intermedios 
    }

    public function getComitesAgendas($class, $table)
    {
        return Agenda::select('id_comite')->distinct()->get();  //con esta creo listas que sean de campos intermedios 
    }

    public function getHorasAgendas($class, $table)
    {
        return Agenda::select('hora')->distinct()->get();  //con esta creo listas que sean de campos intermedios 
    }

    public function getHorasComites($class, $table)
    {
        return Comite::select('hora')->distinct()->get();  //con esta creo listas que sean de campos intermedios 
    }

    public function getMotivoSolicitud($class, $table)
    {
        return Motivocitacione::select('es_falta')->distinct()->get();  //con esta creo listas que sean de campos intermedios 
    }

    public function getUsuariosPracticas()
    {
        return Practica::where('status_at', 'A')->select('responsable')->distinct()->get();
    }

    public function getFechasInicio()
    {
        return Fichaacademica::select('finicio')->distinct()->get();
    }

    public function getFechasFin()
    {
        return Fichaacademica::select('ffin')->distinct()->get();
    }

    public function getFechaInicioComites()
    {
        return Comite::where('status_at', 'A')->distinct()->pluck('finicio');
    }

    public function getFechasAgendas($class, $table)
    {
        return Agenda::select('fecha')->distinct()->get();
    }

    public function getAmbientesLocalizaciones()
    {
        return Ambiente::select('localizacion')->distinct()->get();
    }

    public function getDescargosComites()
    {
        return Comite::select('descargos');
    }

    public function getDecisionComites()
    {
        return Comite::select('decision');
    }

    public function getApelacionComites()
    {
        return Comite::select('apelacion');
    }


    /*******************************************************************************/
    public function getAmbientes()
    {
        return Ambiente::all();
    }

    public function getRoles()
    {
        return Role::all();
    }

    public function getUsers()
    {
        return User::all();
    }

    public function getPermisos()
    {
        return Permiso::all();
    }

    public function getDocumentos()
    {
        return Documento::all();
    }

    public function getAreas()
    {
        return Area::all();
    }

    public function getVisitas()
    {
        return Visita::all();
    }

    public function getTiponovedades()
    {
        return Tiponovedade::all();
    }

    public function getProgramas()
    {
        return Programa::all();
    }

    public function getFichas()
    {
        return Fichaacademica::all();
    }

    public function getGrupos()
    {
        return Grupo::all();
    }

    public function getUsuarios()
    {
        return Usuario::all();
    }

    public function getAsistencias()
    {
        return Asistencia::all();
    }

    public function getNovedades()
    {
        return Novedade::all();
    }

    public function getUrl()
    {
        return Documento::all();
    }

    public function getNombreDocumento()
    {
        return Documento::all();
    }

    public function getAgendas()
    {
        return Agenda::all();
    }

    public function getComites()
    {
        return Comite::all();
    }

    public function getIdTipoDecisionComites()
    {
        return Tipodecisione::all();
    }

    public function getIdEstadoComites()
    {
        return Estadocomite::all();
    }

    public function getMotivoCitaciones()
    {
        return Motivocitacione::all();
    }

    public function getInventarios()
    {
        return Inventario::all();
    }

    public function getCategoriasAmbientes()
    {
        return Categoria::all();
    }

    public function getAsignacionAmbientes()
    {
        return AsignacionAmbiente::all();
    }

    public function getDetalleAsignacion()
    {
        return DetalleAsignacione::all();
    }

    public function getTipoNovAmbientes()
    {
        return TipoNovAmbiente::all();
    }

    public function getDeserciones()
    {
        return Desercione::all();
    }

    public function getPlanMejoramientoComites()
    {
        return Planmejoramiento::all();  //con esta creo listas que sean de campos intermedios 
    }

    public function getAprendizPlan($class, $table)
    {
        return Motivocitacione::selectRaw("CONCAT(motivocitaciones.id_motivo_citacion, ' - ', ' ', motivocitaciones.id_usuario, ' - ', usuarios.nombre, ' ', usuarios.apellido) AS id_usuario_nombre, motivocitaciones.id_motivo_citacion")
            ->join('comites', 'comites.id_motivo_citacion', '=', 'motivocitaciones.id_motivo_citacion')
            ->join('usuarios', 'motivocitaciones.id_usuario', '=', 'usuarios.id_usuario')
            ->join('planmejoramientos', 'planmejoramientos.id_comite', '=', 'comites.id_comite')
            ->where('planmejoramientos.status_at', 'A')
            ->pluck('id_usuario_nombre', 'motivocitaciones.id_motivo_citacion');
    }

    public function getResponsablePlan($class, $table)
    {
        return Planmejoramiento::selectRaw("CONCAT(planmejoramientos.responsable, ' - ', usuarios.nombre, ' ', usuarios.apellido) AS responsable_nombre, planmejoramientos.responsable")
            ->join('usuarios', 'planmejoramientos.responsable', '=', 'usuarios.id_usuario')
            ->where('planmejoramientos.status_at', 'A')
            ->pluck('responsable_nombre', 'planmejoramientos.responsable');
    }

    public function getFechasPlanMejoramiento($class, $table)
    {
        return Planmejoramiento::select('fecha_entrega')->where('planmejoramientos.status_at', 'A')->distinct()->get();
    }

    public function getAlternativas($class, $table)
    {
        return DetallePractica::select('id_tipo_practica')->where('detalle_practicas.status_at', 'A')->distinct()->get();
    }
}
