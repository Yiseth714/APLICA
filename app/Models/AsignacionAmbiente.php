<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class AsignacionAmbiente
 *
 * @property $id_asignacion_ambiente
 * @property $fecha
 * @property $horaI
 * @property $horaS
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

    protected $primaryKey = 'id_asignacion_ambiente';
    public $incrementing = false;
    
    static $rules = [
		'id_asignacion_ambiente' => 'required',
		'fecha' => 'required',
		'horaI' => 'required',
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
    protected $fillable = ['id_asignacion_ambiente','fecha','horaI','horaS','solicitante','id_ambiente','aceptado','observacion','dia_checkbox_1','dia_checkbox_2','dia_checkbox_3','dia_checkbox_4','dia_checkbox_5','dia_checkbox_6','usermod_at','status_at'];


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

    public function solicitanteUsuario()
    {
        return $this->belongsTo(Usuario::class, 'solicitante', 'id_usuario');
    }
    
}
