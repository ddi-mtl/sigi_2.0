<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class GuiaEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $data;
    public $pdfPath;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function build()
    {
        return $this->from('sigi@multitel.co.ao')
            ->subject('SOLICITAÇÃO DE BAIXA MÉDICA')
            ->markdown('emails.medica');
    }
}
