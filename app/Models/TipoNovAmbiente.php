<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class TipoNovAmbiente
 *
 * @property $id_tipo_novedad
 * @property $nombre
 * @property $usermod_at
 * @property $status_at
 * @property $created_at
 * @property $updated_at
 *
 * @property DetalleAsignacione[] $detalleAsignaciones
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class TipoNovAmbiente extends Model
{

    protected $primaryKey = 'id_tipo_novedad';
    public $incrementing = false;
    
    static $rules = [
		'id_tipo_novedad' => 'required',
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
    protected $fillable = ['id_tipo_novedad','nombre','usermod_at','status_at'];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function detalleAsignaciones()
    {
        return $this->hasMany('App\Models\DetalleAsignacione', 'id_tipo_novedad', 'id_tipo_novedad');
    }
    

}
