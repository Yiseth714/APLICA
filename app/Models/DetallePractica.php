<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class DetallePractica
 *
 * @property $id_detalle_practica
 * @property $id_practica
 * @property $id_usuario
 * @property $nit_empresa
 * @property $nom_empresa
 * @property $especialidad
 * @property $id_tipo_practica
 * @property $finicio
 * @property $ffin
 * @property $jornada
 * @property $id_etapa
 * @property $cod_municipio
 * @property $id_estado_practicante
 * @property $bitacora
 * @property $observacion
 * @property $usermod_at
 * @property $status_at
 * @property $created_at
 * @property $updated_at
 *
 * @property EstadoPractica $estadoPractica
 * @property Etapa $etapa
 * @property Municipio $municipio
 * @property Practica $practica
 * @property TipoPractica $tipoPractica
 * @property Visita[] $visitas
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class DetallePractica extends Model
{

    protected $primaryKey = 'id_detalle_practica';
    public $incrementing = false;

    static $rules = [
        'id_detalle_practica' => 'required',
        'id_practica' => 'required',
        'id_usuario' => 'required',
        'observacion' => 'required',
        'usermod_at' => 'required',
        'status_at' => 'required',
    ];

    protected $perPage = 1000;

    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id_detalle_practica',
        'id_practica',
        'id_usuario',
        'lider',
        'fecha_concertacion',
        'fecha_primer_visita',
        'fecha_visita_final',
        'nit_empresa',
        'nom_empresa',
        'especialidad',
        'id_tipo_practica',
        'finicio',
        'ffin',
        'bitacora',
        'correo_electronico',
        'telefono',
        'observacion',
        'usermod_at',
        'status_at',
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function practica()
    {
        return $this->hasOne('App\Models\Practica', 'id_practica', 'id_practica');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function usuario()
    {
        return $this->hasOne('App\Models\Usuario', 'id_usuario', 'id_usuario');
    }

    /**
    * @return \Illuminate\Database\Eloquent\Relations\HasOne
    */
    public function liderSegui()
    {
        return $this->hasOne('App\Models\Usuario', 'id_usuario', 'lider');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function lideres()
    {
        return $this->belongsToMany('App\Models\Usuario', 'detalle_practica_lideres', 'id_detalle_practica', 'id_usuario');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function tipoPractica()
    {
        return $this->hasOne('App\Models\TipoPractica', 'id_tipo_practica', 'id_tipo_practica');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function visitas()
    {
        return $this->hasMany('App\Models\Visita', 'id_detalle_practica', 'id_detalle_practica');
    }
}
