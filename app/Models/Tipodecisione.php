<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Tipodecisione
 *
 * @property $id_tipo_decision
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
class Tipodecisione extends Model
{

    protected $primaryKey = 'id_tipo_decision';
    public $incrementing = false;
    
    static $rules = [
		'id_tipo_decision' => 'required',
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
    protected $fillable = ['id_tipo_decision','nombre','usermod_at','status_at'];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function comites()
    {
        return $this->hasMany('App\Models\Comite', 'id_tipo_decision', 'id_tipo_decision');
    }
    

}
