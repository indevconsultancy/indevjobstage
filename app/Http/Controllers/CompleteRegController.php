<?php
namespace App\Http\Controllers;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use Illuminate\Http\Request;
use App\Models\Registration;
use App\Models\Country;
use App\Models\JobseekerType;
use App\Models\State;
use App\Models\Category;
use App\Models\CategoryJobseeker;
use App\Models\Companies_jobseeker;
use App\Models\Experiance;
use App\Models\Jobseeker;
use App\Models\Qualification;
use App\Models\User;
use App\Mail\SendingCredMail;
use App\Mail\JobseekerCredMail;
use App\Mail\OldJobseekerlalertMail;
use App\Mail\JobseekerregalertMail;
USE DB;
use Session;
USE App\Http\Controllers\JobseekerController;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\URL;
use Carbon\Carbon;
class CompleteRegController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {   
		$data = Jobseeker::select('active')->where('user_id',session('job_user_id'))->get();
		//dd($data);
		if($data[0]->active=='0'){
        User::where('id',session('job_user_id'))
        ->update(['email_verified_at' => now()]);
		$experience = Experiance::where('status','=','1')->get();
        $category = Category::where('status','=','1')->get();
		$Qualification = Qualification::where('status','=','1')->get();
        return view('front.jobseeker.complete',compact('experience','category','Qualification'));	
		}else{
			return redirect('/signin');
		}		
    }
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
        $id = decrypt($request->input('hd'));
	
        $request->validate([
            'dob'=>'required|date',
            'gender'=>'required',
            'skill_sets'=>'required',
            'experience_id'=>'required',
            'pic'=>'max:300',
            'cv'=>'required|max:300'
        ]);
		$active_data = '1';
		$jobseeker = new Jobseeker;
		//dd($request->input('dob'));
		$date_of_birth = date('Y-m-d', strtotime($request->input('dob')));
		//dd($date_of_birth); 
		//$date_of_birth = Carbon::createFromFormat('d/m/Y', $request->input('dob'))->format('Y-m-d');
		//dd($date_of_birth);
		$jobseeker->dob = $date_of_birth;  
		$jobseeker->active = $active_data;
		$jobseeker->gender = $request->input('gender');
		$jobseeker->experance_id = $request->input('experience_id');
		$jobseeker->qualification_id = $request->input('qualification_id');
		if(isset($request->skill_sets))
		{
			if(count($request->skill_sets)>0)
			{
			foreach($request->skill_sets as $skills)
			{
				$skillsdata['jobseeker_id']=$id;
				$skillsdata['category_id']=$skills;
				$sponserarr[]=$skillsdata;
			}
			CategoryJobseeker::insert($sponserarr);
			}
		}
		if($request->hasfile('cv'))
		{
			$file = $request->file('cv');
			$extention = $file->getClientOriginalName();
			$filename = $extention;
			$file->move('public/assets/cvs/',$filename);
			$jobseeker->cv = $filename;
		}
        if($request->hasfile('pic'))
		{
			$file = $request->file('pic');
			$extention = $file->getClientOriginalName();
			$filename = $extention;
			$file->move('public/assets/images/jobseekers/',$filename);
			$jobseeker->pic = $filename;
		}
		DB::table('jobseekers')
				->where('id',$id)
				->update([
				"dob"=>$jobseeker->dob,
				"gender"=>$jobseeker->gender,
				"active"=>$jobseeker->active,
				"experance_id"=>$jobseeker->experance_id,
				"pic"=>$jobseeker->pic,
				"qualification_id"=>$jobseeker->qualification_id,
				"cv"=>$jobseeker->cv               
			]);
            $users = DB::table('jobseekers')
					->join('countries','jobseekers.country_id','=','countries.id','left')
					->join('experiances','experiances.id','=','jobseekers.experance_id','left')
					->select('jobseekers.id','jobseekers.name','jobseekers.email','jobseekers.pic','jobseekers.cv','jobseekers.dob','jobseekers.phone','jobseekers.state_id','experiances.name as exp_name','jobseekers.sector_id','countries.name as country_name','user_id')
					->where('jobseekers.id','=',$id)
					->get();
		$stateSet=array();
        $sect = $users[0]->state_id;
        $sta_arr = explode(',',$sect);
        if($sta_arr!='' && count($sta_arr)>0){
        $stateSet = DB::table('states')
                    ->select('name')
                    ->whereIn('id',$sta_arr)
                    ->get();
        }
        $stat = array();
        foreach($stateSet as $st){
            $stat[] = $st->name;
        }
        $stdata = implode(',',$stat);
            $skillSet=array();
            $sec = $users[0]->sector_id;
            $sec_arr = explode(',',$sec);
            if($sec_arr!='' && count($sec_arr)>0){
            $skillSet = DB::table('categories')
                        ->select('name')
                        ->whereIn('id',$sec_arr)
                        ->get();
            }
            $skills = array();
            foreach($skillSet as $s){
                $skills[] = $s->name;
            }
         $skill = implode(',',$skills);
		$data = array(
				"name"=>$users[0]->name,
				"email"=>$users[0]->email,
				'user_id' => encrypt($users[0]->user_id),
			);
			$user_id = encrypt($users[0]->user_id);
		if(isset($request->fulltime))
		{
			if(count($request->fulltime)>0)
			{
			foreach($request->fulltime as $full)
			{ 
				$fulldata['jobseeker_id']=$id;
				$fulldata['job_type']=$full;
				$dataarr[]=$fulldata;
			}
			JobseekerType::insert($dataarr);
			}
		}
		//$id = encrypt($users[0]->id);
		$url = URL::temporarySignedRoute(
			'password.reset', now()->addMinutes(60), ['id'=>$user_id]
		);
		//\Mail::to('kedar.dash@indevconsultancy.com')->send(new JobseekerregalertMail($data));
        \Mail::to($users[0]->email)->send(new JobseekerCredMail($data,$url));
        return view("mail.jobseeker-thank-you")->with(["status"=>"Subscription Successful."]);
		}
			else{
				 return redirect()->back()->withInput()->with(['msg'=>"Invalid Captcha"]);
			}
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
       
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
		$country = Country::orderBy('name')->where('status','=','1')->get();
		$category = Category::where('status','=','1')->get();
		$experience = Experiance::where('status','=','1')->get();
		$Qualification = Qualification::where('status','=','1')->get();
		$users = DB::table('jobseekers')
				->join('countries','jobseekers.country_id','=','countries.id','left')
				->join('states','jobseekers.state_id','=','states.id','left')
				->join('experiances','jobseekers.experance_id','=','experiances.id','left')
				->select('jobseekers.id','jobseekers.name','jobseekers.country_id','jobseekers.qualification_id','jobseekers.state_id','jobseekers.email','jobseekers.experance_id','jobseekers.gender','jobseekers.pic','jobseekers.cv','jobseekers.dob','jobseekers.phone','jobseekers.active','jobseekers.status','experiances.name as exp_name','jobseekers.sector_id','countries.name as country_name','states.name as state_name','user_id')
				->where('jobseekers.slug','=',decrypt($id))
				->get();
		$country_data= $users[0]->country_id;
		$state = State::where('status','=','1')->where('country_id','=',$country_data)->groupBy('name')->get();
		$arrdata = json_decode(json_encode($users), true);
		foreach($arrdata as $arrdatak)
		{
			$id=$arrdatak['id'];
		}
		$skills = DB::table('category_jobseekers')
				->select(array('category_id'))
				->where('jobseeker_id','=',$id)
				->get();
		$company = DB::table('companies_jobseekers')
				->select(array('company_name','start_date','end_date'))
				->where('jobseeker_id','=',$id)
				->get();
		$wordCount = count($company);
	
        $stateSet=array();
        $sec = $users[0]->state_id;
        $sec_arr = explode(',',$sec);
        if($sec_arr!='' && count($sec_arr)>0){
        $stateSet = DB::table('states')
                    ->select('name')
                    ->where('id',$country_data)
                    ->where('status','1')
                    ->groupBy('name')
                    ->get();
        }
        $statedata = array();
        foreach($stateSet as $s){
            $statedata[] = $s->name;
        }
	$job_types = DB::table('jobseeker_types')
            ->select(array('job_type'))
            ->where('jobseeker_id','=',$id)
            ->get();
        $stdata = implode(',',$statedata);
		 return view('front.jobseeker.edit-profile',compact('users','country','category','skills','state','Qualification','company','wordCount','experience','job_types'))->with('stdata',$stdata);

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
		
	
       // $jobseeker->status = $request->input('active');
		
        $jobseeker->state_id = $request->input('state_id');
        $jobseeker->experance_id = $request->input('experance_id');
        $jobseeker->gender = $request->input('gender');
		$date=$request->input('dob');
		$date_of_birth = date('Y-m-d',strtotime($date));
        $jobseeker->dob = $date_of_birth;
		// if($request->input('state_id')!='')
		// {
			// $temp = $request->input('state_id');
			// $stats = implode(',',$temp);
			// $jobseeker->state_id = $stats;
		// }
		if($request->input('qualification_id')!='')
		{
			$jobseeker->qualification_id = $request->input('qualification_id');
		}
	    if( $request->hasfile('pic'))
		{
			$destination = 'public/assets/images/jobseekers/'.$jobseeker->pic;
		if(File::exists($destination))
		{
			File::delete($destination);
		}
		$file = $request->file('pic');
		$extention = $file->getClientOriginalExtension();
		$filename = $jobseeker->name.'.'.$extention;
		$file->move('public/assets/images/jobseekers/',$filename);
		$jobseeker->pic = $filename;
        }
		if($request->hasfile('cv'))
		{
			$destination = 'public/assets/cvs/'.$jobseeker->cv;
			if(File::exists($destination))
			{
				File::delete($destination);
			}
			$file = $request->file('cv');
			$extention = $file->getClientOriginalExtension();
			$filename = $jobseeker->name.'.'.$extention;
			$file->move('public/assets/cvs/',$filename);
			$jobseeker->cv = $filename;
        }
		if(isset($request->skill_sets))
		{	
			if(count($request->skill_sets)>0)
			{
				DB::table('category_jobseekers')->where('jobseeker_id', '=', $id)->delete();
				foreach($request->skill_sets as $cid)
				{
				$catdata['jobseeker_id']=$jobseeker->id;
				$catdata['category_id']=$cid;
				$catname[]=$catdata;
				}
			CategoryJobseeker::insert($catname);
			}
		}
		$company_name = $request->company_name;
		$start_date = $request->start_date;
		$end_date= $request->end_date;
		$compnm=$request->company_name;
		
		if($compnm==''){
			DB::table('companies_jobseekers')->where('jobseeker_id', '=', $id)->delete();		
		}
			if($compnm >'0'){
			if($compnm[0]!='')
			{
				if(isset($request->company_name)>0)
				{
					DB::table('companies_jobseekers')->where('jobseeker_id', '=', $id)->delete();
					$company_name = $request->company_name;
					$start_date = $request->start_date;
					$end_date= $request->end_date;
					foreach($request->company_name as $key => $no)
					{
						$input['jobseeker_id']=$jobseeker->id;
						$input['company_name'] = $no;
						$input['start_date'] = date("Y-m-d",strtotime($start_date[$key]));
						$input['end_date'] = date("Y-m-d",strtotime($end_date[$key]));
						Companies_jobseeker::insert($input);
					}
				}
			}
			}
			 if(isset($request->fulltime))
		{
			if(count($request->fulltime)>0)
			{
				DB::table('jobseeker_types')->where('jobseeker_id', '=', $id)->delete();
			foreach($request->fulltime as $full)
			{
				$fulldata['jobseeker_id']=$jobseeker->id;
				$fulldata['job_type']=$full;
				$dataarr[]=$fulldata;
			}
			JobseekerType::insert($dataarr);
			}
			
			$old_js = DB::table('jobseekers')
			->join('users','jobseekers.user_id','=','users.id','inner')
			->select('jobseekers.email as j_email','jobseekers.name as j_name','jobseekers.old_status as j_status','users.id as user_id','users.old_status as user_status')
			->where('jobseekers.id','=',$id)
			->get();
			$old_j=$old_js[0]->j_status;
			$old_email=$old_js[0]->j_email;
			$old_name=$old_js[0]->j_name;
			$old_uid=$old_js[0]->user_id;
			$old_ustatus=$old_js[0]->user_status;
			$data=[
			"name"=>$old_name,
			"email"=>$old_email
			];
			
			if($old_ustatus == '0'){
				$fstatus = '2';
				$dataUpdate=[
					'old_status' => $fstatus
				];
			//	$emails = ['nibedita.panda@indevconsultancy.in', 'kedar.dash@indevconsultancy.com']
				$updateStory = User::where('id',$old_uid)->update($dataUpdate);
				\Mail::to('nibedita.panda@indevconsultancy.in')->send(new OldJobseekerlalertMail($data));
				//\Mail::to('amit20may99@gmail.com')->send(new OldJobseekerlalertMail($data));
				\Mail::to('kedar.dash@indevconsultancy.com')->send(new OldJobseekerlalertMail($data));
			}
		}
        $jobseeker->update();
		return redirect('jobseeker/profile')->with(['status'=>"Data updated successfully"]);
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
}
