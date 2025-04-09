<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SendFundingMail extends Mailable
{
    use Queueable, SerializesModels;
    
    public $fundings;
    public $user;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($fundings,$user)
    {
        //
        $this->fundings = $fundings;
        $this->user = $user;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $fundings=$this->fundings;
        $user = $this->user;
        $sub = "New matching funding opportunities as on ".date('d-M-Y') ;
        return $this->subject($sub)->view('mail.sendfundingmail',compact('fundings','user'));
    }
}
