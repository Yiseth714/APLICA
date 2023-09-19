<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class AsignacionAmbiente
 *
 * @property $id_asignacion_ambiente
 * @property $fingreso
 * @property $fentrega
 * @property $solicitante
 * @property $id_ambiente
 * @property $usermod_at
 * @property $status_at
 * @property $created_at
 * @property $updated_at
 *
 * @property Ambiente $ambiente
 * @property DetalleAsignacione[] $detalleAsignaciones
 * @property Usuario $usuario
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class AsignacionAmbiente extends Model
{
    
    static $rules = [
		'id_asignacion_ambiente' => 'required',
		'fingreso' => 'required',
		'fentrega' => 'required',
		'solicitante' => 'required',
		'id_ambiente' => 'required',
		'usermod_at' => 'required',
		'status_at' => 'required',
    ];

    protected $perPage = 20;

    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = ['id_asignacion_ambiente','fingreso','fentrega','solicitante','id_ambiente','usermod_at','status_at'];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function ambiente()
    {
        return $this->hasOne('App\Models\Ambiente', 'id_ambiente', 'id_ambiente');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function detalleAsignaciones()
    {
        return $this->hasMany('App\Models\DetalleAsignacione', 'id_asignacion_ambiente', 'id_asignacion_ambiente');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function usuario()
    {
        return $this->hasOne('App\Models\Usuario', 'id_usuario', 'id_usuario');
    }
    

}
