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
 * @property $id_creador
 * @property $nombre_creador
 * @property $usermod_at
 * @property $status_at
 * @property $created_at
 * @property $updated_at
 *
 * @property Asistencia $asistencia
 * @property Documento[] $documentos
 * @property Tiponovedade $tiponovedade
 * @property Usuario $creador
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Novedade extends Model
{

    protected $primaryKey = 'id_novedad';
    public $incrementing = false;
    
    static $rules = [
		'id_novedad' => 'required',
		'id_tipo_novedad' => 'required',
		'categoria' => 'required',
		'id_asistencia' => 'required',
		'id_usuario' => 'required',
		'justificacion' => 'required',
        // 'id_documento' => 'required',
        'usermod_at' => 'required',
		'status_at' => 'required',
    ];

    protected $perPage = 500;

    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = ['id_novedad','id_tipo_novedad','categoria','id_asistencia','id_usuario','justificacion','id_documento','id_creador','nombre_creador','usermod_at','status_at'];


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
    public function documentos()
    {
        return $this->belongsTo('App\Models\Documento', 'id_documento', 'id_documento');
    }

    public function documento()
    {
        return $this->belongsTo('App\Models\Documento', 'id_documento', 'id_documento');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function tiponovedade()
    {
        return $this->hasOne('App\Models\Tiponovedade', 'id_tipo_novedad', 'id_tipo_novedad');
    }
    
    public function usuarios()
    {
        return $this->belongsTo(Usuario::class, 'id_usuario', 'id_usuario');
    }

    /**
     * Usuario que registró la novedad. Se guarda al crear y no se modifica
     * en posteriores ediciones (a diferencia de usermod_at).
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function creador()
    {
        return $this->belongsTo(Usuario::class, 'id_creador', 'id_usuario');
    }
}
