<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SendEmail extends Mailable
{
    use Queueable, SerializesModels;
    public $EmailData;

    public function __construct($EmailData)
    {
        $this->EmailData = $EmailData;
    }

    public function build()
    {
        // dd($this->EmailData);
        return $this->view('emails.sendemail')
            ->with([
                'Email' => $this->EmailData,
            ]);
    }
}
