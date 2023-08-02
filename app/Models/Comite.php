<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Documento
 *
 * @property $id_comite
 * @property $finicio
 * @property $ffin
 * @property $descargos
 * @property $usermod_at
 * @property $status_at
 * @property $created_at
 * @property $updated_at
 *
 * @property 
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Comite extends Model
{
    static $rules = [
        'id_comite' => 'required',
        'finicio' => 'required',
        'ffin' => 'required',
        'descargos' => 'required',
        'usermod_at' => 'required',
        'status_at' => 'required',
    ];

  protected $perPage = 20;
  
  protected $primaryKey = 'id_documento';



  /**
   * Attributes that should be mass-assignable.
   *
   * @var array
   */
  protected $fillable = ['id_comite', 'finicio', 'ffin', 'descargos', 'usermod_at', 'status_at'];


  /**
   * @return \Illuminate\Database\Eloquent\Relations\HasOne
   */

}