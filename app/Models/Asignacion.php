<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Asignacion extends Model
{
    use HasFactory;

    protected $table = 'asignaciones'; // ✅ Esto es lo más importante

    protected $fillable = [
        'obra_id',
        'usuario_id',
        'rol_asignado',
        'fecha_asignacion',
        'estado',
    ];

    public function obra()
    {
        return $this->belongsTo(\App\Models\Obra::class, 'obra_id');
    }

    public function usuario()
    {
        return $this->belongsTo(\App\Models\User::class, 'usuario_id');
    }
}
