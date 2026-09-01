<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Tiponovedade
 *
 * @property $id_tipo_novedad
 * @property $nombre
 * @property $descripcion
 * @property $usermod_at
 * @property $status_at
 * @property $created_at
 * @property $updated_at
 *
 * @property Novedade[] $novedades
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Tiponovedade extends Model
{

    protected $primaryKey = 'id_tipo_novedad';
    public $incrementing = false;
    
    static $rules = [
		'id_tipo_novedad' => 'required',
		'nombre' => 'required',
		'descripcion' => 'required',
		'usermod_at' => 'required',
		'status_at' => 'required',
    ];

    protected $perPage = 100;

    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = ['id_tipo_novedad','nombre','descripcion','usermod_at','status_at'];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function novedades()
    {
        return $this->hasMany('App\Models\Novedade', 'id_tipo_novedad', 'id_tipo_novedad');
    }
    

}
