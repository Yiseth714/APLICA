<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Class Usuario
 *
 * @property $id_usuario
 * @property $id_rol
 * @property $nombre
 * @property $apellido
 * @property $correo
 * @property $telefono
 * @property $direccion
 * @property $usermod_at
 * @property $status_at
 * @property $created_at
 * @property $updated_at
 *
 * @property Grupo[] $grupos
 * @property Role $role
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Usuario extends Model
{

    protected $table = 'usuarios';

    static $rules_store = [
        'id_usuario' => 'required|unique:usuarios,id_usuario',
        'id_rol' => 'required',
        'nombre' => 'required',
        'apellido' => 'required',
        // 'correo' => 'required',
        // 'telefono' => 'required',
        // 'direccion' => 'required',
        'usermod_at' => 'required',
        'status_at' => 'required',
    ];

    static $rules_edit = [
        'id_usuario' => 'required',
        'id_rol' => 'required',
        'nombre' => 'required',
        'apellido' => 'required',
        // 'correo' => 'required',
        // 'telefono' => 'required',
        // 'direccion' => 'required',
        'usermod_at' => 'required',
        'status_at' => 'required',
    ];

    protected $perPage = 500;

    protected $primaryKey = 'id_usuario';
    public $incrementing = false;
    protected $keyType = 'string';

    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = ['id_usuario', 'id_rol', 'nombre', 'apellido', 'correo', 'telefono', 'direccion', 'usermod_at', 'status_at'];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function grupos()
    {
        return $this->hasMany('App\Models\Grupo', 'id_usuario', 'id_usuario');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function role()
    {
        return $this->hasOne('App\Models\Role', 'id_rol', 'id_rol');
    }
}
