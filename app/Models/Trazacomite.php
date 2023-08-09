<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Trazacomite
 *
 * @property $id_traza_comite
 * @property $id_comite
 * @property $fecha
 * @property $id_estado_comite
 * @property $responsable
 * @property $usermod_at
 * @property $status_at
 * @property $created_at
 * @property $updated_at
 *
 * @property Comite $comite
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Trazacomite extends Model
{
    
    static $rules = [
		'id_traza_comite' => 'required',
		'id_comite' => 'required',
		'fecha' => 'required',
		'id_estado_comite' => 'required',
		'responsable' => 'required',
		'usermod_at' => 'required',
		'status_at' => 'required',
    ];

    protected $perPage = 20;

    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = ['id_traza_comite','id_comite','fecha','id_estado_comite','responsable','usermod_at','status_at'];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function comite()
    {
        return $this->hasOne('App\Models\Comite', 'id_comite', 'id_comite');
    }
    

}
