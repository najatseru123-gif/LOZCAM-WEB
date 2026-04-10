<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'email',
        'password',
        'rol_id'
    ];

    // Relación con roles
    public function rol()
    {
        return $this->belongsTo(Rol::class);
    }
}
