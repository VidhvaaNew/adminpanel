<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class TNPSCMission2025 extends Mailable
{
    use Queueable, SerializesModels;

      public $principalName;

    public function __construct($principalName,$templateName,$subject)
    {
        $this->principalName = $principalName;
        $this->templateName = $templateName;
        $this->subject = $subject;
    }

    public function build()
    {
        return $this->subject($this->subject)
                    ->view('email.'. $this->templateName)
                    ->with([
                        'principalName' => $this->principalName
                    ]);
    }
}
