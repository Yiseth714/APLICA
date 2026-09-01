<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Modulo
 *
 * @property $id_modulo
 * @property $nombre
 * @property $usermod_at
 * @property $status_at
 * @property $created_at
 * @property $updated_at
 *
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Modulo extends Model
{

    protected $primaryKey = 'id_modulo';
    public $incrementing = false;
    
    static $rules_store = [
		'id_modulo' => 'required|unique:Modulos,id_modulo',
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
    protected $fillable = ['id_modulo','nombre','usermod_at','status_at'];


}
