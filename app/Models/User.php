<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

use Illuminate\Database\Eloquent\Model;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    static $rules = [
        'id' => 'required',
        'name' => 'required',
        'id_usuario' => 'required|unique:users,id_usuario',
        // 'foto' => 'required',
        'email' => 'required|unique:users,email',
        'password' => 'required',
        'usermod_at' => 'required',
        'status_at' => 'required',
    ];

    static $rulesupdate = [
        'name' => 'required',
        // 'id_usuario' => 'required',
        // 'foto' => 'required',

    ];

    static $rulesUpdatePassword = [
        'password' => 'required',
        'password_confirmation' => 'required',
        // 'id_usuario' => 'required',
        // 'foto' => 'required',

    ];

    static $rulesUpdateCuenta = [
        'name' => 'required',
        'email' => 'required',

    ];
    protected $perPage = 500;
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'id',
        'name',
        'id_usuario',
        'foto',
        'email',
        'password',
        'usermod_at',
        'status_at'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    //Con esta función traemos los campos(datos) que necesitamos de la tabla usuarios
    public function usuario()
    {
        return $this->hasOne('App\Models\Usuario', 'id_usuario', 'id_usuario');
    }

    public function updateCuenta(array $datos)
    {
        $this->updateCuenta($datos);
    }

    
}
