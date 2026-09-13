<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Practica
 *
 * @property $id_practica
 * @property $id_ficha_academica
 * @property $responsable
 * @property $observacion
 * @property $usermod_at
 * @property $status_at
 * @property $created_at
 * @property $updated_at
 *
 * @property DetallePractica[] $detallePracticas
 * @property Fichaacademica $fichaacademica
 * @property Usuario $usuario
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Practica extends Model
{

    protected $primaryKey = 'id_practica';
    public $incrementing = false;
    
    static $rules = [
		'id_practica' => 'required',
		'id_ficha_academica' => 'required',
		'responsable' => 'required',
		'observacion' => 'required',
		'usermod_at' => 'required',
		'status_at' => 'required',
    ];

    protected $perPage = 20;

    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = ['id_practica','id_ficha_academica','responsable', 'lider','observacion','usermod_at','status_at'];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function detallePracticas()
    {
        return $this->hasMany('App\Models\DetallePractica', 'id_practica', 'id_practica');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function fichaacademica()
    {
        return $this->hasOne('App\Models\Fichaacademica', 'id_ficha_academica', 'id_ficha_academica');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function usuario()
    {
        return $this->hasOne('App\Models\Usuario', 'id_usuario', 'responsable');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function lideres()
    {
        return $this->belongsToMany('App\Models\Usuario', 'practica_lideres', 'id_practica', 'id_usuario');
    }
    
      /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function liderSegui()
    {
        return $this->hasOne('App\Models\Usuario', 'id_usuario', 'lider');
    }

}
