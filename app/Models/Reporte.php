<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Reporte extends Model
{
    use HasFactory;

    protected $table = 'reportes';

    protected $fillable = [
        'nombre_proyecto',
        'tipo_proyecto',
        'nombre_completo',
        'dni_ruc',
        'direccion',
        'telefono',
        'tiene_medidas',
        'archivo_topografico',
        'fecha_cita',
        'hora_cita',
        'user_id',
        'estado',
        'comprobante_pago'
    ];

    // Relación: un reporte pertenece a un usuario
    public function usuario()
    {
         return $this->belongsTo(\App\Models\User::class, 'user_id');
    }

    // Relación: un reporte puede tener un pago
    public function pago()
    {
        return $this->hasOne(\App\Models\Pago::class, 'reporte_id');
    }

    /**
     * Scope para filtrar reportes por usuario (seguridad)
     * Si el usuario es cliente, solo ve sus propios reportes
     */
    public function scopeForUser($query, $user = null)
    {
        $user = $user ?? Auth::user();
        
        // Si es admin (rol_id = 1), puede ver todos
        if ($user->rol_id == 1) {
            return $query;
        }
        
        // Si es cliente, solo ve los propios
        return $query->where('user_id', $user->id);
    }
}

