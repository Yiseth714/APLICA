<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Fichaacademica
 *
 * @property $id_ficha_academica
 * @property $id_programa
 * @property $finicio
 * @property $ffin
 * @property $descripcion
 * @property $usermod_at
 * @property $status_at
 * @property $created_at
 * @property $updated_at
 *
 * @property Asistencia[] $asistencias
 * @property Grupo[] $grupos
 * @property Programa $programa
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Fichaacademica extends Model
{

    protected $primaryKey = 'id_ficha_academica';
    public $incrementing = false;
    
    static $rules_store = [
		'id_ficha_academica' => 'required|unique:fichaacademicas,id_ficha_academica',
		'id_programa' => 'required',
		'finicio' => 'required',
		'ffin' => 'required',
		'descripcion' => 'required',
		'usermod_at' => 'required',
		'status_at' => 'required',
    ];

    static $rules_edit = [
		'id_ficha_academica' => 'required',
		'id_programa' => 'required',
		'finicio' => 'required',
		'ffin' => 'required',
		'descripcion' => 'required',
		'usermod_at' => 'required',
		'status_at' => 'required',
    ];


    protected $perPage = 500;

    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = ['id_ficha_academica','id_programa','finicio','ffin','descripcion','usermod_at','status_at'];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function asistencias()
    {
        return $this->hasMany('App\Models\Asistencia', 'id_ficha_academica', 'id_ficha_academica');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function grupos()
    {
        return $this->hasMany('App\Models\Grupo', 'id_ficha_academica', 'id_ficha_academica');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function programa()
    {
        return $this->hasOne('App\Models\Programa', 'id_programa', 'id_programa');
    }
    
    

}
