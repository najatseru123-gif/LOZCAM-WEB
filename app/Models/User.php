<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    // ✅ Usa tu tabla personalizada
    protected $table = 'usuarios';

    protected $fillable = [
        'nombre',
        'email',
        'password',
        'rol_id',
        'estado', // ✅ Asegúrate de incluirlo si lo usas en tu UserController
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime', // ✅ Para registrar cuándo se verifica el correo
    ];

    // ✅ Relación con roles
    public function rol()
    {
        return $this->belongsTo(Rol::class, 'rol_id');
    }

    // ✅ Relación con reportes
    public function reportes()
    {
        return $this->hasMany(Reporte::class, 'user_id');
    }
    public function asignaciones()
    {
        return $this->hasMany(\App\Models\Asignacion::class, 'usuario_id');
    }

    // Proyectos como cliente
    public function proyectos()
    {
        return $this->hasMany(Proyecto::class, 'cliente_id');
    }

    // Tareas asignadas como empleado
    public function tareasAsignadas()
    {
        return $this->hasMany(Tarea::class, 'asignado_a');
    }

    /**
     * Verifica si el usuario es un Cliente (rol_id = 4)
     * @return bool
     */
    public function esCliente(): bool
    {
        return $this->rol_id == 4;
    }

    /**
     * Verifica si el usuario es un Administrador (rol_id = 1)
     * @return bool
     */
    public function esAdministrador(): bool
    {
        return $this->rol_id == 1;
    }

    /**
     * Verifica si el usuario es un Supervisor de Obra (rol_id = 2)
     * @return bool
     */
    public function esSupervisor(): bool
    {
        return $this->rol_id == 2;
    }

    /**
     * Verifica si el usuario es de Contabilidad (rol_id = 3)
     * @return bool
     */
    public function esContabilidad(): bool
    {
        return $this->rol_id == 3;
    }

    /**
     * Obtiene el nombre del rol del usuario
     * @return string
     */
    public function getNombreRol(): string
    {
        if ($this->rol_id == 4) {
            return 'Cliente';
        }
        return $this->rol->nombre ?? 'Sin rol asignado';
    }

    /**
     * Boot method to auto-set email_verified_at on creation
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($user) {
            if (empty($user->email_verified_at)) {
                $user->email_verified_at = now();
            }
        });
    }
}
