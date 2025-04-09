<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\Request;
use Session;
use Illuminate\Support\Facades\Auth;
use App\Mail\OldloginalertMail;
use DB;
use App\Models\User;
use App\Models\Log;
use Carbon\Carbon;
class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     *
     * @param  \App\Http\Requests\Auth\LoginRequest  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(LoginRequest $request)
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
			  $email = $request->email;
			 $candidate = User::where('email','=',$email)->where('user_type', 'jobseeker')->first();
			if($candidate){
			$lemail = $request->email;
				$old_js = DB::table('users')
				->select('users.email as email','users.id as user_id','users.name as name','users.country_id','users.user_type')
				->where('users.email','=',$lemail)
				->get();
			$email=$old_js[0]->email;
			$user_id=$old_js[0]->user_id;
			$name=$old_js[0]->name;
			$country=$old_js[0]->country_id;
			$u_type=$old_js[0]->user_type;

			$log = Log::create([
				'user_id' => $user_id,
				'name' => $name,
				'email' => $email,
				'user_type' => $u_type,
				'country_id' => $country,
				'created_at' => Carbon::now('Asia/Kolkata'),
				//'ip_address' => $request->ip(),
				]);
		   $request->authenticate();
			Session::put('login_status',0);
			}else{
				return redirect()->back()->with(['status'=>"Invalid Login Details"]);
			}
		// $lemail = $request->email;
		// $old_js = DB::table('users')
		// ->join('jobseekers','jobseekers.user_id','=','users.id','inner')
		// ->select('users.email as email','users.old_status as old_statuss','users.name as name','jobseekers.slug as slug')
		// ->where('users.email','=',$lemail)
		// ->get();
		// $old_j=$old_js[0]->old_statuss;
		// $old_email=$old_js[0]->email;
		// $old_name=$old_js[0]->name;
		// $old_slug=$old_js[0]->slug;
		// $data=[
		// "email"=>$old_email,
		// "name"=>$old_name,
		// "slug"=>$old_slug
		// ];
		// foreach($old_js as $olddata)
		// {
		// if($old_j == '0'){
			// \Mail::to('amit20may99@gmail.com')->send(new OldloginalertMail($data));
			// \Mail::to('kedar.dash@indevconsultancy.com')->send(new OldloginalertMail($data));
		// }
		// }
		//dd($request);
		$request->session()->regenerate();
		return redirect()->intended(RouteServiceProvider::HOME);
		}
		else{
			 return redirect()->back()->with(['status'=>"Invalid Captcha"]);
		}
    }

    /**
     * Destroy an authenticated session.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
