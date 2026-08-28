<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Ambiente
 *
 * @property $id_ambiente
 * @property $nombre
 * @property $descripcion
 * @property $localizacion
 * @property $tipo_ambiente
 * @property $estado_ambiente
 * @property $usermod_at
 * @property $status_at
 * @property $created_at
 * @property $updated_at
 *
 * @property AsignacionAmbiente[] $asignacionAmbientes
 * @property Inventario[] $inventarios
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Ambiente extends Model
{

    protected $primaryKey = 'id_ambiente';
    public $incrementing = false;
    
    static $rules_store = [
		'id_ambiente' => 'required|unique:ambientes,id_ambiente',
		'nombre' => 'required',
		'descripcion' => 'required',
		'localizacion' => 'required',
		'tipo_ambiente' => 'required',
		'estado_ambiente' => 'required',
		'usermod_at' => 'required',
		'status_at' => 'required',
    ];

    static $rules_edit = [
		'id_ambiente' => 'required',
		'nombre' => 'required',
		'descripcion' => 'required',
		'localizacion' => 'required',
		'tipo_ambiente' => 'required',
		'estado_ambiente' => 'required',
		'usermod_at' => 'required',
		'status_at' => 'required',
    ];

    protected $perPage = 20;

    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = ['id_ambiente','nombre','descripcion','localizacion','tipo_ambiente','estado_ambiente','usermod_at','status_at'];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function asignacionAmbientes()
    {
        return $this->hasMany('App\Models\AsignacionAmbiente', 'id_ambiente', 'id_ambiente');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function inventarios()
    {
        return $this->hasMany('App\Models\Inventario', 'id_ambiente', 'id_ambiente');
    }
    

}
