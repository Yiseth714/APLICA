<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Planmejoramiento
 *
 * @property $id_plan_mejoramiento
 * @property $id_comite
 * @property $actividad
 * @property $fecha_entrega
 * @property $responsable
 * @property $usermod_at
 * @property $status_at
 * @property $created_at
 * @property $updated_at
 *
 * @property Comite $comite
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Planmejoramiento extends Model
{

    protected $primaryKey = 'id_plan_mejoramiento';
    public $incrementing = false;

  static $rules = [
    'id_plan_mejoramiento' => 'required',
    'id_comite' => 'nullable',
    'actividad' => 'required',
    'fecha_entrega' => 'required',
    'responsable' => 'required',
    // 'aprobado' => 'required',
    'usermod_at' => 'required',
    'status_at' => 'required',
  ];

  protected $perPage = 20;

  /**
   * Attributes that should be mass-assignable.
   *
   * @var array
   */
  protected $fillable = ['id_plan_mejoramiento', 'id_comite', 'actividad', 'fecha_entrega', 'responsable', 'aprobado', 'id_documento', 'usermod_at', 'status_at'];


  /**
   * @return \Illuminate\Database\Eloquent\Relations\HasOne
   */
  public function comite()
  {
    return $this->hasOne('App\Models\Comite', 'id_comite', 'id_comite');
  }

  public function documento()
  {
    return $this->belongsTo('App\Models\Documento', 'id_documento', 'id_documento');
  }

  public function responsablePlan()
  {
    return $this->belongsTo(Usuario::class, 'responsable', 'id_usuario');
  }

  public function getPlanMejoramientoComite()
  {
    return $this->hasMany(Comite::class)
      ->with(['motivocitacione.usuario:id_usuario,nombre,apellido'])
      ->where('status_at', 'A')
      ->get(['id_comite']);
  }
}
