<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class DetalleAsignacione
 *
 * @property $id_detalle_asignacion
 * @property $id_asignacion_ambiente
 * @property $id_numero_placa
 * @property $verificacion
 * @property $id_tipo_novedad
 * @property $novedad
 * @property $solucion
 * @property $usermod_at
 * @property $status_at
 * @property $created_at
 * @property $updated_at
 *
 * @property AsignacionAmbiente $asignacionAmbiente
 * @property Inventario $inventario
 * @property TipoNovAmbiente $tipoNovAmbiente
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class DetalleAsignacione extends Model
{

    protected $primaryKey = 'id_detalle_asignacion';
    public $incrementing = false;
    
    static $rules = [
		'id_detalle_asignacion' => 'required',
		'id_asignacion_ambiente' => 'required',
		'id_numero_placa' => 'required',
		'verificacion' => 'required',
		'id_tipo_novedad' => 'required',
		'novedad' => 'required',
		'solucion' => 'required',
		'usermod_at' => 'required',
		'status_at' => 'required',
    ];

    protected $perPage = 200;

    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = ['id_detalle_asignacion','id_asignacion_ambiente','id_numero_placa','verificacion','id_tipo_novedad','novedad','solucion','usermod_at','status_at'];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function asignacionAmbiente()
    {
        return $this->hasOne('App\Models\AsignacionAmbiente', 'id_asignacion_ambiente', 'id_asignacion_ambiente');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function inventario()
    {
        return $this->hasOne('App\Models\Inventario', 'id_numero_placa', 'id_numero_placa');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function tipoNovAmbiente()
    {
        return $this->hasOne('App\Models\TipoNovAmbiente', 'id_tipo_novedad', 'id_tipo_novedad');
    }
    

}
