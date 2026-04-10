<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Reporte;
use App\Models\User;

class ProyectoConfirmadoMail extends Mailable
{
    use Queueable, SerializesModels;

    public $reporte;
    public $cliente;

    public function __construct(Reporte $reporte, User $cliente)
    {
        $this->reporte = $reporte;
        $this->cliente = $cliente;
    }

    public function build()
    {
        return $this->subject('✅ Proyecto confirmado - Grupo Lozcam S.A.C.')
                    ->view('email.proyecto_confirmado');
    }
}
