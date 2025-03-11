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

    public function __construct($principalName,$subject,$data)
    {
        $this->principalName = $principalName;
        // $this->templateName  = $templateName;
        $this->subject       = $subject;
        $this->data          = $data;
    }

   /* public function build()
    {
      return $this->subject($this->subject)
                    // ->view('email.'. $this->templateName)
                    ->html(view('email.email_sample')
                    ->with([
                        'principalName' => $this->principalName,
                        'data' => $this->data
                    ]) ->render());
           
    }*/

    public function build()
    {
        $htmlContent = view('email.email_sample', [
            'principalName' => $this->principalName,
            'data' => $this->data
        ])->render();
        return $this->subject($this->subject)
                    ->html($htmlContent);
    }
}
