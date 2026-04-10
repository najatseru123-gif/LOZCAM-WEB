<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tarea extends Model
{
    use HasFactory;

    protected $fillable = [
        'proyecto_id',
        'nombre',
        'asignado_a',
        'completada',
    ];

    protected $casts = [
        'completada' => 'boolean',
    ];

    // Relación con proyecto
    public function proyecto()
    {
        return $this->belongsTo(Proyecto::class);
    }

    // Relación con empleado asignado (User)
    public function asignado()
    {
        return $this->belongsTo(User::class, 'asignado_a');
    }
}
