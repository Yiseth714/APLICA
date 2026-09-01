<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Desercione
 *
 * @property $id_desercion
 * @property $id_usuario
 * @property $situacion_riesgo
 * @property $causa_situacion_riesgo
 * @property $escala_caso
 * @property $persona_recibe_caso
 * @property $acciones_adelantadas
 * @property $motivo_posible_desercion
 * @property $estado_aprendiz_final_trimestre
 * @property $usermod_at
 * @property $status_at
 * @property $created_at
 * @property $updated_at
 *
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Desercione extends Model
{

    protected $primaryKey = 'id_desercion';
    public $incrementing = false;
    
    static $rules_create = [
		'id_desercion' => 'required',
		'id_usuario' => 'required',
		'situacion_riesgo' => 'required',
		'causa_situacion_riesgo' => 'required',
		'escala_caso' => 'required',
		'persona_recibe_caso' => 'required',
		'usermod_at' => 'required',
		'status_at' => 'required',
    ];

    static $rules_update = [
      'acciones_adelantadas' => 'required',
      'estado_aprendiz_final_trimestre' => 'required',
      'usermod_at' => 'required',
      'status_at' => 'required',
      ];

    protected $perPage = 5000;

    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = ['id_desercion','id_usuario','situacion_riesgo','causa_situacion_riesgo','escala_caso','persona_recibe_caso','acciones_adelantadas', 'estado_aprendiz_final_trimestre','usermod_at','status_at'];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'id_usuario', 'id_usuario');
    }

}
