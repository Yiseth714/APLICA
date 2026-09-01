<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Asistencia
 *
 * @property $id_asistencia
 * @property $id_ficha_academica
 * @property $fecha
 * @property $hinicio
 * @property $hfin
 * @property $instructor
 * @property $id_ambiente
 * @property $usermod_at
 * @property $status_at
 * @property $created_at
 * @property $updated_at
 *
 * @property Fichaacademica $fichaacademica
 * @property Novedade[] $novedades
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Asistencia extends Model
{

    protected $table = 'asistencias';

    protected $primaryKey = 'id_asistencia';

    static $rules = [
        //'id_asistencia' => 'required',
        'id_ficha_academica' => 'required',
        'fecha' => 'required',
        'hinicio' => 'required',
        'hfin' => 'required',
        'instructor' => 'required',
        'id_ambiente' => 'required',
        'usermod_at' => 'required',
        'status_at' => 'required',
    ];

    protected $primaryKey = 'id_asistencia';
    public $incrementing = false;

    protected $perPage = 2000;

    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = ['id_asistencia', 'id_ficha_academica', 'fecha', 'hinicio', 'hfin', 'instructor', 'id_ambiente', 'usermod_at', 'status_at'];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function fichaacademica()
    {
        return $this->hasOne('App\Models\Fichaacademica', 'id_ficha_academica', 'id_ficha_academica');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function novedades()
    {
        return $this->hasMany('App\Models\Novedade', 'id_asistencia', 'id_asistencia');
    }

    public function instructorUsuario()
    {
        return $this->belongsTo(Usuario::class, 'instructor', 'id_usuario');
    }

    public function fichaAcademicaAsistencia()
    {
        return $this->belongsTo(Fichaacademica::class, 'id_ficha_academica', 'id_ficha_academica');
    }

    public function ambientes()
    {
        return $this->hasOne(Ambiente::class, 'id_ambiente', 'id_ambiente');
    }
}
