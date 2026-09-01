<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Formulario
 *
 * @property $id_formulario
 * @property $nombre
 * @property $usermod_at
 * @property $status_at
 * @property $created_at
 * @property $updated_at
 *
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Formulario extends Model
{

    protected $primaryKey = 'id_formulario';
    public $incrementing = false;
    
    static $rules = [
		'id_formulario' => 'required|unique:Formularios,id_formulario',
		'nombre' => 'required',
		'usermod_at' => 'required',
		'status_at' => 'required',
    ];

    protected $perPage = 10;

    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = ['id_formulario','nombre','usermod_at','status_at'];

}
