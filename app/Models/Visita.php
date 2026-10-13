<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Visita
 *
 * @property $id_visita
 * @property $id_usuario
 * @property $fecha
 * @property $atendido
 * @property $observaciones
 * @property $usermod_at
 * @property $status_at
 * @property $created_at
 * @property $updated_at
 *
 * @property DetallePractica $detallePractica
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Visita extends Model
{

    protected $primaryKey = 'id_visita';
    public $incrementing = false;
    
    static $rules = [
		'id_visita' => 'required',
		'id_usuario' => 'required',
		'fecha' => 'required',
		'atendido' => 'required',
		'observaciones' => 'required',
		'usermod_at' => 'required',
		'status_at' => 'required',
		// Sin esta regla, un archivo que excede upload_max_filesize se descarta
		// en silencio porque hasFile() devuelve false y la visita se guarda sin
		// documento y sin avisar nada.
		'file' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx,xls,xlsx|max:10240',
    ];

    protected $perPage = 20;

    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = ['id_visita','id_usuario','fecha','atendido','observaciones','id_documento','usermod_at','status_at'];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function usuario()
    {
        return $this->hasOne('App\Models\Usuario', 'id_usuario', 'id_usuario');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function documento()
    {
        return $this->belongsTo('App\Models\Documento', 'id_documento', 'id_documento');
    }
}
