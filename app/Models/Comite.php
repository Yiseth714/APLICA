<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Comite
 *
 * @property $id_comite
 * @property $finicio
 * @property $ffin
 * @property $descargos
 * @property $id_tipo_decision
 * @property $decision
 * @property $apelacion
 * @property $id_estado_comite
 * @property $id_motivo_citacion
 * @property $usermod_at
 * @property $status_at
 * @property $created_at
 * @property $updated_at
 *
 * @property Agenda[] $agendas
 * @property Estadocomite $estadocomite
 * @property Motivocitacione $motivocitacione
 * @property Planmejoramiento[] $planmejoramientos
 * @property Tipodecisione $tipodecisione
 * @property Trazacomite[] $trazacomites
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Comite extends Model
{

    protected $primaryKey = 'id_comite';
    public $incrementing = false;

    static $rules = [
        'id_comite' => 'required',
        'finicio' => 'required',
        'hora' => 'required',
        // 'descargos' => 'required',
        'reglamento' => 'required',
        'id_tipo_decision' => 'required',
        // 'decision' => 'required',
        // 'apelacion' => 'required',
        'id_estado_comite' => 'required',
        'id_motivo_citacion' => 'required',
        'usermod_at' => 'required',
        'status_at' => 'required',
    ];

    protected $perPage = 20;

    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = ['id_comite', 'hora', 'finicio', 'reglamento', 'descargos', 'id_tipo_decision', 'decision', 'apelacion', 'id_estado_comite', 'id_motivo_citacion', 'usermod_at', 'status_at'];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function agendas()
    {
        return $this->hasMany('App\Models\Agenda', 'id_comite', 'id_comite');
    }

    public function partes()
    {
        return $this->hasMany('App\Models\Parte', 'id_comite', 'id_comite');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function estadocomite()
    {
        return $this->hasOne('App\Models\Estadocomite', 'id_estado_comite', 'id_estado_comite');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function motivocitacione()
    {
        return $this->hasOne('App\Models\Motivocitacione', 'id_motivo_citacion', 'id_motivo_citacion');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function planmejoramientos()
    {
        return $this->hasMany('App\Models\Planmejoramiento', 'id_comite', 'id_comite');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function tipodecisione()
    {
        return $this->hasOne('App\Models\Tipodecisione', 'id_tipo_decision', 'id_tipo_decision');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function trazacomites()
    {
        return $this->hasMany('App\Models\Trazacomite', 'id_comite', 'id_comite');
    }

    public function solicitanteMotivo()
    {
        return $this->belongsTo(Motivocitacione::class, 'solicitante', 'id_motivo_citacion');
    }

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'solicitante');
    }

    // En el modelo Comite
    public function motivocitaciones()
    {
        return $this->belongsTo(Motivocitacione::class, 'id_motivo_citacion', 'id_motivo_citacion');
    }

    public function usuarios()
    {
        return $this->belongsTo(Usuario::class, 'id_usuario', 'id_usuario');
    }

    public function motivoCitacion()
    {
        return $this->hasOne(Motivocitacione::class, 'id_motivo_citacion', 'id_motivo_citacion');
    }
}
