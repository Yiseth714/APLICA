<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Agenda
 *
 * @property $id_agenda
 * @property $id_comite
 * @property $fecha
 * @property $hora
 * @property $usermod_at
 * @property $status_at
 * @property $created_at
 * @property $updated_at
 *
 * @property Comite $comite
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Agenda extends Model
{

    protected $primaryKey = 'id_agenda';
    public $incrementing = false;
    
    static $rules = [
		'id_agenda' => 'required',
		'id_comite' => 'nullable',
		'fecha' => 'required',
		// 'hora' => 'required',
		'usermod_at' => 'required',
		'status_at' => 'required',
    ];

    protected $perPage = 20;

    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = ['id_agenda','id_comite','fecha','hora','usermod_at','status_at'];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function comite()
    {
        return $this->hasOne('App\Models\Comite', 'id_comite', 'id_comite');
    }
    

}
