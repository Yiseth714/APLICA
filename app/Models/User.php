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

    
    static $rules_store = [
        'id_usuario' => 'required|unique:users,id_usuario', // Verifica si id_usuario es único en la tabla 'users'
        'email' => 'required|email|unique:users,email',
        // Otras reglas de validación para otros campos
    ];

    static $rulesupdate = [
        'name' => 'required|string|max:191',
        'email' => 'required|email|max:191',
        'telefono' => 'nullable|string|max:30',
        'direccion' => 'nullable|string|max:191',
        'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
    ];

    static $rulesUpdatePassword = [
        'current_password' => 'required|string',
        'password' => 'required|string|min:8|confirmed|different:current_password',
        'password_confirmation' => 'required|string|min:8',
    ];

    static $rulesUpdateCuenta = [
        'name' => 'required|string|max:191',
        'email' => 'required|email|max:191',
        'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
    ];
    
    protected $perPage = 5000;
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
