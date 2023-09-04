<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Desercione
 *
 * @property $id_desercion
 * @property $deserto
 * @property $motivo_desercion
 * @property $fdesercion
 * @property $posible_desercion
 * @property $motivo_posible_desercion
 * @property $id_usuario
 * @property $usermod_at
 * @property $status_at
 * @property $created_at
 * @property $updated_at
 *
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Desercione extends Model
{
    
    static $rules = [
		'id_desercion' => 'required',
		'deserto' => 'required',
		'motivo_desercion' => 'required',
		'fdesercion' => 'required',
		'posible_desercion' => 'required',
		'motivo_posible_desercion' => 'required',
		'id_usuario' => 'required',
		'usermod_at' => 'required',
		'status_at' => 'required',
    ];

    protected $perPage = 20;

    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = ['id_desercion','deserto','motivo_desercion','fdesercion','posible_desercion','motivo_posible_desercion','id_usuario','usermod_at','status_at'];

    public function usuario()
    {
        return $this->belongsTo('App\Usuario', 'id_usuario', 'id_usuario');
    }

}
