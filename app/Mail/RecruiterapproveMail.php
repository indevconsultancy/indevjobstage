<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class RecruiterapproveMail extends Mailable
{
    use Queueable, SerializesModels;
	public $data;
    public $url;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($data,$url)
    {
        //
		 $this->data=$data; 
         $this->url = $url;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $url = $this->url;
        return $this->subject('Welcome to IndevJobs')->view('mail.recuriter-approvel-mail',compact('url'));
    }
}
