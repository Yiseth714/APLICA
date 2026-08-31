<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class RepositorySql extends Model
{

    static function getMaxId($table, $id)
    {
        return $respose = DB::table($table)->max($id) + 1;
    }

    static function getModulos()
    {
        $modulos = [];
        $respose = DB::table('modulos')->select('id_modulo', 'nombre')->get();
        foreach ($respose as $key => $value) {
            $modulos[$value->id_modulo] = $value->nombre;
        }
        return $modulos;
    }

    static function getFormularios($id_modulo, $id_rol)
    {
        $id_modulo = (int) $id_modulo;
        $id_rol = (int) $id_rol;

        if ($id_modulo <= 0) {
            return collect();
        }

        return DB::table('formularios as a')
        ->selectRaw("a.id_formulario, a.nombre,
            CASE WHEN
                        (SELECT t1.id_permiso FROM permisos as t1 WHERE t1.id_rol = ? AND t1.id_modulo = a.id_modulo AND t1.id_formulario = a.id_formulario AND t1.status_at = 'A') IS NOT NULL THEN
                      '1' ELSE '0' END as funcion,
            (SELECT t1.lectura FROM permisos as t1 WHERE t1.id_rol = ? AND t1.id_modulo = a.id_modulo AND t1.id_formulario = a.id_formulario AND t1.status_at = 'A') as lectura", [$id_rol, $id_rol])
        ->where('a.id_modulo', $id_modulo)
        ->get();
    }

    static function getNoteIdUser($id_asistencia, $id_usuario)
    {
        return $respose = DB::table('asistencias_read')
            ->where('id_asistencia', $id_asistencia)
            ->where('id_usuario', $id_usuario)
            ->select('nota')
            ->get();
    }

    static function getUserSolicitud($id_motivo_citacion)
    {
        return $respose = DB::table('motivocitaciones as m')
            ->join('usuarios as u', 'u.id_usuario', '=', 'm.id_usuario')
            ->where('m.id_motivo_citacion', $id_motivo_citacion)
            ->where('m.status_at', 'A')
            ->select('u.id_usuario', 'u.nombre', 'u.apellido')
            ->get();
    }

    static function getObservaciones($active_user, $finicio, $ffin)
    {
        if( isset($finicio) && isset($ffin) ){
            $respose = DB::table('asistencias_read as t')
            ->join('usuarios as u', 'u.id_usuario', '=', 't.id_usuario')
            ->where('t.id_usuario', $active_user)
            ->whereBetween('t.fecha_hora', [$finicio, $ffin])
            ->whereRaw("t.nota <> ''")
            ->select(
                't.id_ambiente',
                'u.id_usuario',
                'u.nombre as user_name',
                'u.apellido as user_apel',
                't.nota',
                't.fecha_hora'
            )
            ->orderBy('t.fecha_hora', 'DESC')
            ->get();
        }
        else{
            $respose = DB::table('asistencias_read as t')
            ->join('usuarios as u', 'u.id_usuario', '=', 't.id_usuario')
            ->where('t.id_usuario', $active_user)
            ->whereRaw("t.nota <> ''")
            ->select(
                't.id_ambiente',
                'u.id_usuario',
                'u.nombre as user_name',
                'u.apellido as user_apel',
                't.nota',
                't.fecha_hora'
            )
            ->orderBy('t.fecha_hora', 'DESC')
            ->get();
        }
        return $respose;
    }

    static function getObservacionesIns($instructor, $finicio, $ffin)
    {
        if( isset($finicio) && isset($ffin) ){
            $respose = DB::table('asistencias_read as t')
            ->join('usuarios as u', 'u.id_usuario', '=', 't.id_usuario')
            ->join('asistencias as a', 'a.id_asistencia', '=', 't.id_asistencia')
            ->where('a.instructor', $instructor)
            ->whereBetween('t.fecha_hora', [$finicio, $ffin])
            ->whereRaw("t.nota <> ''")
            ->select(
                't.id_ambiente',
                'u.id_usuario',
                'u.nombre as user_name',
                'u.apellido as user_apel',
                't.nota',
                't.fecha_hora'
            )
            ->orderBy('t.fecha_hora', 'DESC')
            ->get();
        }
        else{
            $respose = DB::table('asistencias_read as t')
            ->join('usuarios as u', 'u.id_usuario', '=', 't.id_usuario')
            ->join('asistencias as a', 'a.id_asistencia', '=', 't.id_asistencia')
            ->where('a.instructor', $instructor)
            ->whereRaw("t.nota <> ''")
            ->select(
                't.id_ambiente',
                'u.id_usuario',
                'u.nombre as user_name',
                'u.apellido as user_apel',
                't.nota',
                't.fecha_hora'
            )
            ->orderBy('t.fecha_hora', 'DESC')
            ->get();
        }
        return $respose;
    }

    static function getObservacionesAll($finicio, $ffin)
    {
        if( isset($finicio) && isset($ffin) ){
            $respose = DB::table('asistencias_read as t')
            ->join('usuarios as u', 'u.id_usuario', '=', 't.id_usuario')
            ->whereBetween('t.fecha_hora', [$finicio, $ffin])
            ->whereRaw("t.nota <> ''")
            ->select(
                't.id_ambiente',
                'u.id_usuario',
                'u.nombre as user_name',
                'u.apellido as user_apel',
                't.nota',
                't.fecha_hora'
            )
            ->orderBy('t.fecha_hora', 'DESC')
            ->get();
        }
        else{
            $respose = DB::table('asistencias_read as t')
            ->join('usuarios as u', 'u.id_usuario', '=', 't.id_usuario')
            ->whereRaw("t.nota <> ''")
            ->select(
                't.id_ambiente',
                'u.id_usuario',
                'u.nombre as user_name',
                'u.apellido as user_apel',
                't.nota',
                't.fecha_hora'
            )
            ->orderBy('t.fecha_hora', 'DESC')
            ->get();
        }

        return $respose;
    }

    static function getEsAprendiz($id)
    {
        return $respose = DB::table('usuarios')->select('id_usuario')->where('id_usuario', $id)->get();
    }

    static function getConsultaAsistenciaFicha($criterio, $instructor, $finicio, $ffin)
    {
        if(!empty($instructor)){      
            return $respose = DB::table('asistencias as a')
            ->join('asistencias_read as b', 'b.id_asistencia', '=', 'a.id_asistencia')
            ->join('usuarios as d', 'd.id_usuario', '=', 'b.id_usuario')
            ->where('a.status_at', '=', 'A')
            ->when($criterio, function ($query, $criterio) {
                return $query->where('a.id_ficha_academica', $criterio);
            })
            ->when($finicio && $ffin, function ($query) use ($finicio, $ffin) {
                return $query->whereBetween('a.fecha', [$finicio, $ffin]);
            })
            ->groupBy('a.id_ficha_academica','b.id_usuario','d.nombre','d.apellido')
            ->select('a.id_ficha_academica', DB::raw("CONCAT(b.id_usuario, ' - ', d.nombre, ' ', d.apellido) as aprendiz"), DB::raw('SUM(CAST(b.participo AS INTEGER)) as participo, SUM(CAST(b.retardo AS INTEGER)) as retardo, SUM(CAST(b.excusa AS INTEGER)) as excusa, SUM(CAST(b.fuga AS INTEGER)) as fuga,  (SUM(CAST(b.falto AS INTEGER)) - SUM(CAST(b.fuga AS INTEGER))) as falto'))
            ->get();
        }
        else{
            return $respose = DB::table('asistencias as a')
            ->join('asistencias_read as b', 'b.id_asistencia', '=', 'a.id_asistencia')
            ->join('usuarios as d', 'd.id_usuario', '=', 'b.id_usuario')
            ->where('a.status_at', '=', 'A')
            ->when($criterio, function ($query, $criterio) {
                return $query->where('a.id_ficha_academica', $criterio);
            })
            ->when($finicio && $ffin, function ($query) use ($finicio, $ffin) {
                return $query->whereBetween('a.fecha', [$finicio, $ffin]);
            })
            ->groupBy('a.id_ficha_academica','b.id_usuario','d.nombre','d.apellido')
            ->select('a.id_ficha_academica', DB::raw("CONCAT(b.id_usuario, ' - ', d.nombre, '  ', d.apellido) as aprendiz"), DB::raw('SUM(CAST(b.participo AS INTEGER)) as participo, SUM(CAST(b.retardo AS INTEGER)) as retardo, SUM(CAST(b.excusa AS INTEGER)) as excusa, SUM(CAST(b.fuga AS INTEGER)) as fuga,  (SUM(CAST(b.falto AS INTEGER)) - SUM(CAST(b.fuga AS INTEGER))) as falto'))
            ->get();
        }
    }
    
    static function getEstadisticaAsistenciaFicha($criterio, $instructor, $finicio, $ffin)
    {
        if(!empty($instructor)){
            return $respose = DB::table('asistencias as a')
            ->select(DB::raw('(SUM(CAST(b.participo AS INTEGER))*100)/COUNT(*) as p, (SUM(CAST(b.retardo AS INTEGER))*100)/COUNT(*) as r, (SUM(CAST(b.excusa AS INTEGER))*100)/COUNT(*) as e, (SUM(CAST(b.fuga AS INTEGER))*100)/COUNT(*) as u, ( (SUM(CAST(b.falto AS INTEGER)) - SUM(CAST(b.fuga AS INTEGER))) * 100 )/COUNT(*) as f'))
            ->join('asistencias_read as b', 'b.id_asistencia', '=', 'a.id_asistencia')
            ->join('usuarios as c', 'c.id_usuario', '=', 'a.instructor')
            ->join('usuarios as d', 'd.id_usuario', '=', 'b.id_usuario')
            ->where('a.status_at', '=', 'A')
            ->where('a.id_ficha_academica', $criterio)
            ->Where('a.instructor', '=', $instructor)
            ->whereBetween('a.fecha', [$finicio, $ffin])
            ->get();
        }
        else{
            return $respose = DB::table('asistencias as a')
            ->select(DB::raw('(SUM(CAST(b.participo AS INTEGER))*100)/COUNT(*) as p, (SUM(CAST(b.retardo AS INTEGER))*100)/COUNT(*) as r, (SUM(CAST(b.excusa AS INTEGER))*100)/COUNT(*) as e, (SUM(CAST(b.fuga AS INTEGER))*100)/COUNT(*) as u, ( (SUM(CAST(b.falto AS INTEGER)) - SUM(CAST(b.fuga AS INTEGER))) * 100 )/COUNT(*) as f'))
            ->join('asistencias_read as b', 'b.id_asistencia', '=', 'a.id_asistencia')
            ->join('usuarios as c', 'c.id_usuario', '=', 'a.instructor')
            ->join('usuarios as d', 'd.id_usuario', '=', 'b.id_usuario')
            ->where('a.status_at', '=', 'A')
            ->where('a.id_ficha_academica', $criterio)
            ->whereBetween('a.fecha', [$finicio, $ffin])
            ->get();
        }

    }

    static function getConsultaAsistenciaUsuario($criterio, $instructor, $finicio, $ffin)
    { 
        if(!empty($instructor)){
            return $respose = DB::table('asistencias as a')
            ->select('a.id_asistencia', 'a.id_ficha_academica', 'a.fecha', 'a.hinicio', 'a.hfin', DB::raw("CONCAT(a.instructor, ' - ', c.nombre, ' ', c.apellido) as instructor"), 'a.id_ambiente', 'b.fecha_hora as registro', DB::raw("CONCAT(b.id_usuario, ' - ', d.nombre, ' ', d.apellido) as aprendiz"), 'b.participo', 'b.retardo', 'b.excusa', 'b.fuga', 'b.falto', 'b.nota')
            ->join('asistencias_read as b', 'b.id_asistencia', '=', 'a.id_asistencia')
            ->join('usuarios as c', 'c.id_usuario', '=', 'a.instructor')
            ->join('usuarios as d', 'd.id_usuario', '=', 'b.id_usuario')
            ->where('a.status_at', '=', 'A')
            ->where('b.id_usuario', $criterio)
            ->Where('a.instructor', '=', $instructor)
            ->whereBetween('a.fecha', [$finicio, $ffin])
            ->get();
        }
        else{
            return $respose = DB::table('asistencias as a')
            ->select('a.id_asistencia', 'a.id_ficha_academica', 'a.fecha', 'a.hinicio', 'a.hfin', DB::raw("CONCAT(a.instructor, ' - ', c.nombre, ' ', c.apellido) as instructor"), 'a.id_ambiente', 'b.fecha_hora as registro', DB::raw("CONCAT(b.id_usuario, ' - ', d.nombre, ' ', d.apellido) as aprendiz"), 'b.participo', 'b.retardo', 'b.excusa', 'b.fuga', 'b.falto', 'b.nota')
            ->join('asistencias_read as b', 'b.id_asistencia', '=', 'a.id_asistencia')
            ->join('usuarios as c', 'c.id_usuario', '=', 'a.instructor')
            ->join('usuarios as d', 'd.id_usuario', '=', 'b.id_usuario')
            ->where('a.status_at', '=', 'A')
            ->where('b.id_usuario', $criterio)
            ->whereBetween('a.fecha', [$finicio, $ffin])
            ->get();
        }
    }

    static function getEstadisticaAsistenciaUsuario($criterio, $instructor, $finicio, $ffin)
    {
           
        if(!empty($instructor)){    
            return $respose = DB::table('asistencias as a')
            ->select(DB::raw('(SUM(CAST(b.participo AS INTEGER))*100)/COUNT(*) as p, (SUM(CAST(b.retardo AS INTEGER))*100)/COUNT(*) as r, (SUM(CAST(b.excusa AS INTEGER))*100)/COUNT(*) as e, (SUM(CAST(b.fuga AS INTEGER))*100)/COUNT(*) as u, ( (SUM(CAST(b.falto AS INTEGER)) - SUM(CAST(b.fuga AS INTEGER))) * 100 )/COUNT(*) as f'))
            ->join('asistencias_read as b', 'b.id_asistencia', '=', 'a.id_asistencia')
            ->join('usuarios as c', 'c.id_usuario', '=', 'a.instructor')
            ->join('usuarios as d', 'd.id_usuario', '=', 'b.id_usuario')
            ->where('a.status_at', '=', 'A')
            ->where('b.id_usuario', $criterio)
            ->Where('a.instructor', '=', $instructor)
            ->whereBetween('a.fecha', [$finicio, $ffin])
            ->get();
        }
        else{
            return $respose = DB::table('asistencias as a')
            ->select(DB::raw('(SUM(CAST(b.participo AS INTEGER))*100)/COUNT(*) as p, (SUM(CAST(b.retardo AS INTEGER))*100)/COUNT(*) as r, (SUM(CAST(b.excusa AS INTEGER))*100)/COUNT(*) as e, (SUM(CAST(b.fuga AS INTEGER))*100)/COUNT(*) as u, ( (SUM(CAST(b.falto AS INTEGER)) - SUM(CAST(b.fuga AS INTEGER))) * 100 )/COUNT(*) as f'))
            ->join('asistencias_read as b', 'b.id_asistencia', '=', 'a.id_asistencia')
            ->join('usuarios as c', 'c.id_usuario', '=', 'a.instructor')
            ->join('usuarios as d', 'd.id_usuario', '=', 'b.id_usuario')
            ->where('a.status_at', '=', 'A')
            ->where('b.id_usuario', $criterio)
            ->whereBetween('a.fecha', [$finicio, $ffin])
            ->get();
        }
    }

    static function getPerfil($active_user)
    {
        return $respose = DB::table('roles as t')
            ->join('usuarios as u', 'u.id_rol', '=', 't.id_rol')
            ->where('u.id_usuario', $active_user)
            ->select('t.nombre')
            ->get();
    }

    static function getGroup($id_ficha, $fecha, $instructor)
    {
        return $respose = DB::table('grupos')
            ->join('usuarios as u', 'u.id_usuario', '=', 'grupos.id_usuario')
            ->join('roles as f', 'f.id_rol', '=', 'u.id_rol')
            ->join('asistencias as r', 'r.id_ficha_academica', '=', 'grupos.id_ficha_academica')
            ->leftJoin('asistencias_read as t', function ($join) {
                $join->on('t.id_asistencia', '=', 'r.id_asistencia');
                $join->on('t.id_usuario', '=', 'u.id_usuario');
            })
            ->where('r.id_ficha_academica', $id_ficha)
            ->where('r.fecha', $fecha)
            ->where('r.instructor', $instructor)
            ->where('grupos.status_at', '=', 'A')
            ->select(
                'f.nombre as rol_name',
                'u.id_usuario',
                'u.nombre as user_name',
                'u.apellido as user_apel',
                't.participo',
                't.retardo',
                't.excusa',
                't.fuga',
                't.falto',
                't.nota'
            )
            ->orderBy('u.apellido','Asc')
            ->get();
    }


    static function getGroupObs($id_ficha)
    {
        return $respose = DB::table('grupos')
            ->join('usuarios as u', 'u.id_usuario', '=', 'grupos.id_usuario')
            ->join('asistencias as r', 'r.id_ficha_academica', '=', 'grupos.id_ficha_academica')
            ->leftJoin('asistencias_read as t', function ($join) {
                $join->on('t.id_asistencia', '=', 'r.id_asistencia');
                $join->on('t.id_usuario', '=', 'u.id_usuario');
            })
            ->where('r.id_ficha_academica', $id_ficha)
            ->where('r.status_at', '=', 'A')
            ->where('t.nota', '!=', '')
            ->select(
                'u.id_usuario'
            )
            ->distinct()
            ->get();

    }

    static function getGroupFal($id_ficha)
    {
        
        date_default_timezone_set('America/Bogota');
        $finicio = date('Y-m-d', strtotime("-90 days"));;
        $ffin = date('Y-m-d');

        return $respose = DB::table('grupos')
            ->join('usuarios as u', 'u.id_usuario', '=', 'grupos.id_usuario')
            ->join('asistencias as r', 'r.id_ficha_academica', '=', 'grupos.id_ficha_academica')
            ->leftJoin('asistencias_read as t', function ($join) {
                $join->on('t.id_asistencia', '=', 'r.id_asistencia');
                $join->on('t.id_usuario', '=', 'u.id_usuario');
            })
            ->where('r.id_ficha_academica', $id_ficha)
            ->where('r.status_at', '=', 'A')
            ->where('t.falto', '=', '1')
            ->whereBetween('r.fecha', [$finicio, $ffin])
            ->groupBy('u.id_usuario')
            ->select( DB::raw('COUNT(*) as cant, u.id_usuario') )
            ->get();

    }

    static function getGroupDes()
    {
        return $respose = DB::table('deserciones as a')
            ->where('a.status_at', '=', 'A')
            ->select(
                'a.id_usuario'
            )
            ->distinct()
            ->get();

    }

    static function getGroupFicha($id_ficha)
    {
        return $respose = DB::table('grupos')
            ->join('usuarios as u', 'u.id_usuario', '=', 'grupos.id_usuario')
            ->join('roles as f', 'f.id_rol', '=', 'u.id_rol')
            ->where('grupos.id_ficha_academica', $id_ficha)
            ->where('grupos.status_at', '=', 'A')
            ->select(
                'f.nombre as rol_name',
                'u.id_usuario',
                'u.nombre as user_name',
                'u.apellido as user_apel',
            )
            ->get();
    }

    static function createPermiso(array $param)
    {
        return DB::table('permisos')->insert($param);
    }

    static function deletePermiso(array $param)
    {
        return DB::table('permisos')
            ->where('id_rol', $param['id_rol'])
            ->where('id_modulo', $param['id_modulo'])
            ->where('id_formulario', $param['id_formulario'])
            ->delete();
    }

    static function updatePermiso(array $param)
    {
        return DB::table('permisos')
            ->where('id_rol', $param['id_rol'])
            ->where('id_modulo', $param['id_modulo'])
            ->where('id_formulario', $param['id_formulario'])
            ->update(['lectura' => $param['lectura']]);
    }


    static function createAsistence(array $param)
    {
        return DB::table('asistencias_read')->insert($param);
    }

    static function updateAsistence(array $param)
    {
        return DB::table('asistencias_read')
            ->where('id_asistencia', '=', $param['id_asistencia'])
            ->where('id_usuario', '=', $param['id_usuario'])
            ->update(['nota' => $param['nota']]);
    }

    static function deleteAsistence(array $param)
    {
        return DB::table('asistencias_read')
            ->where('id_asistencia', $param['id_asistencia'])
            ->where('id_usuario', $param['id_usuario'])
            ->delete();
    }

    static function getDataCalendarModel()
    {
        return $response = DB::table('agendas')
        ->join('comites', 'agendas.id_comite', '=', 'comites.id_comite')
        ->join('motivocitaciones', 'motivocitaciones.id_motivo_citacion', '=', 'comites.id_motivo_citacion')
        ->join('usuarios', 'motivocitaciones.id_usuario', '=', 'usuarios.id_usuario') // Hacer un join con la tabla usuarios
        ->where('agendas.status_at', 'A')
        ->select('agendas.fecha','agendas.hora','usuarios.id_usuario as id_usuario_usuario', 'comites.id_comite as id_comite_comite', 'usuarios.nombre as nombre_usuario', 'usuarios.apellido as apellido_usuario') // 
            ->get();
    }
}
