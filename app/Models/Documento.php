<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Documento
 *
 * @property $id_documento
 * @property $id_usuario
 * @property $origen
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
    'id_usuario' => 'required',
    'origen' => 'required',
    'nombre' => 'required',
    // 'url' => 'required',
    'usermod_at' => 'required',
    'status_at' => 'required',
  ];

  protected $perPage = 500;


  static $rulesupdate = [
    'id_usuario' => 'required',
    'nombre' => 'required',
    // 'url' => 'required',

  ];
  protected $primaryKey = 'id_documento';
  public $incrementing = false;



  /**
   * Attributes that should be mass-assignable.
   *
   * @var array
   */
  protected $fillable = ['id_documento', 'id_usuario', 'origen', 'nombre', 'url', 'archivo', 'mime_type', 'tamano', 'usermod_at', 'status_at'];


  /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function usuario()
    {
        return $this->hasOne('App\Models\Usuario', 'id_usuario', 'id_usuario');
    }
}
