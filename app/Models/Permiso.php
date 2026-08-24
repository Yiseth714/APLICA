<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Permiso
 *
 * @property $id_permiso
 * @property $nombre
 * @property $descripcion
 * @property $usermod_at
 * @property $status_at
 * @property $created_at
 * @property $updated_at
 *
 * @property Rolpermiso[] $rolpermisos
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Permiso extends Model
{
    
    static $rules = [
		'id_permiso' => 'required',
		'id_rol' => 'required',
		'id_modulo' => 'required',
    'id_formulario' => 'required',
    'lectura' => 'required',
		'usermod_at' => 'required',
		'status_at' => 'required',
    ];

    protected $primaryKey = 'id_permiso';
    public $incrementing = false;

    protected $perPage = 100;

    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = ['id_permiso','id_rol','id_modulo','id_formulario','lectura','usermod_at','status_at'];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function roles()
    {
        return $this->hasOne('App\Models\Role', 'id_rol', 'id_rol');
    }

    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function modulos()
    {
        return $this->hasOne('App\Models\Modulo', 'id_modulo', 'id_modulo');
    }

       /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function formularios()
    {
        return $this->hasOne('App\Models\Formulario', 'id_formulario', 'id_formulario');
    }
   
}
