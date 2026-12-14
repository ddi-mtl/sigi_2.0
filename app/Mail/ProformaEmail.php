<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class ProformaEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $dados;
    public $pdfPath;

    public function __construct($dados)
    {
        $this->dados = $dados;
    }

    public function build()
    {
        return $this->from('sigi@multitel.co.ao')
            ->subject('Proforma Multitel')
            ->markdown('emails.proforma');
    }
}
