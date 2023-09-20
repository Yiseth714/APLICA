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
    
    static $rules = [
		'id_detalle_practica' => 'required',
		'id_practica' => 'required',
		'id_usuario' => 'required',
		'nit_empresa' => 'required',
		'nom_empresa' => 'required',
		'especialidad' => 'required',
		'id_tipo_practica' => 'required',
		'finicio' => 'required',
		'ffin' => 'required',
		'jornada' => 'required',
		'id_etapa' => 'required',
		'cod_municipio' => 'required',
		'id_estado_practicante' => 'required',
		'bitacora' => 'required',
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
    protected $fillable = ['id_detalle_practica','id_practica','id_usuario','nit_empresa','nom_empresa','especialidad','id_tipo_practica','finicio','ffin','jornada','id_etapa','cod_municipio','id_estado_practicante','bitacora','observacion','usermod_at','status_at'];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function estadoPractica()
    {
        return $this->hasOne('App\Models\EstadoPractica', 'id_estado_practicante', 'id_estado_practicante');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function etapa()
    {
        return $this->hasOne('App\Models\Etapa', 'id_etapa', 'id_etapa');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function municipio()
    {
        return $this->hasOne('App\Models\Municipio', 'cod_municipio', 'cod_municipio');
    }
    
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
