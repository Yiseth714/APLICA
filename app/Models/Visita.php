<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Visita
 *
 * @property $id_visita
 * @property $id_detalle_practica
 * @property $fecha
 * @property $atendido
 * @property $observaciones
 * @property $usermod_at
 * @property $status_at
 * @property $created_at
 * @property $updated_at
 *
 * @property DetallePractica $detallePractica
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Visita extends Model
{
    
    static $rules = [
		'id_visita' => 'required',
		'id_detalle_practica' => 'required',
		'fecha' => 'required',
		'atendido' => 'required',
		'observaciones' => 'required',
		'usermod_at' => 'required',
		'status_at' => 'required',
    ];

    protected $perPage = 20;

    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = ['id_visita','id_detalle_practica','fecha','atendido','observaciones','usermod_at','status_at'];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function detallePractica()
    {
        return $this->hasOne('App\Models\DetallePractica', 'id_detalle_practica', 'id_detalle_practica');
    }
    

}
