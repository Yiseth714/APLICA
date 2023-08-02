<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Rolpermiso
 *
 * @property $id
 * @property $id_rol
 * @property $id_permiso
 * @property $usermod_at
 * @property $status_at
 * @property $created_at
 * @property $updated_at
 *
 * @property Permiso $permiso
 * @property Role $role
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Rolpermiso extends Model
{
    
    static $rules = [
		'id_rol' => 'required',
		'id_permiso' => 'required',
		'usermod_at' => 'required',
		'status_at' => 'required',
    ];

    protected $perPage = 100;

    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = ['id_rol','id_permiso','usermod_at','status_at'];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function permiso()
    {
        return $this->hasOne('App\Models\Permiso', 'id_permiso', 'id_permiso');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function role()
    {
        return $this->hasOne('App\Models\Role', 'id_rol', 'id_rol');
    }
    
}
