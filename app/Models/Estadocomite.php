<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Estadocomite
 *
 * @property $id_estado_comite
 * @property $nombre
 * @property $usermod_at
 * @property $status_at
 * @property $created_at
 * @property $updated_at
 *
 * @property Comite[] $comites
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Estadocomite extends Model
{

    protected $primaryKey = 'id_estado_comite';
    public $incrementing = false;
    
    static $rules = [
		'id_estado_comite' => 'required',
		'nombre' => 'required',
		'usermod_at' => 'required',
		'status_at' => 'required',
    ];

    protected $perPage = 20;

    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = ['id_estado_comite','nombre','usermod_at','status_at'];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function comites()
    {
        return $this->hasMany('App\Models\Comite', 'id_estado_comite', 'id_estado_comite');
    }
    

}
