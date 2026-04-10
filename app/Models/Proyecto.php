<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Proyecto extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'descripcion',
        'cliente_id',
        'whatsapp_link',
        'latitud',
        'longitud',
    ];

    // Relación con cliente (User)
    public function cliente()
    {
        return $this->belongsTo(User::class, 'cliente_id');
    }

    // Relación con tareas
    public function tareas()
    {
        return $this->hasMany(Tarea::class);
    }

    /**
     * Progreso del proyecto: (tareas completadas / total tareas) * 100
     */
    public function getProgresoAttribute(): float
    {
        $total = $this->tareas()->count();
        if ($total === 0) {
            return 0.0;
        }
        $completadas = $this->tareas()->where('completada', true)->count();
        return ($completadas / $total) * 100;
    }
}
