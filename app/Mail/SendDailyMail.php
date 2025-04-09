<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SendDailyMail extends Mailable
{
    use Queueable, SerializesModels;

  protected $jobs;
  protected $user;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($jobs,$user)
    {
        $this->jobs = $jobs;
        $this->user = $user;
    }


    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $jobs = $this->jobs;
        $user = $this->user;
        $sub = "New matching jobs opportunities as on ".date('d-M-Y') ;
        return $this->subject($sub)->view('mail.senddailymail',compact('jobs','user'));
       
    }
}
