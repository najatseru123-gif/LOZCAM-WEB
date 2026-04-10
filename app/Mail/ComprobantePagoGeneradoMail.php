<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Barryvdh\DomPDF\Facade\Pdf;

class ComprobantePagoGeneradoMail extends Mailable
{
    use Queueable, SerializesModels;

    public $pago;
    public $cliente;
    public $reporte;

    public function __construct($pago, $cliente, $reporte)
    {
        $this->pago = $pago;
        $this->cliente = $cliente;
        $this->reporte = $reporte;
    }

    public function build()
    {
        // ✅ Generar PDF temporal desde la vista pdf/comprobante
        $pdf = Pdf::loadView('pdf.comprobante', [
            'pago' => $this->pago,
            'cliente' => $this->cliente,
            'reporte' => $this->reporte,
        ]);

        return $this->subject('📄 Comprobante de pago de tu proyecto Lozcam')
                    ->view('email.comprobante')
                    ->attachData($pdf->output(), 'comprobante_pago.pdf', [
                        'mime' => 'application/pdf',
                    ]);
    }
}
