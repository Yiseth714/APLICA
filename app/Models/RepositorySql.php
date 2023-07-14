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
}