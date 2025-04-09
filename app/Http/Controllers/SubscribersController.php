<?php

namespace App\Http\Controllers;

use App\Models\State;
use App\Models\Jobseeker;
use Illuminate\Http\Request;
use App\Models\Country;
use App\Models\JobseekerType;
use App\Models\User;
use App\Models\scripe_area_of_work;
use App\Models\Work;
use App\Models\Category;
use App\Models\sendmail;
use App\Models\scribe_state;
use App\Models\Experiance;
use App\Models\CategoryJobseeker;
use Illuminate\Support\Facades\Hash;
use Mail;
use App\Mail\RecruiterMail;
use App\Mail\JobseekerReg;
use DB;
use Session;
use Auth;
use App\Models\Qualification;
use App\Mail\JobseekerMail;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;

class SubscribersController extends Controller
{
	/**
	 * Display a listing of the resource.
	 *
	 * @return \Illuminate\Http\Response
	 */
	public function index(Request $request)
	{
		$category = Category::where('status', '=', '1')->orderBy('name', 'asc')->get();
		$country = Country::where('status', '=', '1')->orderBy('name', 'asc')->get();
		$state = State::where('status', '=', '1')->get();

		// $scripe_area_of_work = scripe_area_of_work:: where()

		$areasOfWork = Work::where('status', '=', '1')->get();
		$send_email = Sendmail::select('send_email.*', 'countries.name as country_name')
			->join('countries', 'send_email.country_id', '=', 'countries.id')
			->where('send_email.your_name', '!=', '')
			->orderBy('send_email.id', 'desc');
		if ($request->has('email')) {
			$send_email->where('email_id', 'like', '%' . $request->input('email') . '%');
		}
		$items = $request->items ?? 10;
		$send_email = $send_email->paginate($items);
		return view('admin.subscribers.subscribers_list', compact('category', 'country', 'state', 'send_email','items'));
	}

	// public function edit_subscribers($id)
	// {	

	//   return view('admin.subscribers.edit_subscribers');
	// }
	public function edit_subscribers($id)
	{
	  $sendMail = sendmail::where('id', $id)->firstOrFail();
	  $countryName = Country::where('id', $sendMail->country_id)->value('name');
	  $arIds = scripe_area_of_work::where('id', $sendMail->id)->pluck('ar_id')->toArray();
	  $names = Work::whereIn('id', $arIds)->pluck('name')->toArray();
	  $sendMail->save();
  
	  $scribe_state = scribe_state::where('id', $sendMail->id)->pluck('state_id')->toArray();
	  $State = State::whereIn('id', $scribe_state)->where('country_id', $sendMail->country_id)->pluck('id')->toArray();
	  // print_r($State); die;
	  // echo $names; die;
	  $statemodel = new State;
	  // $statemodel = State::where('country_id', $sendMail->country_id);
	  
	  $statemodel = DB::table('states')->where('country_id', $sendMail->country_id)->where('status', 1)->orderBy('name', 'asc')->get();
	  return view('admin.subscribers.edit_subscribers')->with('sendMail', $sendMail)->with('state', $statemodel)->with('names', $names)->with('State', $State)->with('countryName', $countryName);
	}
	

	public function editForm(Request $request)
	{
		// dd($request->id);
	  $save = $request->input('save');
     
	  if ($save == 2) {
		$otp = $request->input('otp');
		$ses_email = $request->input('ses_email');
  
		// Retrieving sendMail record
		$sendMail = sendmail::select('otp,id')
		  ->where('email_id', $ses_email)
		  ->orderBy('email_id', 'DESC')
		  ->first();
  
		// Checking if sendMail record exists
		if (!$sendMail) {
		  return back()->withErrors(['error' => 'No record found for the given email']);
		}
  
		// Validating OTP
		if ($otp == $sendMail->otp) {
		  Session::put('otp', 'success');
		  return redirect()->back()->with('success', 'Your Email ID has been verified successfully');
		} else {
		  return back()->withErrors(['error' => 'Please enter a valid OTP']);
		}
	  } elseif ($save == 3) {
		$ses_email = session()->get('email_for_edit');
		//  print_r($sendMail->id); die;
		// Retrieving sendMail record
		$sendMail = sendmail::where('id', $request->id)->latest()->first();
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
		// Session::put('successmsg', 'Your profile update successfully');
		return redirect()->to('https://indevjobs.org/admin/subscribers')->with('success', 'Subscriber updated successfully');
		// return redirect()->back()->with('success', 'Subscriber update successfully.');
	  }
	}
	public function subscribers_view($id)
	{
	  $sendMail = sendmail::where('id', $id)->firstOrFail();
	  $countryName = Country::where('id', $sendMail->country_id)->value('name');
	  $arIds = scripe_area_of_work::where('id', $sendMail->id)->pluck('ar_id')->toArray();
	  $names = Work::whereIn('id', $arIds)->pluck('name')->toArray();
	  $sendMail->save();
  
	  $scribe_state = scribe_state::where('id', $sendMail->id)->pluck('state_id')->toArray();
	  $State = State::whereIn('id', $scribe_state)->where('country_id', $sendMail->country_id)->pluck('name')->toArray();
	//   print_r($sendMail->country_id); die;
	  // echo $names; die;
	  $statemodel = new State;
	  // $statemodel = State::where('country_id', $sendMail->country_id);
	  $statemodel = DB::table('states')->where('country_id', $sendMail->country_id)->get();
	// $statemodel = DB::table('states')->where('id', $sendMail->country_id);
	//   print_r($statemodel); die;

// Print the full SQL query using dd()
// dd($statemodel->toSql());

	  return view('admin.subscribers.subscribers_view')->with('sendMail', $sendMail)->with('state', $statemodel)->with('names', $names)->with('State', $State)->with('countryName', $countryName);
	}
	
    public function delete($id)
    {
		// echo $id; die;
        $sendmail = sendmail::find($id);
        if (!$sendmail) {
            return redirect()->back()->with('error', 'Subscriber not found.');
        }
		// echo $id; 
        $sendmail->delete();
		return redirect()->to('https://indevjobs.org/admin/subscribers')->with('success', 'Subscriber deleted successfully');
        // return redirect()->back()->with('success', 'Subscriber deleted successfully.');
    }
	
	public function edit_subscribers1(Request $request)
	{
	  $save = $request->input('save');
  
	if ($save == 3) {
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
  
		return redirect()->to('https://indevjobs.org/success');
	  }
	}

	// public function index(Request $request)
	// {
	// 	$category = Category::where('status', '=', '1')->orderBy('name', 'asc')->get();
	// 	$country = Country::where('status', '=', '1')->orderBy('name', 'asc')->get();
	// 	$state = State::where('status', '=', '1')->get();
	// 	$send_email = sendmail::orderBy('id', 'desc')->paginate(5);		
	// 	return view('admin.subscribers.subscribers_list', compact('category', 'country', 'state', 'send_email'));
	// }

	/**
	 * Show the form for creating a new resource.
	 *
	 * @return \Illuminate\Http\Response
	 */
	public function create()
	{
		$alphabet = "abcdefghijklmnopqrstuwxyzABCDEFGHIJKLMNOPQRSTUWXYZ0123456789";
		$pass = array(); //remember to declare $pass as an array
		$alphaLength = strlen($alphabet) - 1; //put the length -1 in cache
		for ($i = 0; $i < 8; $i++) {
			$n = rand(0, $alphaLength);
			$pass[] = $alphabet[$n];
		}

		$experiances = Experiance::where('status', '=', '1')->get();
		$category = Category::where('status', '=', '1')->orderBy('name', 'asc')->get();
		$country = Country::where('status', '=', '1')->orderBy('name', 'asc')->get();
		$state = State::where('status', '=', '1')->get();
		$Qualification = Qualification::where('status', '=', '1')->get();

		return view('admin.old-data.old-jobseeker-add', compact('experiances', 'category', 'country', 'state', 'Qualification', 'pass'));
	}

	/**
	 * Store a newly created resource in storage.
	 *
	 * @param  \Illuminate\Http\Request  $request
	 * @return \Illuminate\Http\Response
	 */
	public function store(Request $request)
	{
		// dd($request);
		$jobseeker = new Jobseeker;
		$jobseeker_type =  new JobseekerType;
		$old_data = '0';
		// $user = new User;
		// $user->name = $request->input('full_name');
		// $user->email = $request->input('email');
		// $user->phone = $request->input('mobile_number');
		// $user->user_type = $request->input('user_type');
		// $user->country_id = $request->input('country_id');

		// $user->password = Hash::make($request->password);
		// $user->new_pass = $request->input('password');
		// $user->old_status = $old_data;
		// $save = $user->save();
		$validatedData = $request->validate([
			'full_name' => 'required',
			//'country_id' => 'required',
			'email' => 'required|email',
			//'state_id' => 'required',
		]);
		if ($validatedData) {
			$exist_users = DB::table('users')->select('email')->get();
			foreach ($exist_users as $email) {
				if ($email->email == $request->email) {
					//echo "amit";
					return redirect()->back()->with(['status' => "User with this email id is already exist"]);
				}
			}

			$user = User::create([
				'name' => $request->full_name,
				'email' => $request->email,
				'phone' => $request->mobile_number,
				'user_type' => $request->user_type,
				'country_id' => $request->country_id,
				'new_pass' => $request->password,
				'old_status' => $old_data,
				'password' => Hash::make($request->password),
			]);
			//dd($user);
			$active_data = '1';
			$jobseeker->user_id = $user->id;
			$jobseeker->name = $request->input('full_name');
			$jobseeker->phone = $request->input('mobile_number');
			$jobseeker->country_id = $request->input('country_id');
			if ($request->input('state_id') != '') {
				$jobseeker->state_id =  $request->input('state_id');
			}
			$jobseeker->email = $request->input('email');
			$date_of_birth = date('Y-m-d', strtotime($request->input('dob')));
			$jobseeker->dob = $date_of_birth;
			$jobseeker->active = $active_data;
			$jobseeker->old_status = $old_data;
			$jobseeker->gender = $request->input('gender');
			if ($request->input('experience_id') != '') {
				$jobseeker->experance_id = $request->input('experience_id');
			}
			if ($request->input('qualification_id') != '') {
				$jobseeker->qualification_id = $request->input('qualification_id');
			}
			if ($request->hasfile('cv')) {
				$file = $request->file('cv');
				$extention = $file->getClientOriginalName();
				$filename = $extention;
				$file->move('public/assets/cvs/', $filename);
				$jobseeker->cv = $filename;
			}
			if ($request->hasfile('pic')) {
				$file = $request->file('pic');
				$extention = $file->getClientOriginalName();
				$filename = $extention;
				$file->move('public/assets/images/jobseekers/', $filename);
				$jobseeker->pic = $filename;
			}
			//dd($jobseeker);
			$save = $jobseeker->save();
			$jobseekerr_id = $jobseeker->id;
			if (isset($request->skill_sets)) {
				if (count($request->skill_sets) > 0) {
					foreach ($request->skill_sets as $skills) {
						$skillsdata['jobseeker_id'] = $jobseeker->id;
						$skillsdata['category_id'] = $skills;
						$sponserarr[] = $skillsdata;
					}
					CategoryJobseeker::insert($sponserarr);
				}
			}
			if (isset($request->fulltime)) {
				if (count($request->fulltime) > 0) {
					foreach ($request->fulltime as $full) {
						$fulldata['jobseeker_id'] = $jobseeker->id;
						$fulldata['job_type'] = $full;
						$dataarr[] = $fulldata;
					}
					JobseekerType::insert($dataarr);
				}
			}
			if ($save) {
				request()->session()->flash('success', 'Data Added successfully.');
				return redirect('/admin/jobseeker');
			}
		}
		// Session::put('ndh3gda0af579adh7', $request->password);
		// Session::put('job_user_id', $user->id);
		// $data = array(
		// 'name'=>$jobseeker->name,
		// 'id'=>$jobseeker->id
		// );
		//dd($data);

	}

	/**
	 * Display the specified resource.
	 *
	 * @param  int  $id
	 * @return \Illuminate\Http\Response
	 */
	public function show($id)
	{
		$users = DB::table('jobseekers')
			->join('countries', 'jobseekers.country_id', '=', 'countries.id', 'left')
			->join('users', 'jobseekers.user_id', '=', 'users.id', 'inner')
			->join('states', 'jobseekers.state_id', '=', 'states.id', 'left')
			->join('experiances', 'experiances.id', '=', 'jobseekers.experance_id', 'left')
			->join('qualifications', 'qualifications.id', '=', 'jobseekers.qualification_id', 'left')
			->select('jobseekers.slug', 'jobseekers.id', 'jobseekers.name', 'jobseekers.email', 'jobseekers.pic', 'jobseekers.cv', 'jobseekers.state_id', 'jobseekers.dob', 'jobseekers.gender', 'jobseekers.phone', 'experiances.name as exp_name', 'jobseekers.sector_id', 'jobseekers.phone', 'countries.name as country_name', 'jobseekers.old_status', 'states.name as state_name', 'jobseekers.user_id', 'qualifications.name as ex_name', 'users.id as u_id', 'users.old_status as user_old_status')
			->where('jobseekers.id', '=', $id)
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
		// dd($user_id);
		// DB::enableQueryLog();.  
		$bookmark = DB::select(DB::raw("select date(recruiter_seleteds.created_at) as last_date,count(bookmark_title) as total_count,bookmark_title,recruiter_id,jobsecker_id FROM `recruiter_seleteds` where recruiter_id='" . $user_id . "'  AND jobsecker_id='" . $jobseeker_id . "'GROUP by bookmark_title ORDER by bookmark_title "));
		return view('admin.old-data.jobseeker-view', compact('users', 'skillset', 'company', 'compCount', 'bookmark'))->with('skill', $skill)->with('stdata', $stdata);
	}

	/**
	 * Show the form for editing the specified resource.
	 *
	 * @param  int  $id
	 * @return \Illuminate\Http\Response
	 */
	public function edit($id)
	{
		$country = Country::where('status', '=', '1')->get();
		$category = Category::where('status', '=', '1')->get();
		$states = State::where('status', '=', '1')->get();
		$experience = Experiance::where('status', '=', '1')->get();
		$Qualification = Qualification::where('status', '=', '1')->get();
		$users = DB::table('jobseekers')
			->join('countries', 'jobseekers.country_id', '=', 'countries.id', 'left')
			->join('experiances', 'experiances.id', '=', 'jobseekers.experance_id', 'left')
			->select('jobseekers.id', 'jobseekers.slug', 'jobseekers.name', 'jobseekers.country_id', 'jobseekers.qualification_id', 'jobseekers.state_id', 'jobseekers.email', 'jobseekers.gender', 'jobseekers.pic', 'jobseekers.cv', 'jobseekers.dob', 'jobseekers.phone', 'jobseekers.state_id', 'jobseekers.experance_id', 'experiances.name as exp_name', 'jobseekers.sector_id', 'countries.name as country_name', 'user_id')
			->where('jobseekers.id', '=', $id)
			->get();
		$arrdata = json_decode(json_encode($users), true);
		foreach ($arrdata as $arrdatak) {
			$id = $arrdatak['id'];
		}
		$skills = DB::table('category_jobseekers')
			->select(array('category_id'))
			->where('jobseeker_id', '=', $id)
			->get();
		$job_types = DB::table('jobseeker_types')
			->select(array('job_type'))
			->where('jobseeker_id', '=', $id)
			->get();
		//	dd($job_types);

		return view('admin.old-data.jobseeker-edit', compact('users', 'country', 'category', 'skills', 'states', 'Qualification', 'experience', 'job_types'));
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
		$jobseeker = Jobseeker::find($id);
		$cjobseeker = CategoryJobseeker::find($id);
		$jobseeker->name = $request->input('full_name');
		$jobseeker->phone = $request->input('mobile_number');
		$jobseeker->country_id = $request->input('country_id');
		$jobseeker->state_id = $request->input('state_id');
		$jobseeker->experance_id = $request->input('experance_id');
		$jobseeker->gender = $request->input('gender');
		// $jobseeker->old_status = '1';
		$date = $request->input('dob');
		$date_of_birth = date('Y-m-d', strtotime($date));
		$jobseeker->dob = $date_of_birth;
		// if($request->input('state_id')!='')
		// {
		// $temp = $request->input('state_id');
		// $stats = implode(',',$temp);
		// $jobseeker->state_id = $stats;
		// }
		if ($request->input('qualification_id') != '') {
			$jobseeker->qualification_id = $request->input('qualification_id');
		}
		if ($request->hasfile('pic')) {
			$destination = 'public/assets/images/jobseekers/' . $jobseeker->pic;
			if (File::exists($destination)) {
				File::delete($destination);
			}
			$file = $request->file('pic');
			$extention = $file->getClientOriginalExtension();
			$filename = $jobseeker->name . '.' . $extention;
			$file->move('public/assets/images/jobseekers/', $filename);
			$jobseeker->pic = $filename;
		}
		if ($request->hasfile('cv')) {
			$destination = 'public/assets/cvs/' . $jobseeker->cv;
			if (File::exists($destination)) {
				File::delete($destination);
			}
			$file = $request->file('cv');
			$extention = $file->getClientOriginalExtension();
			$filename = $jobseeker->name . '.' . $extention;
			$file->move('public/assets/cvs/', $filename);
			$jobseeker->cv = $filename;
		}
		if (isset($request->skill_sets)) {
			if (count($request->skill_sets) > 0) {
				DB::table('category_jobseekers')->where('jobseeker_id', '=', $id)->delete();
				foreach ($request->skill_sets as $cid) {
					$catdata['jobseeker_id'] = $jobseeker->id;
					$catdata['category_id'] = $cid;
					$catname[] = $catdata;
				}
				CategoryJobseeker::insert($catname);
			}
		}
		$company_name = $request->company_name;
		$start_date = $request->start_date;
		$end_date = $request->end_date;
		$compnm = $request->company_name;

		if ($compnm == '') {
			DB::table('companies_jobseekers')->where('jobseeker_id', '=', $id)->delete();
		}
		if ($compnm > '0') {
			if ($compnm[0] != '') {
				if (isset($request->company_name) > 0) {
					DB::table('companies_jobseekers')->where('jobseeker_id', '=', $id)->delete();
					$company_name = $request->company_name;
					$start_date = $request->start_date;
					$end_date = $request->end_date;
					foreach ($request->company_name as $key => $no) {
						$input['jobseeker_id'] = $jobseeker->id;
						$input['company_name'] = $no;
						$input['start_date'] = date("Y-m-d", strtotime($start_date[$key]));
						$input['end_date'] = date("Y-m-d", strtotime($end_date[$key]));
						Companies_jobseeker::insert($input);
					}
				}
			}
		}
		if (isset($request->fulltime)) {
			if (count($request->fulltime) > 0) {
				DB::table('jobseeker_types')->where('jobseeker_id', '=', $id)->delete();
				foreach ($request->fulltime as $full) {
					$fulldata['jobseeker_id'] = $jobseeker->id;
					$fulldata['job_type'] = $full;
					$dataarr[] = $fulldata;
				}
				JobseekerType::insert($dataarr);
			}
		}

		// $fulltt = $request->fulltime;
		// if(isset($request->fulltt)>0)
		// {
		// DB::table('jobseeker_types')->where('jobseeker_id', '=', $id)->delete();
		// $full_time = $request->fulltime;
		// foreach($request->full_time as $full)
		// {
		// $fulldata['jobseeker_id']=$jobseeker->id;
		// $fulldata['job_type']=$full;
		// $dataarr[]=$fulldata;
		// JobseekerType::insert($dataarr);
		// }
		// }

		$jobseeker->update();
		if ($jobseeker) {
			//request()->session()->flash('danger','Data updated successfully.');
			return redirect('/admin/jobseeker')->with(['msg' => "Data updated successfully"]);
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
		// Jobseeker::where('id',$id)->delete();
		// User::where('id',$id)->delete();
		// return Redirect::to('/admin/jobseeker')->with('success','profile Deleted Successfully.');
	}
	public function SendMail(Request $request)
	{
		//$jobseeker = Jobseeker::find($id);
		$id = $request->id;
		//dd($id);
		$users = DB::table('jobseekers')
			->join('users', 'jobseekers.user_id', '=', 'users.id', 'left')
			->select('jobseekers.id', 'jobseekers.name', 'jobseekers.email', 'jobseekers.pic', 'jobseekers.cv', 'jobseekers.dob', 'jobseekers.phone', 'jobseekers.state_id', 'jobseekers.sector_id', 'user_id', 'users.new_pass as password',)
			->where('jobseekers.id', '=', $id)
			->get();
		$data = array(
			"name" => $users[0]->name,
			"email" => $users[0]->email,
			"password" => $users[0]->password
			//"password"=>session('ndh3gda0af579adh7')
		);
		\Mail::to($users[0]->email)->send(new JobseekerMail($data));
		//\Mail::bcc('amit20may99@gmail.com')->send(new JobseekerMail($data));
		//\Mail::to('amit20may99@gmail.com')->send(new JobseekerMail($data));
		//dd($users);
		return redirect()->back()->with(['msg' => "Mail Sent"]);
		// return redirect('/admin/jobseeker')->with('msg','mail sent Successfully.');
		//return redirect()->url('admin/jobseeker');
	}
}
