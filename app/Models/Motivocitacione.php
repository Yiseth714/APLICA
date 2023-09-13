<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Motivocitacione
 *
 * @property $id_motivo_citacion
 * @property $id_reglamento
 * @property $es_falta
 * @property $solicitante
 * @property $justificacion
 * @property $prioridad
 * @property $usermod_at
 * @property $status_at
 * @property $created_at
 * @property $updated_at
 *
 * @property Comite[] $comites
 * @property Reglamento $reglamento
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Motivocitacione extends Model
{
    
    static $rules = [
		'id_motivo_citacion' => 'required',
		'es_falta' => 'required',
        'reglamento' => 'required',
		'solicitante' => 'required',
		'justificacion' => 'required',
		'prioridad' => 'required',
		'usermod_at' => 'required',
		'status_at' => 'required',
    ];

    protected $perPage = 20;

    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = ['id_motivo_citacion','es_falta','reglamento','solicitante','justificacion','prioridad','usermod_at','status_at'];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function comites()
    {
        return $this->hasMany('App\Models\Comite', 'id_motivo_citacion', 'id_motivo_citacion');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function reglamento()
    {
        return $this->hasOne('App\Models\Reglamento', 'id_reglamento', 'id_reglamento');
    }
    

}
