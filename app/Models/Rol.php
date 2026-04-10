<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rol extends Model
{
    use HasFactory; // ✅ esta línea debe estar activa

    // ✅ Define explícitamente la tabla correcta
    protected $table = 'roles';

    // ✅ Define los campos rellenables
    protected $fillable = [
        'nombre',
        'descripcion',
    ];

    // ✅ Relación con usuarios
    public function usuarios()
    {
        return $this->hasMany(Usuario::class, 'rol_id');
    }
}
