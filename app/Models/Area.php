<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Area
 *
 * @property $id_area
 * @property $nombre
 * @property $descripcion
 * @property $usermod_at
 * @property $status_at
 * @property $created_at
 * @property $updated_at
 *
 * @property Programa[] $programas
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Area extends Model
{

    protected $primaryKey = 'id_area';
    public $incrementing = false;
    
    static $rules_store = [
		'id_area' => 'required|unique:areas,id_area',
		'nombre' => 'required',
		'descripcion' => 'required',
		'usermod_at' => 'required',
		'status_at' => 'required',
    ];

    static $rules_edit = [
      'id_area' => 'required',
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
    protected $fillable = ['id_area','nombre','descripcion','usermod_at','status_at'];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function programas()
    {
        return $this->hasMany('App\Models\Programa', 'id_area', 'id_area');
    }
    

}
