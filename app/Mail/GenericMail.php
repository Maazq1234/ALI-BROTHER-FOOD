<?php
namespace App\Mail;

use Illuminate\Mail\Mailable;

class GenericMail extends Mailable
{
    public function __construct(public string $subjectLine, public array $lines) {}
    public function build() { return $this->subject($this->subjectLine)->view('emails.generic'); }
}
