<?php

namespace App\Http\Controllers;

use App\Models\State;
use App\Models\Jobseeker;
use App\Models\profile_view;
use Illuminate\Http\Request;
use App\Models\Country;
use App\Models\User;
use App\Models\statemodel;
use App\Models\Funding;
use App\Models\Jobpost;
use App\Models\scribe_state;
use App\Models\scripe_area_of_work;
use App\Models\Work;
use App\Models\sendmail;
use Illuminate\Support\Facades\Hash;
use Mail;
use App\Mail\JobbseekerMail;
use App\Mail\JobseekerReg;
use App\Mail\MailServiceMail;
use App\Mail\JobseekerResetMail;
use DB;
use Session;
use Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\URL;
use Carbon\Carbon;
use CodeIgniter\Session\Session as SessionSession;

class JobseekerController extends Controller
{
  public function reloadCaptcha()
  {
    return response()->json(['captcha' => captcha_img()]);
  }


  public function captchaImage()
  {
    header("Content-Type: image/png");
    $image = imagecreatetruecolor(100, 40);
    $background_color = imagecolorallocate($image,   255, 0, 0);
    imagefilledrectangle($image, 0, 0, 200, 200, $background_color);
    $line_color = imagecolorallocate($image, 64, 64, 64);
    $number_of_lines = rand(3, 7);


    $allowed_letters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
    $length = strlen($allowed_letters);
    $letter = $allowed_letters[rand(0, $length - 1)];
    $word = '';
    $text_color = imagecolorallocate($image, 255, 255, 255);
    $cap_length = 4; // No. of character in image
    for ($i = 0; $i < $cap_length; $i++) {
      $letter = $allowed_letters[rand(0, $length - 1)];
      imagestring($image, 20,  20 + ($i * 15), 10, $letter, $text_color);
      $word .= $letter;
    }

    //$_SESSION['captcha_string'] = $word;
    Session::put('captcha_string', $word);
    imagepng($image);
    $imgData = ob_get_clean();
    //imagedestroy($im);
    //Echo the data inline in an img tag with the common src-attribute
    //$data['image'] ='<img src="data:image/png;base64,'.base64_encode($imgData).'" />';
    $image = '<img src="data:image/png;base64,' . base64_encode($imgData) . '" />';

    return $image;
  }

  public function index(Request $request)
  {
    $alphabet = "abcdefghijklmnopqrstuwxyzABCDEFGHIJKLMNOPQRSTUWXYZ0123456789";
    $pass = array(); //remember to declare $pass as an array
    $alphaLength = strlen($alphabet) - 1; //put the length -1 in cache
    for ($i = 0; $i < 8; $i++) {
      $n = rand(0, $alphaLength);
      $pass[] = $alphabet[$n];
    }


    $country = Country::orderBy('name')->where('status', '=', '1')->get();
    $state = array();
    if ($request->country > 0) {
      $cid = $request->country;
      $state = State::where('country_id', $cid)->get();
      // $jobs = $jobs->where('country_id',$cid);
    }
    if ($request->city > 0) {
      $city = $request->city;
      $jobs = $jobs->where('state_id', $city);
    }
    return view('front.jobseeker.register', compact('country', 'pass', 'state'));
  }

  /**
   * Show the form for creating a new resource.
   *
   * @return \Illuminate\Http\Response
   */
  public function create()
  {
    //
  }

  /**
   * Store a newly created resource in storage.
   *
   * @param  \Illuminate\Http\Request  $request
   * @return \Illuminate\Http\Response
   */


  public function store(Request $request)
  {
    $jobseeker = new Jobseeker;
    $captcha_string = Session::get('captcha_string');

    $validatedData = $request->validate(
      [
        'captcha' => 'required',
        'full_name' => 'required',
        //'mobile_number' => 'required|min:10',
        'country_id' => 'required',
        'email' => 'required|email',
        'state_id' => 'required',
      ]
      //['captcha.captcha' => 'Please enter a valid captcha']
    );
    $captcha = $request->input('captcha');

    $captchaStatus = "failed";
    if ($captcha_string == $captcha) {
      $captchaStatus = "success";
    }

    // if ($validatedData && $captchaStatus == "success") {
    if ($validatedData) {
      $exist_users = DB::table('users')->select('email')->get();
      foreach ($exist_users as $email) {
        if ($email->email == $request->email) {
          $email = $request->input('email');
          $name = $request->input('full_name');
          $phone = $request->input('mobile_number');
          $country_id = $request->input('country_id');
          $state_id = $request->input('state_id');
          $state = State::orderBy('name')->where('status', '=', '1')->where(['country_id' => $country_id])->get();
          return redirect()->back()->withInput()->with(['status' => "User with this email id is already exist"])->with(['email' => $email, 'name' => $name, 'phone' => $phone, 'country_id' => $country_id, 'state_id' => $state_id, 'state' => $state]);
        }
      }

      // dd($mdata);
      $user = User::create([
        'name' => $request->full_name,
        'email' => $request->email,
        'phone' => $request->mobile_number,
        'user_type' => $request->user_type,
        'country_id' => $request->country_id,
        'password' => Hash::make($request->password),
      ]);
      $jobseeker->user_id = $user->id;
      $jobseeker->name = $request->input('full_name');
      // $str = $request->input('full_name');
      // $stats = str_replace(' ', '-', $str);
      //$jobseeker->slug = $mdata;
      //dd($jobseeker->slug);
      $jobseeker->phone = $request->input('mobile_number');
      $jobseeker->country_id = $request->input('country_id');
      $jobseeker->state_id =  $request->input('state_id');
      $jobseeker->email = $request->input('email');
      //dd($jobseeker->slug);
      $state = "";
      // $get_state = $request->input('state_id');
      // if($get_state!="")
      // {
      // $state = implode(',',$get_state);
      // }
      // $jobseeker->state_id = $state;
      $sendresdata = $jobseeker;
      $save = $jobseeker->save();
      if ($save) {
      }
      Session::put('ndh3gda0af579adh7', $request->password);
      Session::put('job_user_id', $user->id);
      $data = array(
        'name' => $jobseeker->name,
        'id' => $jobseeker->id
      );
      //dd($data);
      \Mail::to($jobseeker->email)->send(new JobseekerReg($data));
      return view('front.jobseeker.thank-you')->with(["status" => "Thanks for registering with us.An email has been sent to your email id. Please confirm your email and complete the registration."]);
    } else {
      $email = $request->input('email');
      $name = $request->input('full_name');
      $phone = $request->input('mobile_number');
      $country_id = $request->input('country_id');
      $state_id = $request->input('state_id');
      $state = State::orderBy('name')->where('status', '=', '1')->where(['country_id' => $country_id])->get();
      // dd($state);
      return redirect()->back()->withInput()->with(['status' => "Please enter a valid captcha"])->with(['email' => $email, 'name' => $name, 'phone' => $phone, 'country_id' => $country_id, 'state_id' => $state_id, 'state' => $state]);
    }
  }

  /**
   * Display the specified resource.
   *
   * @param  \App\Models\Jobseeker  $jobseeker
   * @return \Illuminate\Http\Response
   */
  public function show(Jobseeker $jobseeker)
  {
    if (Auth::user() == '') {
      return redirect('/');
    }
    $user_id = Auth::user()->id;
    $users = DB::table('jobseekers')
      ->join('countries', 'jobseekers.country_id', '=', 'countries.id', 'left')
      ->join('states', 'jobseekers.state_id', '=', 'states.id', 'left')
      ->join('experiances', 'experiances.id', '=', 'jobseekers.experance_id', 'left')
      ->join('qualifications', 'qualifications.id', '=', 'jobseekers.qualification_id', 'left')
      ->select('jobseekers.id', 'jobseekers.slug', 'jobseekers.name', 'jobseekers.country_id as coun_id', 'jobseekers.email', 'jobseekers.pic', 'jobseekers.cv', 'jobseekers.gender', 'jobseekers.dob', 'jobseekers.phone', 'experiances.name as exp_name', 'jobseekers.sector_id', 'jobseekers.state_id', 'jobseekers.old_status', 'countries.name as country_name', 'states.id as state_name', 'qualifications.name as ex_name', 'user_id')
      ->where('jobseekers.user_id', '=', $user_id)
      ->get();
    $countrys = $users[0]->coun_id;

    $arrdata = json_decode(json_encode($users), true);
    foreach ($arrdata as $arrdatak) {
      $jobseeker_id = $arrdatak['id'];
    }
    $stateSet = array();
    $sect = $users[0]->state_id;
    $sta_arr = explode(',', $sect);
    if ($sta_arr != '' && count($sta_arr) > 0) {
      $stateSet = DB::table('states')
        ->select('id', 'name')
        ->whereIn('id', $sta_arr)
        ->get();
    }
    $stat = array();
    foreach ($stateSet as $st) {
      $stat[] = $st->name;
    }
    $stdata = implode(', ', $stat);

    /*previous company   */
    $company = DB::table('companies_jobseekers')
      ->select('company_name', 'start_date', 'end_date')
      ->where('jobseeker_id', '=', $jobseeker_id)
      ->orderBy('end_date', 'desc')
      ->get();
    $compCount = count($company);
    /* End previous company   */
    /* skill sets   */
    $course = DB::table('category_jobseekers')
      ->select('category_jobseekers.category_id')
      ->where('jobseeker_id', '=', $jobseeker_id)
      ->get();
    $skillset = array();
    foreach ($course as $c) {
      $skillname = DB::table('categories')
        ->select('name')
        ->where('id', '=', $c->category_id)
        ->get();
      $skillset[] = $skillname[0]->name;
    }
    $ardata = json_decode(json_encode($course), true);
    foreach ($ardata as $arrdatak) {
      $cat_id[] = $arrdatak['category_id'];
    }
    $jobs = DB::table('category_jobposts')
      ->select('category_jobposts.job_id')
      ->where('category_id', '=', $cat_id)
      ->get();
    $aradata = json_decode(json_encode($jobs), true);
    foreach ($aradata as $arrdatak) {
      $job_id[] = $arrdatak['job_id'];

      //dd($job_id);
    }
    $previous = date('Y-m-d');
    $date = "'$previous'";
    $total_jobbs = array();
    foreach ($job_id as $jobid) {
      $jobpost = DB::table('jobposts')
        ->join('countries', 'jobposts.country_id', '=', 'countries.id', 'left')
        ->join('states', 'jobposts.state_id', '=', 'states.id', 'left')
        ->join('organizations', 'jobposts.organisation_id', '=', 'organizations.id', 'left')
        ->join('experiances', 'jobposts.experiance_id', '=', 'experiances.id', 'left')
        ->select('jobposts.id', 'jobposts.slug', 'jobposts.title', 'jobposts.organisation_id', 'jobposts.job_type', 'jobposts.description', 'jobposts.closing_date', 'countries.name as country_name', 'states.name as state_name', 'organizations.name as org_name', 'organizations.logo as logo', 'experiances.name as exp')
        ->where('jobposts.id', '=', $jobid)
        ->where('jobposts.country_id', '=', $countrys)
        ->whereDate('closing_date', '>', Date("Y-m-d"))
        ->get();
      $total_view = DB::table('profile_views')
        ->select('jobseeker_id')
        ->where('profile_views.jobseeker_id', '=', $jobseeker_id)
        ->get();
      $view = count($total_view);
      $total_jobbs = $jobpost;
      $wordCount = count($total_jobbs);
    }
    return view('front.jobseeker.profile', compact('users', 'stateSet', 'jobpost', 'total_jobbs', 'skillset', 'company', 'wordCount', 'compCount', 'view'))->with('stdata', $stdata);
  }

  /**
   * Show the form for editing the specified resource.
   *
   * @param  \App\Models\Jobseeker  $jobseeker
   * @return \Illuminate\Http\Response
   */
  // public function edit(Jobseeker $jobseeker)
  public function edit(Request $request)
  {
    //

  }
  public function jobdetails($slug)
  {
    $job = Jobpost::where('slug', '=', $slug)->with('Country', 'State', 'Organization', 'Experiance', 'CategoryJobpostCategory')->first();
    $popularpost = Story::with(['Author', 'StoryType'])->where('status', '1')->orderBy('total_visit', 'DESC')->limit(5)->get();
    $pjobs = Jobpost::where('status', '=', '1')->whereDate('closing_date', '>', Date("Y-m-d"))->where('is_paid', '1')->with('Country', 'State', 'Organization', 'Experiance')->limit(5)->get();
    return view('front.jobseeker.job-details', compact('pjobs', 'job', 'popularpost'));
  }
  /**
   * Update the specified resource in storage.
   *
   * @param  \Illuminate\Http\Request  $request
   * @param  \App\Models\Jobseeker  $jobseekerview-rec
   * @return \Illuminate\Http\Response
   */
  public function update(Request $request, Jobseeker $jobseeker)
  {
    //
  }

  /**
   * Remove the specified resource from storage.
   *
   * @param  \App\Models\Jobseeker  $jobseeker
   * @return \Illuminate\Http\Response
   */
  public function destroy(Jobseeker $jobseeker)
  {
    //
  }

  public function forget_thankyou()
  {

    return view('front.jobseeker.forget_thankyou');
  }

  public function resetPassword(Request $request)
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
      $request->validate([
        'email' => ['required', 'email'],
      ]);
      // $token = Str::random(64);
      // dd($token);
      // DB::table('password_resets')->update([
      // 'email' => $request->email,
      // 'token' => $token,
      // ]);
      $email = $request->email;
      $user = User::where('email', '=', $email)->first();
      if ($user != '') {
        $id = encrypt($user->id);
        $url = URL::temporarySignedRoute(
          'password.reset',
          now()->addMinutes(60),
          ['id' => $id]
        );
        //$expiry  = Carbon::now()->subMinutes(5);

        $name = $user->name;
        \Mail::to($email)->send(new JobseekerResetMail($id, $name, $url));
        return view('front.jobseeker.forget_thankyou');
      } else {
        return redirect()->back()->withInput()->with(['msg' => "Invalid Email Id"]);
      }
    } else {
      return redirect()->back()->withInput()->with(['msg' => "Invalid Captcha"]);
    }
  }

  public function ImageSave(Request $request, $id)
  {
    $jobseeker = Jobseeker::find($id);
    // dd($jobseeker);
    // $login_id = Auth::user()->id;
    // $jobseeker = Jobseeker::find($login_id);
    // dd($jobseeker);
    // dd($request->all());
    // dd($login_id);
    $request->validate(
      [
        'pic' => 'required|max:100',
      ],
      [
        'pic.required' => 'The image is required.',
      ]
    );
    if ($request->hasfile('pic')) {
      $destination = 'public/assets/images/jobseekers/' . $jobseeker->pic;

      if (File::exists($destination)) {
        File::delete($destination);
      }
      $file = $request->file('pic');
      $extention = $file->getClientOriginalExtension();
      $filename = $jobseeker->name . '.' . $extention;
      $file->move('public/assets/images/jobseekers/', $filename);
      $data['pic'] = $filename;
      // $jobseeker->pic = $filename;
    }
    // dd($data);
    $imageUpdate = Jobseeker::where('id', $id)->update($data);
    if ($imageUpdate) {
      return redirect()->back()->with(['status' => "Data updated Successfully"]);
    }
  }




  public function registrationMail(Requests $requests)
  {
    // <a href="{{ url('/jobseeker-details/')."/".$res->slug}}">
  }
  public function viewcount(Request $request)
  {
    $view = $request->id;
    $profile = new profile_view;
    $profile->jobseeker_id = $view;
    $profile->save();
    $users = DB::table('jobseekers')
      ->select('jobseekers.slug')
      ->where('jobseekers.id', '=', $view)
      ->get();
    $slug = $users[0]->slug;
    return redirect()->to('jobseeker-details/' . $slug);
  }

  public function get_state($state_id)
  {

    $state_name = State::where('id', $state_id)->first();

    return view('front.jobseeker.job-details', compact('state_name'));
  }
  public function Newjobseekeer()
  {

    return view('front.jobseeker.jobseeker_login');
  }
  public function Newjobseekeering()
  {
    return view('front.jobseeker.jobseeker_login1');
  }

  public function success()
  {
    return view('success');
  }
  public function send_alert()
  {
    $currentDate = now()->toDateString();
    $fundingCounttotal = Funding::whereDate('created_at', $currentDate)->count();
    // print_r($fundingCounttotal); 
    $jobsCounttotal = Jobpost::whereDate('created_at', $currentDate)->count();
    //  print_r($jobsCounttotal); die;
    $fundingCounts = Funding::selectRaw('added_by, COUNT(*) as count')
      ->whereDate('created_at', $currentDate)
      ->groupBy('added_by')
      ->get();

    $jobCounts = Jobpost::selectRaw('added_by, COUNT(*) as count')
      ->whereDate('created_at', $currentDate)
      ->groupBy('added_by')
      ->get();

    $formattedFundingCounts = [];
    $formattedJobCounts = [];

    foreach ($fundingCounts as $fundingCount) {
      $user = User::find($fundingCount->added_by);
      $userName = $user ? $user->name : 'Unknown User';
      $formattedFundingCounts[] = "$userName : $fundingCount->count";
    }

    foreach ($jobCounts as $jobCount) {
      $user = User::find($jobCount->added_by);
      $userName = $user ? $user->name : 'Unknown User';
      $formattedJobCounts[] = "$userName : $jobCount->count";
    }

    $fundingDataString = implode("  ", $formattedFundingCounts);
    $jobDataString = implode("  ", $formattedJobCounts);
    // Check if data is empty and assign default value 0
    $fundingDataJson = empty($fundingDataString) ? 0 : json_encode($fundingDataString);
    $jobDataJson = empty($jobDataString) ? 0 : json_encode($jobDataString);
    $url = "https://indevjobs.org/public/mail/alert-mail.php?email_id=&funding=" . urlencode($fundingDataJson) . "&jobs=" . urlencode($jobDataJson)  . "&fundingtotal=" . $fundingCounttotal . "&jobstotal=" . $jobsCounttotal;

    file_get_contents($url);

    return [
      'fundingCounts' => $formattedFundingCounts,
      'jobCounts' => $formattedJobCounts
    ];
  }


  public function edit_subscribe_funding($email_id)
  {

    // $useredit = $request->query('useredit');
    // die;
    // Session::forget('otpv');
    $sendMail = sendmail::where('email_id', $email_id)->firstOrFail();

    $sessionotp = Session::get('otp_send_for_edit');
    //  echo $sendMail->otp; 
    //  echo $sessionotp; die;
    // if ($sendMail->otp && $sessionotp == '') {
    // echo $sendMail->otp; die;
    // OTP has not been sent yet
    $digit = str_pad(rand(0, 9999), 4, '0', STR_PAD_LEFT); // Generate a 4-digit OTP
    date_default_timezone_set('Asia/Kolkata');
    $timestamp = date("Y-m-d H:i:s");
    $url = "https://indevjobs.org/public/mail/send-mail.php?email_id=" . $email_id . "&message=" . $digit;
    file_get_contents($url);
    $data = [
      'otp' => $digit,
      'created_at' => $timestamp,
      'email_id' => $email_id
    ];
    Session::put('email_for_edit', $email_id);
    $sendMail->fill($data);
    $sendMail->save();
    // }

    $countryName = Country::where('id', $sendMail->country_id)->value('name');
    $arIds = scripe_area_of_work::where('id', $sendMail->id)->pluck('ar_id')->toArray();
    $names = Work::whereIn('id', $arIds)->pluck('name')->toArray();
    $sendMail->save();

    // Get the last inserted ID


    $lastInsertedId = $sendMail->id;
    // echo $lastInsertedId; die;
    $scribe_state = scribe_state::where('id', $sendMail->id)->pluck('state_id')->toArray();
    $State = State::whereIn('id', $scribe_state)->where('country_id', $sendMail->country_id)->pluck('id')->toArray();
    // print_r($State); die;
    // echo $names; die;
    $statemodel = new State;
    // $statemodel = State::where('country_id', $sendMail->country_id);
    $statemodel = DB::table('states')->where('country_id', $sendMail->country_id)->where('status', 1)->orderBy('name', 'asc')->get();
    return view('edit_subscribe_funding')->with('sendMail', $sendMail)->with('state', $statemodel)->with('names', $names)->with('State', $State)->with('countryName', $countryName)->with('success', 'OTP has been sent to your Email ID');
  }

  public function subscribe_fundingg($email_id)
  {
    // print_r($email_id/); die;
    date_default_timezone_set('Asia/Kolkata');
    $timestamp = date("Y-m-d H:i:s");
    // print_r($timestamp); die;
    $sendMail = sendmail::where('email_id', $email_id)->firstOrFail();
    $digit = str_pad(rand(0, 9999), 4, '0', STR_PAD_LEFT); // Generate a 4-digit OTP
    $url = "https://indevjobs.org/public/mail/send-mail.php?email_id=" . $email_id . "&message=" . $digit;
    file_get_contents($url);
    $data = [
      'otp' => $digit,
      'created_at' => $timestamp,
      'email_id' => $email_id
    ];
    // print_r($data); die;
    // Session::put('email_for_edit', $email_id);
    $sendMail->fill($data);
    $sendMail->save();
    $countryName = Country::where('id', $sendMail->country_id)->value('name');
    $arIds = scripe_area_of_work::where('id', $sendMail->id)->pluck('ar_id')->toArray();
    $names = Work::whereIn('id', $arIds)->pluck('name')->toArray();
    $sendMail->save();

    // Get the last inserted ID
    $lastInsertedId = $sendMail->id;
    // echo $lastInsertedId; die;
    $scribe_state = scribe_state::where('id', $sendMail->id)->pluck('state_id')->toArray();
    $State = State::whereIn('id', $scribe_state)->where('country_id', $sendMail->country_id)->pluck('id')->toArray();
    // print_r($State); die;
    // echo $names; die;
    $statemodel = new State;
    // $statemodel = State::where('country_id', $sendMail->country_id);
    $statemodel = DB::table('states')->where('country_id', $sendMail->country_id)->get();
    return redirect()->back()
      ->with('sendMail', $sendMail)
      ->with('state', $statemodel)
      ->with('names', $names)
      ->with('State', $State)
      ->with('countryName', $countryName);
  }

  public function editForm(Request $request)
  {
    $save = $request->input('save');
    Session::put('otp_send_for_edit', $request->input('otp'));

    if ($save == 2) {
      $otp = $request->input('otp');
      $ses_email = $request->input('ses_email');

      // Retrieving sendMail record
      date_default_timezone_set('Asia/Kolkata');
      $currentTime = date("H:i:s");
      // Fetch the OTP and its creation time from the database
      $sendMail = sendmail::select('otp', 'updated_at')
        ->where('email_id', $ses_email)
        ->orderBy('email_id', 'DESC')
        ->first();

      // Checking if sendMail record exists
      if (!$sendMail) {
        return back()->withErrors(['error' => 'No record found for the given email']);
      }

      // Validating OTP
      // print_r( $sendMail->updated_at); die;
      if ($otp == $sendMail->otp && $sendMail->updated_at->addMinutes(10)->gt($currentTime)) {
        Session::put('otpv', 'successv');
        Session::forget('otp_send_for_edit');
        return redirect()->back()->with('success', 'Your Email ID has been verified successfully');
      } else {
        // Session::forget('otpv');
        return back()->withErrors(['error' => 'Invalid OTP']);
      }
      //-----------------------------------------
      // date_default_timezone_set('Asia/Kolkata');
      // $currentTime = date("H:i:s");
      // // Fetch the OTP and its creation time from the database
      //   $sendMail = sendmail::select('otp', 'updated_at')
      //   ->where('email_id', $ses_email)
      //   ->orderBy('email_id', 'DESC')
      //   ->first();
      // // die;
      // // Check if the OTP exists and is valid (within 10 minutes)
      // if ($sendMail && $otp == $sendMail->otp && $sendMail->updated_at->addMinutes(10)->gt($currentTime)) {
      //   Session::put('otp', 'success');
      //   return redirect()->back()->with('success', 'Your Email ID has been verified successfully');
      // } else {
      //   Session::put('email_for_edit', $request->input('email_id'));
      //   return back()->withErrors(['error' => 'Invalid OTP']);
      // }
    } elseif ($save == 3) {
      $ses_email = session()->get('email_for_edit');
      //  print_r($sendMail->)
      // Retrieving sendMail record
      $sendMail = sendmail::where('email_id', $ses_email)->latest()->first();
      // print_r($sendMail); die;
      // Checking if sendMail record exists
      if (!$sendMail) {
        return back()->withErrors(['error' => 'No record found for the given email']);
      }

      // Update sendMail record
      $state = $request->input('state_id');
      $area_name = $request->input('area_name');
      $sendMail->your_name = $request->input('your_name');
      $sendMail->organization_name = $request->input('organization_name');
      $sendMail->country_id = $request->input('country_id');
      $sendMail->alert_type = implode(',', $request->input('alert_type'));
      $sendMail->save();
      // Delete records from scribe_state table
      // print_r($$sendMail->id); die;
      scribe_state::where('id', $sendMail->id)->delete();

      // Delete records from scripe_area_of_work table
      scripe_area_of_work::where('id', $sendMail->id)->delete();

      // Delete existing related records
      // $sendMail->scribe_states()->delete();
      // $sendMail->scripe_area_of_works()->delete();

      // Insert new related records in scribe_state table
      foreach ($state as $ss) {
        $scribe_stateModel = new scribe_state;
        $scribe_stateModel->id = $sendMail->id;
        $scribe_stateModel->state_id = $ss;
        $scribe_stateModel->save();
      }

      // Insert new related records in scripe_area_of_work table
      foreach ($area_name as $area) {
        $scripe_area_of_work = new scripe_area_of_work;
        $scripe_area_of_work->id = $sendMail->id;
        $scripe_area_of_work->ar_id = $area;
        $scripe_area_of_work->save();
      }

      Session::put('name', $request->input('your_name'));
      Session::forget('email');
      Session::forget('otp');
      Session::forget('otpv');
      Session::put('successmsg', 'Your profile has been updated successfully');
      return redirect()->to('https://indevjobs.org/success');
    }
  }

  public function sandmails()
  {
    // Session::flush();

    // Session::forget('email');
    Session::forget('otpv');
    $statemodel = new statemodel;
    $statemodel = statemodel::all();
    return view('sandmail')->with('state', $statemodel);
  }

  public function processForm(Request $request)
  {
    // Session::flush();

    $sendMail = new sendmail;
    $email_id = $request->input('email_id');
    $save = $request->input('save');

    if ($save == 1) {
      $emailExists = sendmail::where('email_id', $request->input('email_id'))->exists();
      if ($emailExists) {
        Session::put('email_for_edit', $request->input('email_id'));
        return redirect()->back()->withErrors(['error' => 'You are already a subscribed member. Would you like to update your preference?']);
      }
      // Carbon::setTimezone('Asia/Kolkata');
      date_default_timezone_set('Asia/Kolkata');
      $timestamp = date("Y-m-d H:i:s");
      // echo $timestamp;
      // die;
      $digit = str_pad(rand(0, 9999), 4, '0', STR_PAD_LEFT); // Generate a 4-digit OTP
      $url = "https://indevjobs.org/public/mail/send-mail.php?email_id=" . $email_id . "&message=" . $digit;
      file_get_contents($url);
      $data = [
        'otp' => $digit,
        'created_at' => $timestamp,
        'email_id' => $email_id
      ];

      $sendMail->fill($data);
      $sendMail->save();
      // print_r($email_id); die;
      // Mail::to($email_id)->send(new MailServiceMail($data));
      Session::put('email', $email_id);
      return redirect()->back()->with('success', 'OTP has been sent to your Email ID');
    } elseif ($save == 2) {

      $otp = $request->input('otp');
      $ses_email = $request->input('email_id');
      // echo $ses_email; die;
      date_default_timezone_set('Asia/Kolkata');
      $currentTime = date("H:i:s");
      // Fetch the OTP and its creation time from the database
      $sendMail = sendmail::select('otp', 'updated_at')
        ->where('email_id', $ses_email)
        ->orderBy('email_id', 'DESC')
        ->first();
      // die;
      // Check if the OTP exists and is valid (within 10 minutes)
      if ($sendMail && $otp == $sendMail->otp && $sendMail->updated_at->addMinutes(10)->gt($currentTime)) {
        Session::put('otp', 'success');
        return redirect()->back()->with('success', 'Your Email ID has been verified successfully');
      } else {
        Session::put('email_for_edit', $request->input('email_id'));
        return back()->withErrors(['error' => 'Invalid OTP']);
      }
    } elseif ($save == 3) {
      $ses_email = $request->input('ses_email');
      $sendMail = sendmail::where('email_id', $ses_email)->latest()->first();
      date_default_timezone_set('Asia/Kolkata');
      $timestamp = date("Y-m-d H:i:s");
      $state = $request->input('state_id');
      $area_name = $request->input('area_name');
      $sendMail->your_name = $request->input('your_name');
      $sendMail->organization_name = $request->input('organization_name');
      $sendMail->country_id = $request->input('country_id');
      $sendMail->created_at = $timestamp;
      $sendMail->updated_at = $timestamp;
      $sendMail->alert_type = implode(',', $request->input('alert_type'));

      $sendMail->save();
      Session::put('name', $request->input('your_name'));
      $lastid = $sendMail->id;
      foreach ($state as $ss) {
        $scribe_stateModel = new scribe_state;
        $scribe_stateModel->id = $lastid;
        $scribe_stateModel->state_id = $ss;
        $scribe_stateModel->save();
      }
      foreach ($area_name as $area) {
        $scripe_area_of_work = new scripe_area_of_work;
        $scripe_area_of_work->id = $lastid;
        $scripe_area_of_work->ar_id = $area;
        $scripe_area_of_work->save();
      }
      Session::forget('email');
      Session::forget('otp');
      Session::put('successmsg', 'Thank you for the subscription');
      // return view('success');
      // return Redirect::to('https://indevjobs.org/success');
      // Session::put('destroy', '0');
      // $request->session()->forget(['name', 'email_id', 'save', 'otp', 'ses_email', 'state_id', 'area_name']);
      return redirect()->to('https://indevjobs.org/success');
      // return back()->withSuccess('Thank You for the subscription!');
      // return back()->withErrors(['error' => 'Hi, we received your message. Thank you!']);
      // return redirect()->back()->with('success', 'Hi, we received your message. Thank you!');

    }
  }


  //================= madhav new design login page jobseekar=========================================//

  public function Newjobseekeerlogin()
  {

    return view('front.jobseeker.jobseeker_loginnew');
  }
}
