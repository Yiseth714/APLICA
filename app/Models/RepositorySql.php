<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;


class RepositorySql extends Model{
    static function getAreas($term){
        // select * from retur las areas
    }
/*
    static function getMaxAreaId(){
        return $respose = DB::table('areas')->max('id_area') + 1;
    }
*/
    static function getMaxId($table, $id){
        return $respose = DB::table($table)->max($id) + 1;
    }

    static function getNoteIdUser($id_asistencia, $id_usuario){
        return $respose = DB::table('asistencias_read')
                        ->where('id_asistencia', $id_asistencia)
                        ->where('id_usuario', $id_usuario)
                        ->select('nota')
                        ->get();
    }

    static function getObservaciones($active_user){
        return $respose = DB::table('asistencias_read as t')
                        ->join('usuarios as u', 'u.id_usuario', '=', 't.id_usuario')
                        ->where('t.id_usuario', $active_user)
                        ->whereRaw('t.nota <> ""')
                        ->select(
                            't.id_ambiente',
                            'u.id_usuario', 
                            'u.nombre as user_name', 
                            'u.apellido as user_apel',
                            't.nota',
                            't.fecha_hora'
                            )
                        ->get();
    }

    static function getGroup($id_ficha){
        return $respose = DB::table('grupos')
                        ->join('usuarios as u', 'u.id_usuario', '=', 'grupos.id_usuario')
                        ->join('roles as f', 'f.id_rol', '=', 'u.id_rol')
                        ->join('asistencias as r', 'r.id_ficha_academica', '=', 'grupos.id_ficha_academica')
                        ->leftJoin('asistencias_read as t', function($join){
                            $join->on('t.id_asistencia', '=', 'r.id_asistencia');
                            $join->on('t.id_usuario', '=', 'u.id_usuario');
                        } )
                        ->where('grupos.id_ficha_academica', $id_ficha)
                        ->select('f.nombre as rol_name', 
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
                        ->get();
    }

    static function getGroupFicha($id_ficha){
        return $respose = DB::table('grupos')
                        ->join('usuarios as u', 'u.id_usuario', '=', 'grupos.id_usuario')
                        ->join('roles as f', 'f.id_rol', '=', 'u.id_rol')
                        ->where('grupos.id_ficha_academica', $id_ficha)
                        ->select('f.nombre as rol_name', 
                            'u.id_usuario', 
                            'u.nombre as user_name', 
                            'u.apellido as user_apel',
                            )
                        ->get();
    }

    static function createAsistence(array $param){
        return DB::table('asistencias_read')->insert($param);
    }

    static function updateAsistence(array $param){
        return DB::table('asistencias_read')
        ->where('id_asistencia','=',$param['id_asistencia'])
        ->where('id_usuario','=',$param['id_usuario'])
        ->update(['nota'=>$param['nota']]);
    }

    static function deleteAsistence(array $param){
        return DB::table('asistencias_read')
        ->where('id_asistencia',$param['id_asistencia'])
        ->where('id_usuario', $param['id_usuario'])
        ->delete();
    }

    static function getDataCalendarModel(){
        return $respose = DB::table('agendas')
                        ->where('agendas.status_at', 'A')
                        ->join('comites', 'agendas.id_comite', '=', 'comites.id_comite')
                        ->select('agendas.fecha', 'comites.nombre_aprendiz as nombre_aprendiz_comite', 'comites.id_comite as id_comite_comite')
                        ->get();
    }

}