<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CustomNewsletterMail extends Mailable
{
    use Queueable, SerializesModels;

    /** @var string */
    public $subjectLine;

    /** @var string */
    public $bodyHtml;

    public function __construct(string $subjectLine, string $bodyHtml)
    {
        $this->subjectLine = $subjectLine;
        $this->bodyHtml = $bodyHtml;
    }

    public function build()
    {
        return $this->subject($this->subjectLine)
            ->view('mail.branded', ['bodyHtml' => $this->bodyHtml]);
    }
}
