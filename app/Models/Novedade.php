<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Usuario;


/**
 * Class Novedade
 *
 * @property $id_novedad
 * @property $id_tipo_novedad
 * @property $categoria
 * @property $id_asistencia
 * @property $id_usuario
 * @property $justificacion
 * @property $usermod_at
 * @property $status_at
 * @property $created_at
 * @property $updated_at
 *
 * @property Asistencia $asistencia
 * @property Documento[] $documentos
 * @property Tiponovedade $tiponovedade
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Novedade extends Model
{
    
    static $rules = [
		'id_novedad' => 'required',
		'id_tipo_novedad' => 'required',
		'categoria' => 'required',
		'id_asistencia' => 'required',
		'id_usuario' => 'required',
		'justificacion' => 'required',
        'file' => 'required',
		'usermod_at' => 'required',
		'status_at' => 'required',
    ];

    protected $perPage = 500;

    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = ['id_novedad','id_tipo_novedad','categoria','id_asistencia','id_usuario','justificacion','url','usermod_at','status_at'];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function asistencia()
    {
        return $this->hasOne('App\Models\Asistencia', 'id_asistencia', 'id_asistencia');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    // public function documentos()
    // {
    //     return $this->hasMany('App\Models\Documento', 'id_novedad', 'id_novedad');
    // }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function tiponovedade()
    {
        return $this->hasOne('App\Models\Tiponovedade', 'id_tipo_novedad', 'id_tipo_novedad');
    }
    
    // protected $table = 'novedades';
    // protected $primaryKey = 'id_novedade';

    //Relación con el modelo Usuario
    public function usuarios()
    {
        return $this->belongsTo(Usuario::class, 'id_usuario', 'id_usuario');
    }
}
