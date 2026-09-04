<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Inventario
 *
 * @property $id_numero_placa
 * @property $nombre
 * @property $descripcion
 * @property $id_categoria
 * @property $id_ambiente
 * @property $usermod_at
 * @property $status_at
 * @property $created_at
 * @property $updated_at
 *
 * @property Ambiente $ambiente
 * @property Categoria $categoria
 * @property DetalleAsignacione[] $detalleAsignaciones
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Inventario extends Model
{

    protected $primaryKey = 'id_numero_placa';
    public $incrementing = false;
    protected $keyType = 'string';

    static $rules_store = [
		'id_numero_placa' => 'required|unique:inventarios,id_numero_placa',
		'nombre' => 'required',
		'descripcion' => 'required',
		'id_ambiente' => 'required',
		'usermod_at' => 'required',
		'status_at' => 'required',
    ];

    static $rules_edit = [
		'id_numero_placa' => 'required',
		'nombre' => 'required',
		'descripcion' => 'required',
		'id_ambiente' => 'required',
		'usermod_at' => 'required',
		'status_at' => 'required',
    ];

    protected $perPage = 2500;

    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = ['id_numero_placa','nombre','descripcion','id_categoria','id_ambiente','usermod_at','status_at'];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function ambiente()
    {
        return $this->hasOne('App\Models\Ambiente', 'id_ambiente', 'id_ambiente');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function categoria()
    {
        return $this->hasOne('App\Models\Categoria', 'id_categoria', 'id_categoria');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function detalleAsignaciones()
    {
        return $this->hasMany('App\Models\DetalleAsignacione', 'id_numero_placa', 'id_numero_placa');
    }
    

}
