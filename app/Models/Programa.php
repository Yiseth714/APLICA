<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Programa
 *
 * @property $id_programa
 * @property $id_area
 * @property $nombre
 * @property $descripcion
 * @property $coordinador
 * @property $usermod_at
 * @property $status_at
 * @property $created_at
 * @property $updated_at
 *
 * @property Area $area
 * @property Fichaacademica[] $fichaacademicas
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Programa extends Model
{

    protected $primaryKey = 'id_programa';
    public $incrementing = false;
    
    static $rules_store = [
		'id_programa' => 'required|unique:programas,id_programa',
		'id_area' => 'required',
		'nombre' => 'required',
		'descripcion' => 'required',
		'coordinador' => 'required',
		'usermod_at' => 'required',
		'status_at' => 'required',
    ];

    static $rules_edit = [
		'id_programa' => 'required',
		'id_area' => 'required',
		'nombre' => 'required',
		'descripcion' => 'required',
		'coordinador' => 'required',
		'usermod_at' => 'required',
		'status_at' => 'required',
    ];

    protected $perPage = 500;

    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = ['id_programa','id_area','nombre','descripcion','coordinador','usermod_at','status_at'];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function area()
    {
        return $this->hasOne('App\Models\Area', 'id_area', 'id_area');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function fichaacademicas()
    {
        return $this->hasMany('App\Models\Fichaacademica', 'id_programa', 'id_programa');
    }
    
    public function usuarios()
    {
        return $this->belongsTo(Usuario::class, 'id_usuario', 'id_usuario');
    }

}
