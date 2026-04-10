<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Pago;
use App\Models\User;
use App\Models\Reporte;

class ComprobantePagoMail extends Mailable
{
    use Queueable, SerializesModels;

    public $pago;
    public $cliente;
    public $reporte;

    public function __construct(Pago $pago, User $cliente, Reporte $reporte)
    {
        $this->pago = $pago;
        $this->cliente = $cliente;
        $this->reporte = $reporte;
    }

    public function build()
    {
        return $this->subject('Comprobante de pago - Grupo Lozcam')
            ->markdown('email.comprobante')
            ->attach(storage_path('app/public/' . $this->pago->boleta_pdf));
    }
}
