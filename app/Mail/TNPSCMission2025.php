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

    public function __construct($principalName)
    {
        $this->principalName = $principalName;
    }

    public function build()
    {
        return $this->subject('📢 Request for Appointment – TNPSC Mission 2025 Orientation')
                    ->view('email.tnpsc_mission_2025')
                    ->with([
                        'principalName' => $this->principalName
                    ]);
    }
}
