<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
        'team_name'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function hasRole($roleName)
    {
        return $this->role && $this->role->nombre === $roleName;
    }

    /**
     * Verifica si es administrador
     */
    public function isAdmin()
    {
        return $this->hasRole('admin');
    }

    /**
     * Verifica si es entrenador
     */
    public function isEntrenador()
    {
        return $this->hasRole('entrenador');
    }

    /**
     * Obtiene el equipo asignado al entrenador
     */
    // Agrega esta relación
    public function equipo()
    {
        return $this->hasOne(Equipo::class, 'user_id');
    }
}
