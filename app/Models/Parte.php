<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Parte
 *
 * @property $id_parte
 * @property $id_comite
 * @property $id_usuario
 * @property $usermod_at
 * @property $status_at
 * @property $created_at
 * @property $updated_at
 *
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Parte extends Model
{

  protected $primaryKey = 'id_parte';
  public $incrementing = false;

  static $rules = [
    'id_parte' => 'required',
    // 'id_comite' => 'required',
    'id_usuario' => 'required',
    // 'id_motivo_citacion' => 'required',
    'usermod_at' => 'required',
    'status_at' => 'required',
  ];

  protected $perPage = 20;

  /**
   * Attributes that should be mass-assignable.
   *
   * @var array
   */
  protected $fillable = ['id_parte', 'id_comite', 'id_usuario', 'id_motivo_citacion', 'usermod_at', 'status_at'];

  public function comite()
  {
    return $this->hasOne('App\Models\Comite', 'id_comite', 'id_comite');
  }

  public function usuario()
  {
    return $this->hasMany('App\Models\Usuario', 'id_usuario', 'id_usuario');
  }
}
