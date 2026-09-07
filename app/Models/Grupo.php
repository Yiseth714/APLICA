<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Grupo
 *
 * @property $id_grupo
 * @property $id_ficha_academica
 * @property $id_usuario
 * @property $usermod_at
 * @property $status_at
 * @property $created_at
 * @property $updated_at
 *
 * @property Fichaacademica $fichaacademica
 * @property Usuario $usuario
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Grupo extends Model
{

    protected $primaryKey = 'id_grupo';
    public $incrementing = false;
    
    static $rules = [
		'id_grupo' => 'required',
		'id_ficha_academica' => 'required|exists:fichaacademicas,id_ficha_academica',
		'id_usuario' => 'required|exists:usuarios,id_usuario',
		'usermod_at' => 'required',
		'status_at' => 'required',
    ];

    protected $perPage = 50;

    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = ['id_grupo','id_ficha_academica','id_usuario','usermod_at','status_at'];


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
        return $this->hasOne('App\Models\Usuario', 'id_usuario', 'id_usuario');
    }
    

}
