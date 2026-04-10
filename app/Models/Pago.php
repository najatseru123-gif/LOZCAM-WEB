<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Pago extends Model
{
    use HasFactory;

    protected $table = 'pagos';

    protected $fillable = [
        'reporte_id',
        'cliente_id',
        'nro_operacion',
        'monto',
        'archivo_voucher',
        'estado_sunat',
        'hash_cdr',
        'mensaje_sunat',
        'fecha_envio',
        'user_id',
        'metodo_pago',
        'comprobante',
        'fecha_pago',
        'estado'
    ];

    /**
     * Mutador para nro_operacion -> numero_operacion (compatibilidad con SQLite)
     */
    public function setNroOperacionAttribute($value)
    {
        $this->attributes['numero_operacion'] = $value;
    }

    /**
     * Accesor para nro_operacion -> numero_operacion (compatibilidad con SQLite)
     */
    public function getNroOperacionAttribute()
    {
        return $this->attributes['numero_operacion'] ?? null;
    }

    public function cliente()
    {
        return $this->belongsTo(User::class, 'cliente_id');
    }
    public function proyecto()
    {
        return $this->belongsTo(Reporte::class, 'reporte_id');
    }

    /**
     * Scope para filtrar pagos por usuario (seguridad)
     * Si el usuario es cliente, solo ve sus propios pagos
     */
    public function scopeForUser($query, $user = null)
    {
        $user = $user ?? Auth::user();
        
        // Si es admin (rol_id = 1), puede ver todos
        if ($user->rol_id == 1) {
            return $query;
        }
        
        // Si es cliente, solo ve los propios
        return $query->where('cliente_id', $user->id);
    }
}

