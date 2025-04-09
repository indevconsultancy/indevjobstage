<?php

namespace App\Http\Controllers;

use App\Models\State;
use App\Models\Jobseeker;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Jobpost;
use App\Mail\JobseekerfinalMail;
use App\Models\recruiter_registation;
use App\Models\recruiterSeleted;
use App\Mail\SendingCredMail;
use App\Mail\RecruiterCredMail;
use App\Models\Experiance;
use App\Http\Requests\JobRequest;
use App\Models\Jobposition;
use App\Models\Category;
use App\Models\Country;
use App\Models\Organization;
use App\Models\CategoryJobpost;
//use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Hash;
use Mail;
//use Requests;
use App\Models\Log;
use Carbon\Carbon;
use App\Http\Requests\Auth\LoginRequest;
use App\Providers\RouteServiceProvider;
use App\Mail\RecruiterMail;
use App\Mail\JobseekerReg;
use App\Mail\MailService;
use DB;
use Session;
use Auth;
use App\Mail\JobaddedMail;

class RecruiterController extends Controller
{
  /**
   * Display a listing of the resource.
   *
   * @return \Illuminate\Http\Response
   */
  public function reloadCaptcha()
  {
    return response()->json(['captcha' => captcha_img()]);
  }


  public function captchaImage()
  {
    header("Content-Type: image/png");
    $image = imagecreatetruecolor(100, 40);
    $background_color = imagecolorallocate($image,     255, 0, 0);
    imagefilledrectangle($image, 0, 0, 200, 200, $background_color);
    $line_color = imagecolorallocate($image, 64, 64, 64);
    $number_of_lines = rand(3, 7);


    $allowed_letters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
    $length = strlen($allowed_letters);
    $letter = $allowed_letters[rand(0, $length - 1)];
    $word = '';
    $text_color = imagecolorallocate($image, 255, 255, 255);
    $cap_length = 6; // No. of character in image
    for ($i = 0; $i < $cap_length; $i++) {
      $letter = $allowed_letters[rand(0, $length - 1)];
      imagestring($image, 5,  5 + ($i * 15), 10, $letter, $text_color);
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
    $skills_set = $request->skills;
    $selected_emails = $request->jobseeker_candidate;
    $skillid = array();
    if ($skills_set != "") {
      $skillsid = DB::select(DB::raw(" SELECT GROUP_CONCAT(DISTINCT(jobseeker_id)) as skillid FROM `category_jobseekers` WHERE  category_id='" . $skills_set . "' "));
      $skillid = $skillsid[0]->skillid;
      $skillidArr = explode(",", $skillid);
    }
    //Paginator::useBootstrap();
    //$experience = Experiance::where('status','=','1')->where('sequence','!=','0')->orderBy('sequence','asc')->get();
    $experience = Experiance::where('status', '=', '1')->get();
    $category = Category::where('status', '=', '1')->get();
    $country = Country::where('status', '=', '1')->get();
    $state = State::where('status', '=', '1')->get();
    $usersSql = DB::table('jobseekers')
      ->join('countries', 'jobseekers.country_id', '=', 'countries.id', 'left')
      ->join('states', 'jobseekers.state_id', '=', 'states.id', 'left')
      ->join('experiances', 'experiances.id', '=', 'jobseekers.experance_id', 'left')
      ->select('jobseekers.slug', 'jobseekers.id', 'jobseekers.name', 'jobseekers.email', 'jobseekers.pic', 'jobseekers.cv', 'jobseekers.state_id', 'jobseekers.dob', 'jobseekers.phone', 'experiances.name as exp_name', 'jobseekers.sector_id', 'countries.name as country_name', 'states.name as state_name', 'user_id')
      ->where('jobseekers.status', '=', '1')->orderBy('jobseekers.id', 'DESC');
    $count = Jobseeker::count();
    $sta_arr = array();
    if ($sta_arr != '') {
      $stateSet = DB::table('states')
        ->select('name')
        ->where('id', '=', $sta_arr)
        ->get();
    }
    $stat = array();
    foreach ($stateSet as $st) {
      $stat[] = $st->name;
    }
    $stdata = implode(',', $stat);
    if ($request->country > 0) {
      $cid = $request->country;
      $state = State::where('states.country_id', $cid)->get();
      $usersSql = $usersSql->where('countries.id', $cid);
    }
    if ($request->city > 0) {
      $city = $request->city;
      $usersSql = $usersSql->where('jobseekers.state_id', $city);
    }
    if ($request->experiance > 0) {
      $experiance = $request->experiance;
      $usersSql = $usersSql->where('experance_id', $experiance);
    }
    if ($skills_set != "") {
      $usersSql->whereIn('jobseekers.id', $skillidArr);
    }
    //$users = $count->get();
    $users = $usersSql->paginate(10);

    if (isset($request->jobseeker_candidate)) {
      if (count($request->jobseeker_candidate) > 0) {
        foreach ($request->jobseeker_candidate as $selected_email) {
          $datas = DB::table('jobseekers')
            ->select('name')
            ->where('email', '=', $selected_email)
            ->get();
          $data = array(
            "name" => $datas[0]->name
          );
          \Mail::to($selected_email)->send(new RecruiterMail($data));
        }
      }
    }
    return view('front.recruiter.jobseeker-list', compact('users', 'country', 'state', 'category', 'experience', 'count'))->with('stdata', $stdata);
    // return view('front.recruiter.jobseeker-list',compact('users','course','country'));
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
    //
  }

  /**
   * Display the specified resource.
   *
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function show($jobseeker)
  {
    $users = DB::table('jobseekers')
      ->join('countries', 'jobseekers.country_id', '=', 'countries.id', 'left')
      ->join('states', 'jobseekers.state_id', '=', 'states.id', 'left')
      ->join('experiances', 'experiances.id', '=', 'jobseekers.experance_id', 'left')
      ->join('qualifications', 'qualifications.id', '=', 'jobseekers.qualification_id', 'left')
      ->select('jobseekers.slug', 'jobseekers.id', 'jobseekers.name', 'jobseekers.email', 'jobseekers.pic', 'jobseekers.cv', 'jobseekers.state_id', 'jobseekers.dob', 'jobseekers.gender', 'jobseekers.phone', 'experiances.name as exp_name', 'jobseekers.sector_id', 'jobseekers.phone', 'countries.name as country_name', 'states.name as state_name', 'user_id', 'qualifications.name as ex_name')
      ->where('jobseekers.slug', '=', decrypt($jobseeker))
      ->get();
    $arrdata = json_decode(json_encode($users), true);
    foreach ($arrdata as $arrdatak) {
      $jobseeker_id = $arrdatak['id'];
    }
    /* skill sets    */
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
    $stateSet = array();
    $sect = $users[0]->state_id;
    $sta_arr = explode(',', $sect);
    if ($sta_arr != '' && count($sta_arr) > 0) {
      $stateSet = DB::table('states')
        ->select('name')
        ->whereIn('id', $sta_arr)
        ->get();
    }
    $stat = array();
    foreach ($stateSet as $st) {
      $stat[] = $st->name;
    }
    $stdata = implode(', ', $stat);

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
    $skill = implode(" ,", $skillset);
    //dd($skill);
    /*previous company   */
    $company = DB::table('companies_jobseekers')
      ->select('company_name', 'start_date', 'end_date')
      ->where('jobseeker_id', '=', $jobseeker_id)
      ->get();
    $compCount = count($company);
    if (Auth::user()) {
      $user_id = Auth::user()->id;
    } else {
      return redirect('/');
    }
    $bookmark = DB::select(DB::raw("select date(recruiter_seleteds.created_at) as last_date,count(bookmark_title) as total_count,bookmark_title,recruiter_id,jobsecker_id FROM `recruiter_seleteds` where recruiter_id='" . $user_id . "'  AND jobsecker_id='" . $jobseeker_id . "'GROUP by bookmark_title ORDER by bookmark_title "));
    // dd($bookmark);
    return view('front.recruiter.profile', compact('users', 'skillset', 'company', 'compCount', 'bookmark'))->with('skill', $skill)->with('stdata', $stdata);
  }


  public function RecruiterPages()
  {

    return view('recruiter.recruiter');
  }

  public function RegistrationRecruiter(Request $request)
  {

    $alphabet = "abcdefghijklmnopqrstuwxyzABCDEFGHIJKLMNOPQRSTUWXYZ0123456789";
    $pass = array(); //remember to declare $pass as an array
    $alphaLength = strlen($alphabet) - 1; //put the length -1 in cache
    for ($i = 0; $i < 8; $i++) {
      $n = rand(0, $alphaLength);
      $pass[] = $alphabet[$n];
    }
    $country = Country::orderBy('name')->where('status', '=', '1')->get();
    // $country = Country::where('status','=','1')->get();
    return view('recruiter.registration_recruiter', compact('country', 'pass'));
  }

  public function SaveRecruiter(Request $request)
  {

    //echo $name=$request->input('full_name');
    //  print_r($request->all());
    // die();
    $captcha_string = Session::get('captcha_string');
    $captcha = $request->input('captcha');
    $validatedData = $request->validate(
      [
        'captcha' => 'required',
        'full_name' => 'required',
        'organization' => 'required',
        'mobile_number' => 'required|min:10',
        'country_id' => 'required',
        'email' => 'required|email',
      ],
    );
    $captcha = $request->input('captcha');
    $captchaStatus = "failed";
    if ($captcha_string == $captcha) {
      $captchaStatus = "success";
    }
    if ($validatedData && $captchaStatus == "success") {

      $exist_users = DB::table('users')->select('email')->get();
      foreach ($exist_users as $email) {
        if ($email->email == $request->email) {
          $email = $request->input('email');
          $name = $request->input('full_name');
          $phone = $request->input('mobile_number');
          $country_id = $request->input('country_id');
          $address = $request->input('address');
          $state = $request->input('state_id');
          return redirect()->back()->withInput()->with(['status' => "User with this email id is already exist"])->with(['email' => $email, 'name' => $name, 'phone' => $phone, 'country_id' => $country_id, 'state' => $state]);
        }
      }
      $user = User::create([
        'name' => $request->full_name,
        'email' => $request->email,
        'phone' => $request->mobile_number,
        'user_type' => $request->user_type,
        'country_id' => $request->country_id,
        'password' => Hash::make($request->password),
      ]);
      //$jobseeker->user_id=$user->id;
      $model = new recruiter_registation;
      $model->name = $request['full_name'];
      $model->organization_name = $request['organization'];
      $model->phone = $request['mobile_number'];
      $model->country_id = $request['country_id'];
      $model->email = $request['email'];
      $model->user_id = $user->id;
      $insertRecuriter = $model->save();
      if ($insertRecuriter) {


        // echo "hello";
        // die();


        $data = array(
          "name" => $request['full_name'],
          "email" => $request['email'],
          'user_id' => $user->id,
        );

        \Mail::to($request['email'])->send(new RecruiterCredMail($data));
        return view("mail.recuriter-thank-you")->with(["status" => "Subscription Successful."]);
      }
    } else {
      return redirect()->back()->withInput()->with(['status' => "Please enter a valid captcha"]);
    }
  }
  public function Getskill(Request $request)
  {

    $jobseeker_id = $request['jobseeker_id'];

    $usersSql = DB::table('category_jobseekers')
      ->select('jobseeker_id', 'category_id', 'name')
      ->join('categories', 'categories.id', '=', 'category_jobseekers.category_id', 'left')

      //->where('jobseekers.cv',"!=" ' ')
      ->where('category_jobseekers.jobseeker_id', '=', $jobseeker_id)->get();
    $output = '<option value="">Select Skill</option>';
    foreach ($usersSql as $usersSqls) {
      $output .= "<option value='" . $usersSqls->name . "'>$usersSqls->name</option>";
    }
    return $output;
  }

  public function changePass($id)
  {
    $loginemail = $id;
    //dd($loginemail);
    $loginid = DB::table('users')
      ->select('email', 'id as user_id')
      ->where('id', '=', decrypt($loginemail))
      ->get();
    $iddata = $loginid[0]->user_id;
    //dd($iddata);
    return view('front.recruiter.change-password', compact('loginid'));
  }

  public function GetTitle(Request $request)
  {

    $jobseeker_id = $request['jobseeker_id'];
    $login_id = Auth::user()->id;

    $usersSql = DB::table('jobposts')

      ->select('jobposts.id', 'jobposts.title as title', 'countries.name as c_name', 'states.name as s_name', 'organizations.name as o_name')
      ->join('countries', 'countries.id', '=', 'jobposts.country_id', 'left')
      ->join('states', 'states.id', '=', 'jobposts.state_id', 'left')
      ->join('organizations', 'organizations.id', '=', 'jobposts.organisation_id', 'left')
      ->where('jobposts.status', '=', '1')
      ->where('jobposts.added_by', '=', $login_id)->get();
    $output = '<option value="">Select Title</option>';
    foreach ($usersSql as $usersSqls) {
      $output .= "<option value='" . $usersSqls->title . "'>$usersSqls->title, $usersSqls->o_name ($usersSqls->s_name, $usersSqls->c_name)</option>";
    }
    return $output;
  }
  public function Getcustom(Request $request)
  {

    $jobseeker_id = $request['jobseeker_id'];
    $usersSql = DB::select(DB::raw('select distinct(bookmark_title) as title from recruiter_seleteds where bookmark_type="custom"'));
    $output = '<option value="">Select Custom Job</option>';
    foreach ($usersSql as $usersSqls) {
      $output .= "<option value='" . $usersSqls->title . "'>$usersSqls->title  </option>";
    }
    return $output;
  }
  public function skillsave(Request $request)
  {

    // $validatedData = $request->validate([
    //    'jobseekers_id' => 'required',
    //    'recruiter_id' => 'required',
    //    'skill_id' => 'require',
    //    'custom_skill' => 'required',
    //    'description' => 'required',
    //    ],
    //    );

    // if($validatedData){

    // print_r($request->all());
    // die();
    // dd($request);
    $login_id = Auth::user()->id;
    // dd($login_id);
    $model = new recruiterSeleted;
    // $exist_users = DB::table('recruiter_seleteds')->select('jobsecker_id')->where('recruiter_id','=',$login_id)->get();
    // dd($exist_users);
    // foreach($exist_users as $exits_id)
    // {
    // dd("exit");
    // if($exits_id->jobsecker_id == $request['jobseekers_id'])
    // {
    // dd("Amit");
    // return redirect()->back()->with(['status'=>"This profile have been already bookmarked"]);
    // return redirect()->back()->with(['status'=>"This profile have been already bookmarked"]);
    // }
    // }
    $model->jobsecker_id = $request['jobseekers_id'];
    $model->recruiter_id = $request['recruiter_id'];
    $model->bookmark_type = $request['job'];


    if ($request['skill_id'] == '') {
      $model->bookmark_title = $request['custom_skill'];
    } else {
      $model->bookmark_title = $request['skill_id'];
    }

    $insertRecuriter = $model->save();
    $lastid = DB::getPdo()->lastInsertId();

    $bookmark_details = array('bookmark_id' => $lastid, 'cv_id' => $request['jobseekers_id']);
    DB::table('bookmark')->insert($bookmark_details);


    return redirect()->back()->with(['msg' => "Bookmark Sucessfully"]);
    // return redirect('/recuriter_jobseeker_list');


    // }
  }

  public function Bookmarklist()
  {

    if (Auth::user() == '') {

      return redirect('/');
    } elseif (Auth::user() != '' && Auth::user()->user_type == 'recruiter') {
      $user_id = Auth::user()->id;
      // dd($user_id);
      // DB::enableQueryLog();.  
      $bookmark = DB::select(DB::raw("select date(recruiter_seleteds.created_at) as last_date,count(bookmark_title) as total_count,bookmark_title,recruiter_id,jobsecker_id FROM `recruiter_seleteds` where recruiter_id='" . $user_id . "' GROUP by bookmark_title ORDER by created_at "));
      // $bookmark = DB::table('recruiter_seleteds')
      // ->select(DB::raw('date(recruiter_seleteds.created_at) as last_date,count(bookmark_title) as total_count,bookmark_title,recruiter_id FROM `recruiter_seleteds` GROUP by bookmark_title ORDER by bookmark_title')) 
      //->where('recruiter_id','=',$user_id);
      // ->Paginate(5);
      // dd($bookmark);
      $data = compact('bookmark');

      return view('recruiter.bookmarklist')->with($data);
    }
  }

  public function Bookmarklistbyrecruiter($recruiter, $skill_id)
  {

    if (Auth::user() == '') {

      return redirect('/');
    } elseif (Auth::user() != '' && Auth::user()->user_type == 'recruiter') {
      $user_id = Auth::user()->id;

      if ($skill_id != '') {

        $jobSeeker = DB::select(DB::raw(" SELECT GROUP_CONCAT(DISTINCT(jobsecker_id)) as jobseckerId FROM `recruiter_seleteds`  where recruiter_id='" . $recruiter . "' and bookmark_title='" . $skill_id . "' "));
        //dd($jobSeeker);
        $jobseckerId = $jobSeeker[0]->jobseckerId;
        $jobseckerArr = explode(",", $jobseckerId);
        // print_r($jobseckerArr);

      }
      DB::enableQueryLog();
      $users = DB::table('jobseekers')
        ->join('countries', 'jobseekers.country_id', '=', 'countries.id', 'left')
        ->join('states', 'jobseekers.state_id', '=', 'states.id', 'left')
        ->join('experiances', 'experiances.id', '=', 'jobseekers.experance_id', 'left')
        ->select('jobseekers.slug', 'jobseekers.id', 'jobseekers.name', 'jobseekers.email', 'jobseekers.pic', 'jobseekers.cv', 'jobseekers.state_id', 'jobseekers.dob', 'jobseekers.phone', 'jobseekers.experance_id', 'experiances.name as exp_name', 'jobseekers.sector_id', 'jobseekers.updated_at', 'countries.name as country_name', 'states.name as state_name')
        //->where('jobseekers.cv',"!=" ' ')
        ->whereIn('jobseekers.id', $jobseckerArr)->paginate(10);
      $countuser = count($users);
      // dd($countuser);
      $data = compact('users', 'countuser');

      return view('recruiter.bookmark-jobseeker-list')->with($data);
    }
  }
  public function createfreejob()
  {
    $authUser = Auth()->user();
    $experiances = Experiance::where('status', '=', '1')->get();
    $jobpositions = Jobposition::where('status', '=', '1')->get();
    $category = Category::where('status', '=', '1')->get();
    $country = Country::where('status', '=', '1')->orderBy('name')->get();
    $organization = Organization::where('status', '=', '1')->get();
    return view('front.recruiter.post-free-job', compact('authUser', 'experiances', 'jobpositions', 'category', 'country', 'organization'));
  }
  public function storefreejob(JobRequest $request)
  {
    $recaptcha = $_POST['g-recaptcha-response'];
    $secret_key = env('google_secret_ke');
    $url = 'https://www.google.com/recaptcha/api/siteverify?secret='
      . $secret_key . '&response=' . $recaptcha;

    // Making request to verify captcha
    // $response = file_get_contents($url);

    // Response return by google is in
    // JSON format, so we have to parse
    // that json
    // $response = json_decode($response);

    // // Checking, if response is true or not
    // if ($response->success == true || 1>0) {

    // } else {
    //    request()->session()->flash('error','Error in Google reCAPTACHA.');
    //      return redirect()->route('add-free-job');
    // }

    //dd($request->all());
    $user_id = Auth::user()->id;
    //  dd($user_id);
    $Organization = Organization::where('name', '=', $request->org_name)->first();
    if ($Organization === null) {
      $OrganizationObj = new Organization;
      $OrganizationObj->name = $request->org_name;
      if ($request->hasFile('org_logo')) {
        $img_logo = $request->file('org_logo');
        $fileName_img_logo = "img-" . time() . '-' . uniqid() . '.' . $img_logo->getClientOriginalExtension();
        $request->org_logo->storeAs('public/organization', $fileName_img_logo);
        $data['org_logo'] = "" . $fileName_img_logo;
        if ($data['org_logo']) {
          $OrganizationObj->logo = $data['org_logo'];
        }
      }
      $record = $OrganizationObj->save();
      $org_id = $OrganizationObj->id;
    } else {
      $org_id = $Organization->id;
    }

    if ($request->state_name != '') {
      $state = new State;
      $state->name = $request->state_name;
      $state->country_id = $request->c_id;
      $savestate = $state->save();
      $country_id = $request->c_id;
      $state_id = $state->id;
    } else {
      $country_id = $request->country_id;
      $state_id = $request->state_id;
    }

    $job = new Jobpost;
    $job->title = $request->title;
    $job->organisation_id = $org_id;
    $job->description = $request->description;
    $job->country_id = $country_id;
    $job->state_id = $state_id;
    $job->experiance_id = $request->experiance_id;
    $job->job_type = $request->job_type;
    $job->email_for_cv = $request->email_for_cv;
    $job->url_for_cv = $request->url_for_cv;
    $job->rank = $request->rank;
    $job->is_paid = 0;
    $job->status = 0;
    $job->added_by = $user_id;
    //$job->closing_date = $request->closing_date;
    $date_of_birth = date('Y-m-d', strtotime($request->input('closing_date')));
    $job->closing_date = $date_of_birth;
    //dd($job);
    $savejob = $job->save();
    if (count($request->skill_set) > 0) {
      foreach ($request->skill_set as $skills) {
        $skillsdata['job_id'] = $job->id;
        $skillsdata['category_id'] = $skills;
        $skillsarr[] = $skillsdata;
      }
      CategoryJobpost::insert($skillsarr);
    }
    if ($savejob) {
      $myArrayValue = explode(',', env("ADMIN_EMAIL"));
      Mail::to($myArrayValue)->send(new JobaddedMail($job));
      request()->session()->flash('success', 'Job Added successfully.');
      //return redirect()->route('post-free-job');
      return view('front.recruiter.thank-you')->with(["status" => "Job Added successfully"]);
    } else {
      request()->session()->flash('error', 'Something went wrong.');
      return redirect()->route('post-free-job');
    }
  }

  public function BookmarkDetails($jobseeker)
  {

    $users = DB::table('jobseekers')
      ->join('countries', 'jobseekers.country_id', '=', 'countries.id', 'left')
      ->join('states', 'jobseekers.state_id', '=', 'states.id', 'left')
      ->join('experiances', 'experiances.id', '=', 'jobseekers.experance_id', 'left')
      ->join('qualifications', 'qualifications.id', '=', 'jobseekers.qualification_id', 'left')
      ->select('jobseekers.slug', 'jobseekers.id', 'jobseekers.name', 'jobseekers.email', 'jobseekers.pic', 'jobseekers.cv', 'jobseekers.state_id', 'jobseekers.dob', 'jobseekers.gender', 'jobseekers.phone', 'experiances.name as exp_name', 'jobseekers.sector_id', 'jobseekers.phone', 'countries.name as country_name', 'states.name as state_name', 'user_id', 'qualifications.name as ex_name')
      ->where('jobseekers.slug', '=', decrypt($jobseeker))
      ->get();
    $arrdata = json_decode(json_encode($users), true);
    foreach ($arrdata as $arrdatak) {
      $jobseeker_id = $arrdatak['id'];
    }
    /* skill sets    */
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
    $stateSet = array();
    $sect = $users[0]->state_id;
    $sta_arr = explode(',', $sect);
    if ($sta_arr != '' && count($sta_arr) > 0) {
      $stateSet = DB::table('states')
        ->select('name')
        ->whereIn('id', $sta_arr)
        ->get();
    }
    $stat = array();
    foreach ($stateSet as $st) {
      $stat[] = $st->name;
    }
    $stdata = implode(', ', $stat);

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
    $skill = implode(" ,", $skillset);
    //dd($skill);
    /*previous company   */
    $company = DB::table('companies_jobseekers')
      ->select('company_name', 'start_date', 'end_date')
      ->where('jobseeker_id', '=', $jobseeker_id)
      ->get();
    $compCount = count($company);
    $user_id = Auth::user()->id;

    $bookmark = DB::select(DB::raw("select date(recruiter_seleteds.created_at) as last_date,count(bookmark_title) as total_count,bookmark_title,recruiter_id,jobsecker_id FROM `recruiter_seleteds` where recruiter_id='" . $user_id . "'  AND jobsecker_id='" . $jobseeker_id . "'GROUP by bookmark_title ORDER by bookmark_title "));
    // dd($bookmark);
    return view('front.recruiter.bookmark-profile', compact('users', 'skillset', 'company', 'compCount', 'bookmark'))->with('skill', $skill)->with('stdata', $stdata);
  }

  /**
   * Show the form for editing the specified resource.
   *
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function edit($id)
  {
    //
  }

  /**
   * Update the specified resource in storage.
   *
   * @param  \Illuminate\Http\Request  $request
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function update(Request $request, $id)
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

        $user = User::where('id', $loginid)
          ->update(['password' =>  Hash::make($request->confirm_password)]);
        if ($user == true) {
          $message = array(['success' => "<script> alert('Your password has been changed')</script>"]);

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


  /**
   * Remove the specified resource from storage.
   *
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function destroy($id)
  {
    //
  }
  public function Addstate(Request $request)
  {
    $state = $request->input('state_name');
    $country = $request->input('country');

    $model = new State;
    $model->name = $request->input('state_name');
    $model->country_id = $request->input('country');
    $insertstate = $model->save();
    echo $last_id = $model->id;
    // alert($last_id);
    // return response()->json($last_id);
  }
  public function ProfileView()
  {
    $user_id = Auth::user()->id;
    $users = DB::table('recruiter_registations')
      ->join('countries', 'recruiter_registations.country_id', '=', 'countries.id', 'left')
      ->select('recruiter_registations.name', 'recruiter_registations.organization_name', 'recruiter_registations.email', 'recruiter_registations.phone', 'recruiter_registations.country_id', 'recruiter_registations.approved_status', 'recruiter_registations.status', 'countries.name as cname')
      ->where('recruiter_registations.user_id', '=', $user_id)
      ->get();
    //dd($users);
    return view('front.recruiter.recruiter-profile', compact('users'));
  }
  public function RecruiterLogin(LoginRequest $request)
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
      $candidate = User::where('email', '=', $email)->where('user_type', 'recruiter')->first();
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
          //'ip_address' => $request->ip(),
        ]);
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



  public function sandmail()
  {
    // echo "rocky";
    return view('sandmail');
  }

  public function processForm(Request $request)
  {
    // Validate the form data in the server side
    $validatedData = $request->validate([
      'message' => 'required',
      'email' => 'email',
    ]);

    //Once validated, process the mail
    if (!empty($validatedData)) {
      $formData = [
        'message' => $request->input('message'),
        'email' => $request->input('email'),
      ];
      $recipientEmail = env('APPLICATION_MAIL_RECIPIENT');

      try {
        Mail::to($recipientEmail)->send(new MailService($formData));
        echo '<script>alert("Mail sent successfully")</script>';
      } catch (\Exception $e) {
        echo '<script>alert("Mail not sent: ' . $e->getMessage() . '")</script>';
      }
    }

    return redirect()->back()->with('success', 'Hi, we received your message. Thank you!');
  }
}
