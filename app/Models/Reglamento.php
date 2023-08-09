<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Reglamento
 *
 * @property $id_reglamento
 * @property $capitulo
 * @property $articulo
 * @property $descripcion
 * @property $usermod_at
 * @property $status_at
 * @property $created_at
 * @property $updated_at
 *
 * @property Motivocitacione[] $motivocitaciones
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Reglamento extends Model
{
    
    static $rules = [
		'id_reglamento' => 'required',
		'capitulo' => 'required',
		'articulo' => 'required',
		'descripcion' => 'required',
		'usermod_at' => 'required',
		'status_at' => 'required',
    ];

    protected $perPage = 20;

    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = ['id_reglamento','capitulo','articulo','descripcion','usermod_at','status_at'];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function motivocitaciones()
    {
        return $this->hasMany('App\Models\Motivocitacione', 'id_reglamento', 'id_reglamento');
    }
    

}
