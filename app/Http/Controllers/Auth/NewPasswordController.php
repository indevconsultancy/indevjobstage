<?php

namespace App\Http\Controllers\Auth;
use Session;
use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Mail\ResetThanksMail;
class NewPasswordController extends Controller
{
    /**
     * Display the password reset view.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function create(Request $request)
    {
        return view('auth.reset-password', ['request' => $request]);
    }

    /**
     * Handle an incoming new password request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request){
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
			$email = $request->email; 
			$password = $request->password;
			$password_confirmation = $request->password_confirmation;
		    $this->validate($request, [
          //  'password' => 'required',
			'password' => 'required',
			'password_confirmation' =>  [
            'required',
            'string',
            'min:8',             // must be at least 8 characters in length
            'regex:/[a-z]/',      // must contain at least one lowercase letter
            'regex:/[A-Z]/',      // must contain at least one uppercase letter
            'regex:/[0-9]/',      // must contain at least one digit
            'regex:/[@$!%*#?&]/', // must contain a special character
        ],
            'password_confirmation' => 'same:password',
        ]);
		
			// $hash_login_password = Hash::make($request->new_password);
				// dd($hash_login_password);
		if($password == $password_confirmation)
		{
			$logindid=DB::table('users')
				  ->select('id','email','name')
				  ->where('email','=',$email)
				 ->get();
				//dd($logindid);
					 $user = User::where('id', $logindid[0]->id)
					->update(['password' =>  Hash::make($request->password_confirmation)]);
					
					if ($user==true) {
					$message = array(['success' => "<script> alert('Your password has been changed!')</script>"]);
					$send_email = $logindid[0]->email;
					$send_name = $logindid[0]->name;
				$data=[
        			"email"=>$send_email,
        			"name"=>$send_name
        			];
					\Mail::to($send_email)->send(new ResetThanksMail($data));
					return redirect('/login')->with(['status'=>"Password Reset Successfully"]);
					
					} else {
						
					$message = array("success" => "<script> alert('Your password does not changes')</script>");
					return redirect()->back()->with($message);

				}
				$message = array("success" => "<script> alert('Your password  not match')</script>");
			}else{
				$message = array("success" => "<script> alert('Your new passwords are not matched')</script>");
					return redirect()->back()->with($message);
			}
		}else{
				 return redirect()->back()->with(['status'=>"Invalid Captcha"]);
			}
	}
}
