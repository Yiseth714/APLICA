<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Docplantilla
 *
 * @property $id_doc_plantilla
 * @property $nombre
 * @property $url
 * @property $usermod_at
 * @property $status_at
 * @property $created_at
 * @property $updated_at
 *
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Docplantilla extends Model
{

    protected $primaryKey = 'id_doc_plantilla';
    public $incrementing = false;
    
    static $rules = [
		'id_doc_plantilla' => 'required',
		'nombre' => 'required',
		'url' => 'required',
		'usermod_at' => 'required',
		'status_at' => 'required',
    ];

    protected $perPage = 20;

    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = ['id_doc_plantilla','nombre','url','usermod_at','status_at'];



}
