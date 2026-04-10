<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CitaAgendadaMail extends Mailable
{
    use Queueable, SerializesModels;

    public $reporte;
    public $cliente;

    public function __construct($reporte, $cliente)
    {
        $this->reporte = $reporte;
        $this->cliente = $cliente;
    }

    public function build()
    {
        return $this->subject('Cita Agendada - Sistema Lozcam')
                    ->view('email.cita_agendada');
    }
}

