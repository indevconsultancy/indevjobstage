<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class JobseekerResetMail extends Mailable
{
    use Queueable, SerializesModels;

  protected $id;
  protected $name;
  // protected $url;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($id,$name,$url)
    {
        $this->id = $id;
        $this->name = $name;
         $this->url = $url;
    }


    /**
     * Build the message.
     *
     * @return $this
     */
    public function build(){
        $id = $this->id;
        $name = $this->name;
         $url = $this->url;
        $sub = "Reset Password Notification";
        return $this->subject($sub)->view('mail.reset-password-link-jobseeker',compact('id','name','url'));
       
    }
}
