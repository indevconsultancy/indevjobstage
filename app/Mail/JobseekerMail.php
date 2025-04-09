<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class JobseekerMail extends Mailable
{
    use Queueable, SerializesModels;
	public $data;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($data)
    {
         $this->data = $data;
    }

    /**$this->subject($sub)
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {

    // ->subject('Here is my subject')
    // ->view('mail.jobseeker-update');
	//	 ->from($address = 'editor@indevjob.org')
		 $sub = "Update Your Profile";
		return $this->subject($sub)->view('mail.jobseeker-update');
		//return $this->from('editor@indevjob.org')->subject($sub)->view('mail.jobseeker-update');
        //return $this->view('mail.jobseeker-update');
    }
}
