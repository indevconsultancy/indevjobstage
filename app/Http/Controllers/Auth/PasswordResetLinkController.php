<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Session;
class PasswordResetLinkController extends Controller
{
    /**
     * Display the password reset link request view.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('auth.forgot-password');
    }

    /**
     * Handle an incoming password reset link request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     *
     * @throws \Illuminate\Validation\ValidationException
     */
	 
   public function store(Request $request)
    {
		$captcha_string = Session::get('captcha_string');
			$validatedData = $request->validate([
				'captcha' => 'required',
			]
			);
			$captcha=$request->input('captcha');
			$captchaStatus = "failed";
			if($captcha_string==$captcha){        
					$captchaStatus="success";
			}
			 if($validatedData && $captchaStatus=="success")
			{

        $request->validate([
            'email' => ['required', 'email'],
        ]);
		 // $token = Str::random(64);
		 // dd($token);
        // DB::table('password_resets')->update([
            // 'email' => $request->email,
            // 'token' => $token,
        // ]);
        // We will send the password reset link to this user. Once we have attempted
        // to send the link, we will examine the response then see the message we
        // need to show to the user. Finally, we'll send out a proper response.
        $status = Password::sendResetLink(
            $request->only('email')
        );
        return $status == Password::RESET_LINK_SENT
                    ? redirect('/forget-thank-you')->with('status', 'Reset password link have been send on your mail')
                    : back()->withInput($request->only('email'))
                            ->withErrors(['email' => __($status)]); 
							}
			else{
				 return redirect()->back()->withInput()->with(['msg'=>"Invalid Captcha"]);
			}
	 //return $this->view('mail.recruiter-sendmail');
    }
	 public function build()
    {
		return $this->subject('Reset link have been send on your mail!')
		->view('view.name');
       // return $this->view('mail.reset-link');
    } 
	/*  public function store(Request $request)
    {
		$email =$request->email;
		//dd($email);
		$captcha_string = Session::get('captcha_string');
			$validatedData = $request->validate([
				'captcha' => 'required',
			]
			);
			$captcha=$request->input('captcha');
			$captchaStatus = "failed";
			if($captcha_string==$captcha){
					$captchaStatus="success";
			}
			 if($validatedData && $captchaStatus=="success")
			{
        $request->validate([
            'email' => 'required|email|exists:users',
        ]);
        // $token = Str::random(64);
        // DB::table('password_resets')->update([
            // 'email' => $request->email,
            // 'token' => $token,
        // ]);
        Mail::send('mail.forgot', ['token' => $token], function ($message) use ($request) {
            $message->to($request->email);
            $message->subject('Reset Password');
        });
        $message = array("success" => "We have e-mailed your password reset link!");
        return redirect()->back()->with($message);
			}
	else{
		 return redirect()->back()->with(['msg'=>"Invalid Captcha"]);
	}
    } */
}//->subject('Thank you for choosing IndevJobs')
