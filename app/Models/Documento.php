<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Documento
 *
 * @property $id_documento
 * @property $id_novedad
 * @property $nombre
 * @property $url
 * @property $usermod_at
 * @property $status_at
 * @property $created_at
 * @property $updated_at
 *
 * @property Novedade $novedade
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Documento extends Model
{

  static $rules = [
    'id_documento' => 'required',
    'id_novedad' => 'required',
    'nombre' => 'required',
    'file' => 'required',
    'usermod_at' => 'required',
    'status_at' => 'required',
  ];

  protected $perPage = 500;


  static $rulesupdate = [
    'id_novedad' => 'required',
    'nombre' => 'required',
    // 'url' => 'required',

  ];
  protected $primaryKey = 'id_documento';



  /**
   * Attributes that should be mass-assignable.
   *
   * @var array
   */
  protected $fillable = ['id_documento', 'id_novedad', 'nombre', 'url', 'usermod_at', 'status_at'];


  /**
   * @return \Illuminate\Database\Eloquent\Relations\HasOne
   */
  public function novedade()
  {
    return $this->hasOne('App\Models\Novedade', 'id_novedad', 'id_novedad');
  }
}
