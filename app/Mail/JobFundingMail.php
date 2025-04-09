<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class JobFundingMail extends Mailable
{
    use Queueable, SerializesModels;
    public $user;
    public $jobs;
    public $fundings;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($fundings, $user, $jobs)
    {
        //
        $this->user = $user;
        $this->jobs = $jobs;
        $this->fundings = $fundings;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $user = $this->user;
        $jobs = $this->jobs;
        $fundings = $this->fundings;
        $sub = "New matching job/funding opportunities as on ".date('d-M-Y') ;
        return $this->subject($sub)->view('mail.sendjobfundingmail',compact('fundings','user','jobs'));
    }
}
