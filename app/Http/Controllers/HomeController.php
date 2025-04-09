<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Http\Requests\Auth\LoginRequest;
use App\Providers\RouteServiceProvider;
use Auth;
use Session;
use App\Models\Jobpost;
use App\Models\Experiance;
use App\Http\Requests\JobRequest;
use App\Models\Jobposition;
use App\Models\Category;
use App\Models\Country;
use App\Models\State;
use App\Models\Work;
use App\Models\Organization;
use App\Models\CategoryJobpost;
use App\Models\Funding;
use App\Models\Story;
use App\Models\User;
use App\Models\Agency;
use App\Models\Log;
use App\Mail\JobseekerfinalMail;
use Mail;
use Carbon\Carbon;

class HomeController extends Controller
{
    public function after_login()
    {

        $usertype = Auth::user()->user_type;
        if ($usertype == 'admin') {
            return redirect('/admin/jobs');
        } else if ($usertype == 'jobseeker') {
            return redirect('/jobseeker/profile');
        }
        // else if ($usertype=='jobseeker') {

        // return redirect('jobseeker-dashboard');
        // }
        else if ($usertype == 'recruiter') {
            return redirect('/recruiter_jobseeker_list');
            // return redirect()->route('recruiter-dashboard');
        } else if ($usertype == 'member') {

            return view('dashboardfront');
        } else if ($usertype == 'subscriber') {
            return redirect('subscriber-account');
        } else {
            return view('dashboardfront');
        }
        return view('dashboardfront');
    }

    public function home(Request $request)
    {
        $authUser = Auth()->user();
        $experiances = Experiance::where('status', '=', '1')->get();
        $jobpositions = Jobposition::where('status', '=', '1')->get();
        $category = Category::where('status', '=', '1')->orderBy('name', 'asc')->get();
        $country = Country::where('status', '=', '1')->orderBy('name', 'asc')->get();
        $organization = Organization::where('status', '=', '1')->get();
        $jobs = Jobpost::where('status', '=', '1')->whereDate('closing_date', '>', Date("Y-m-d"));
        $state = array();
        if ($request->country > 0) {
            $cid = $request->country;
            $state = State::groupBy('name')->where('status', '=', '1')->where('country_id', $cid)->groupBy('name')->get();
            $jobs = $jobs->where('country_id', $cid);
        }
        if ($request->city > 0) {
            $city = $request->city;
            $jobs = $jobs->where('state_id', $city);
        }
        if ($request->experiance > 0) {
            $experiance = $request->experiance;
            $jobs = $jobs->where('experiance_id', $experiance);
        }
        if ($request->skills > 0) {
            $eid = $request->skills;
            $jobs = $jobs->whereHas('CategoryJobpost', function ($q) use ($eid) {
                $q->where('category_id', '=', $eid);
            });
        }
        $popularpost = Story::with(['Author', 'StoryType'])->where('status', '1')->orderBy('id', 'DESC')->limit(5)->get();
       // dd($popularpost);
        $jobs = $jobs->with('Country', 'State', 'Organization', 'Experiance')->orderBy('id', 'DESC')->paginate(30);
        $pjobs = Jobpost::where('status', '=', '1')->whereDate('closing_date', '>=', Date("Y-m-d"))->where('is_paid', '1')->with('Country', 'State', 'Organization', 'Experiance')->limit(20)->orderBy('id', 'DESC')->get();
        $pjobs_count = Jobpost::where('status', '=', '1')->whereDate('closing_date', '>=', Date("Y-m-d"))->where('is_paid', '1')->with('Country', 'State', 'Organization', 'Experiance')->limit(20)->orderBy('closing_date', 'ASC')->count();
        $agency = Agency::where('status', '=', '1')->get();

        $pfunding_count = Funding::where('status', '=', '1')->whereDate('closing_date', '>=', Date("Y-m-d"))->where('is_paid', '1')->count();
        $pfunding = Funding::where('status', '=', '1')->whereDate('closing_date', '>=', Date("Y-m-d"))->where('is_paid', '1')->get();


        // dd($pjobs_count); 
        return view('dashboardfront', compact('pjobs', 'jobs', 'authUser', 'experiances', 'jobpositions', 'category', 'country', 'organization', 'state', 'popularpost', 'pfunding'))->with(['pjobs_count' => $pjobs_count])->with(['pfunding_count' => $pfunding_count]);
    }

    public function jobdetails($slug)
    {
        $job = Jobpost::where('slug', '=', $slug)->with('Country', 'State', 'Organization', 'Experiance', 'CategoryJobpostCategory')->first();
        if ($job == null) {
            return redirect('/');
        }
        $popularpost = Story::with(['Author', 'StoryType'])->where('status', '1')->orderBy('total_visit', 'DESC')->limit(20)->get();

        // $pjobs = Jobpost::where('status', '=', '1')->whereDate('closing_date', '>=', Date("Y-m-d"))->where('is_paid', '1')->with('Country', 'State', 'Organization', 'Experiance')->OrderBy('id', 'desc')->limit(20)->get();
        // $pjobs = Jobpost::where('status', 1)->where('is_paid', '1')->whereDate('closing_date', '>=', '2025-01-20')->limit(15)->orderBy('closing_date', 'ASC')->get();
        // $pjobs = Jobpost::where('status', 1)->whereDate('closing_date', '>', date("Y-m-d"))->orderBy('is_paid', 'DESC')->orderBy('closing_date', 'ASC')->limit(15)->get();

        $pjobs = Jobpost::where('status', '=', '1')->whereDate('closing_date', '>=', Date("Y-m-d"))->where('is_paid', '1')->with('Country', 'State', 'Organization', 'Experiance')->OrderBy('id', 'desc')->limit(3)->get();
        // dd($jobPosts);
        $pjobs_count = Jobpost::where('status', '=', '1')->whereDate('closing_date', '>=', Date("Y-m-d"))->where('is_paid', '1')->with('Country', 'State', 'Organization', 'Experiance')->limit(20)->orderBy('closing_date', 'ASC')->count();

        return view('front.job.detail', compact('pjobs', 'job', 'popularpost'))->with(['pjobs_count' => $pjobs_count]);
    }




    public function createalert()
    {

        $experiances = Experiance::where('status', '=', '1')->get();
        $work = Work::where('status', '=', '1')->orderBy('name', 'asc')->get();
        $category = Category::where('status', '=', '1')->orderBy('name', 'asc')->get();
        $country = Country::where('status', '=', '1')->get();

        // Random Password
        $alphabet = "abcdefghijklmnopqrstuwxyzABCDEFGHIJKLMNOPQRSTUWXYZ0123456789";
        $pass = array(); //remember to declare $pass as an array
        $alphaLength = strlen($alphabet) - 1; //put the length -1 in cache
        for ($i = 0; $i < 8; $i++) {
            $n = rand(0, $alphaLength);
            $pass[] = $alphabet[$n];
        }

        return view('front.create-alert', compact('experiances', 'work', 'category', 'country', 'pass'));
    }
    public function changePass($id)
    {
        $loginemail = $id;
        $loginid = DB::table('jobseekers')
            ->select('email', 'user_id')
            ->where('id', '=', decrypt($loginemail))
            ->get();
        $iddata = $loginid[0]->user_id;
        return view('front.jobseeker.change-pass', compact('loginid'));
    }
    public function changePassword(Request $request)
    {

        return view('front.jobseeker.change-pass');
    }
    public function update(Request $request)
    {
        $captcha_string = Session::get('captcha_string');
        $validatedData = $request->validate(
            [
                'captcha' => 'required',
            ]
        );
        $captcha = $request->input('captcha');
        $captchaStatus = "failed";
        if ($captcha_string == $captcha) {
            $captchaStatus = "success";
        }
        if ($validatedData && $captchaStatus == "success") {

            $loginid = $request->id;
            $new_password = $request->new_password;
            $confirm_password = $request->confirm_password;
            $this->validate($request, [
                'new_password' => 'required',
                'confirm_password' =>  [
                    'required',
                    'string',
                    'min:8',             // must be at least 8 characters in length
                    'regex:/[a-z]/',      // must contain at least one lowercase letter
                    'regex:/[A-Z]/',      // must contain at least one uppercase letter
                    'regex:/[0-9]/',      // must contain at least one digit
                    'regex:/[@$!%*#?&]/', // must contain a special character
                ],
                'confirm_password' => 'same:new_password',
            ]);
            if ($new_password == $confirm_password) {
                $logindid = DB::table('users')
                    ->select('id', 'email', 'name')
                    ->where('id', '=', $loginid)
                    ->get();
                $data = DB::table('jobseekers')
                    ->select('jobseekers.id', 'jobseekers.name', 'jobseekers.dob', 'qualifications.name as qualification_name')
                    ->join('qualifications', 'qualifications.id', '=', 'jobseekers.qualification_id', 'left')
                    ->where('user_id', '=', $loginid)
                    ->get();
                $date = date('Y', strtotime($data[0]->dob));
                $currentdate = date('Y');
                $age  = $currentdate - $date;
                $data[0]->age = $age;
                $user = User::where('id', $loginid)
                    ->update(['password' =>  Hash::make($request->confirm_password)]);
                if ($user == true) {
                    $message = array(['success' => "<script> alert('Your password has been changed')</script>"]);
                    $indev_email = 'kedar.dash@indevconsultancy.com';
                    //$data=$logindid[0]->name;
                    \Mail::to($indev_email)->send(new JobseekerfinalMail($data));
                    return redirect('/login')->with(['status' => "Password Generated Successfully"]);
                } else {

                    $message = array("success" => "<script> alert('Your password does not changes')</script>");
                    return redirect()->back()->with($message);
                }
                $message = array("success" => "<script> alert('Your password  not match')</script>");
            } else {
                $message = array("success" => "<script> alert('Your new passwords are not matched')</script>");
                return redirect()->back()->with($message);
            }
        } else {
            return redirect()->back()->withInput()->with(['msg' => "Invalid Captcha"]);
        }
    }

    public function privacyPolicy()
    {
        return view('privacy_policy');
    }
    public function Disclaimer()
    {
        return view('disclaimer');
    }
    public function AdminLogin()
    {
        return view('admin.admin-login');
    }
    public function LoginAdmin(LoginRequest $request)
    {
        $captcha_string = Session::get('captcha_string');
        $validatedData = $request->validate(
            [
                'captcha' => 'required',
            ]
        );
        $captcha = $request->input('captcha');
        $captchaStatus = "failed";
        if ($captcha_string == $captcha) {
            $captchaStatus = "success";
        }
        if ($validatedData && $captchaStatus == "success") {
            $email = $request->email;
            $candidate = User::where('email', '=', $email)->where('user_type', 'admin')->first();
            if ($candidate) {
                $lemail = $request->email;
                $old_js = DB::table('users')
                    ->select('users.email as email', 'users.id as user_id', 'users.name as name', 'users.country_id', 'users.user_type')
                    ->where('users.email', '=', $lemail)
                    ->get();
                $email = $old_js[0]->email;
                $user_id = $old_js[0]->user_id;
                $name = $old_js[0]->name;
                $country = $old_js[0]->country_id;
                $u_type = $old_js[0]->user_type;

                $log = Log::create([
                    'user_id' => $user_id,
                    'name' => $name,
                    'email' => $email,
                    'user_type' => $u_type,
                    'country_id' => $country,
                    'created_at' => Carbon::now('Asia/Kolkata'),
                    //	'ip_address' => $request->ip(),
                ]);
                $request->authenticate();
                Session::put('login_status', 1);
                $request->session()->regenerate();
                Session::put('username', $candidate->name);
                Session::put('user_id', $candidate->id);

                return redirect()->intended(RouteServiceProvider::HOME);
            } else {
                return redirect()->back()->with(['status' => "Invalid Login Details"]);
            }
        } else {
            return redirect()->back()->with(['status' => "Invalid Captcha"]);
        }
    }
    public function Subloginpage()
    {
        return view('front.subscriber-login');
    }
    public function LoginSunb(LoginRequest $request)
    {
        $captcha_string = Session::get('captcha_string');
        $validatedData = $request->validate(
            [
                'captcha' => 'required',
            ]
        );
        $captcha = $request->input('captcha');
        $captchaStatus = "failed";
        if ($captcha_string == $captcha) {
            $captchaStatus = "success";
        }
        if ($validatedData && $captchaStatus == "success") {
            $email = $request->email;
            $candidate = User::where('email', '=', $email)->where('user_type', 'subscriber')->first();
            if ($candidate) {
                $request->authenticate();
                Session::put('login_status', 1);
                $request->session()->regenerate();

                return redirect()->intended(RouteServiceProvider::HOME);
            } else {
                return redirect()->back()->with(['status' => "Invalid Login Details"]);
            }
        } else {
            return redirect()->back()->with(['status' => "Invalid Captcha"]);
        }
    }
}
