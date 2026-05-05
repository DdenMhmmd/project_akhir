<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class DashboardReportMail extends Mailable
{
    use Queueable, SerializesModels;

    public $data;
    public $customSubject;

    public function __construct($data, $subject)
    {
        $this->data = $data;
        $this->customSubject = $subject;
    }

    public function build()
    {
        return $this->subject($this->customSubject)
                    ->view('emails.dashboard-report')
                    ->with('data', $this->data);
    }
}
