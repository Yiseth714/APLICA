<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Motivocitacione
 *
 * @property $id_motivo_citacion
 * @property $es_falta
 * @property $reglamento
 * @property $solicitante
 * @property $justificacion
 * @property $prioridad
 * @property $usermod_at
 * @property $status_at
 * @property $created_at
 * @property $updated_at
 *
 * @property Comite[] $comites
 * @property Reglamento $reglamento
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Motivocitacione extends Model
{

    protected $primaryKey = 'id_motivo_citacion';
    public $incrementing = false;

    static $rules = [
        'id_motivo_citacion' => 'required',
        'id_usuario' => 'required',
        'es_falta' => 'required',
        'solicitante' => 'required',
        'justificacion' => 'required',
        'prioridad' => 'required',
        'usermod_at' => 'required',
        'status_at' => 'required',
    ];

    protected $perPage = 20;

    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = ['id_motivo_citacion', 'id_usuario', 'es_falta', 'solicitante', 'justificacion', 'prioridad', 'usermod_at', 'status_at'];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function comites()
    {
        return $this->hasMany('App\Models\Comite', 'id_motivo_citacion', 'id_motivo_citacion');
    }

    public function solicitanteUsuario()
    {
        return $this->belongsTo(Usuario::class, 'solicitante', 'id_usuario');
    }

    public function usuarios()
    {
        return $this->belongsTo(Usuario::class, 'id_usuario', 'id_usuario');
    }

    public function usuario1()
    {
        return $this->hasOne('App\Models\Usuario', 'id_usuario', 'id_usuario');
    }

    public function comite()
    {
        return $this->belongsTo(Comite::class, 'id_motivo_citacion', 'id_motivo_citacion');
    }
}
