<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Obra extends Model
{
    use HasFactory;

    protected $table = 'obras';

    protected $fillable = [
        'nombre',
        'descripcion',
        'fecha_inicio',
        'fecha_fin',
        'presupuesto',
        'usuario_id',
        'estado',
    ];
public function asignaciones() {
    return $this->hasMany(\App\Models\Asignacion::class, 'obra_id');
}
public function usuario()
{
    return $this->belongsTo(\App\Models\User::class, 'usuario_id');
}

}
