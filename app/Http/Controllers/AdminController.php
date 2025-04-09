<?php
namespace App\Http\Controllers;
use App\Models\State;
use App\Models\Jobseeker;
use Illuminate\Http\Request;
use App\Models\Country;
use App\Models\Jobpost;
use App\Models\Category;
use App\Models\CategoryJobseeker;
use App\Models\Qualification;
use App\Models\CategoryJobpost;
use App\Models\recruiter_registation;
use App\Models\Experiance;
use Illuminate\Support\Facades\File;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use DB;
use Session;
use Auth;
use App\Mail\JobseekerMail;
Class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
	if(Auth::user()==''){
            return redirect('/');
        }elseif(Auth::user()!='' && Auth::user()->user_type=='recruiter'){
			
		
		 $login_id = Auth::user()->id;
		 $name = Auth::user()->name;
		 $email = Auth::user()->email;
		// dd($user_id);
		$skills =$request->skills;
			if($skills!="") 
		{
			$skillsid = DB::select( DB::raw("SELECT GROUP_CONCAT(DISTINCT(jobseeker_id)) as skillid FROM `category_jobseekers` WHERE  category_id='".$skills."' ") );
			$skillid = $skillsid[0]->skillid;
			$skillidArr = explode(",",$skillid);
		}
		 $experiances = Experiance::where('status','=','1')->get();
		$category = Category::where('status','=','1')->orderBy('name','asc')->get();
		$country = Country::where('status','=','1')->orderBy('name','asc')->get();
		//$state = State::where('status','=','1')->get();
		$usersSql = DB::table('jobseekers')
				->join('countries','jobseekers.country_id','=','countries.id','inner')
				->join('states','jobseekers.state_id','=','states.id','left')
				->join('experiances','experiances.id','=','jobseekers.experance_id','inner')
				//->join('category_jobseekers','category_jobseekers.jobseeker_id','=','jobseekers.id','left')
				->select('jobseekers.slug','jobseekers.id','jobseekers.name','jobseekers.email','jobseekers.pic','jobseekers.cv','jobseekers.state_id','jobseekers.dob','jobseekers.phone','jobseekers.experance_id','experiances.name as exp_name','jobseekers.sector_id','countries.name as country_name','states.name as state_name','user_id','jobseekers.updated_at')
				//->where('jobseekers.old_status',"=", '1')
				->where('jobseekers.status','=','1')->orderBy('jobseekers.id', 'DESC');	
			
		$state = array();
        if($request->country>0){
            $cid = $request->country;
			 $state = State::where('country_id',$cid)->where('status','=','1')->groupBy('name')->get();
            $usersSql = $usersSql->where('jobseekers.country_id',$cid);
            }
            if($request->city>0){
                $city = $request->city;
                $usersSql = $usersSql->where('state_id',$city);
                }
            if($request->experiance>0){
                    $experiance = $request->experiance;
                    $usersSql = $usersSql->where('experance_id',$experiance);
                    }
			if($skills!=""){
				$usersSql->whereIn('jobseekers.id', $skillidArr);
				}
				$items = $request->items ?? 12; 
				$users = $usersSql->paginate($items);
				
		$sta_arr=array();
        if($sta_arr!=''){
        $stateSet = DB::table('states')
                    ->select('name')
			->where('id','=',$sta_arr)
                   // ->whereIn('id',$sta_arr)
                    ->get();
        }
        $stat = array();
        foreach($stateSet as $st){
            $stat[] = $st->name;
        }
		
        $stdata = implode(' ,',$stat);
		$recrutier=DB::table('recruiter_registations')->select('*')->where('email','=',$email)->get()[0];
       Session::put('organization_name', $recrutier->organization_name);
        Session::put('name', $recrutier->name);
       Session::put('email', $recrutier->email);
       Session::put('phone', $recrutier->phone);
       Session::put('rec_id', $recrutier->id);
		
        $recuriter_count = DB::table('recruiter_seleteds')
			->select('jobsecker_id','recruiter_id')
			->where('recruiter_id','=',$login_id)
			->get();
			Session::put('bookmark', $recuriter_count->count());
		// dd($recuriter_count);
				 return view('front.admin.jobseeker-list',compact('users','country','state','category','experiances','recuriter_count','items'))->with('stdata',$stdata)->with('login_id',$login_id);
				 }else{
        return redirect('/');
    }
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
					->join('countries','jobseekers.country_id','=','countries.id','left')
					->join('states','jobseekers.state_id','=','states.id','left')
					->join('experiances','experiances.id','=','jobseekers.experance_id','left')
					->join('qualifications','qualifications.id','=','jobseekers.qualification_id','left')
					->select('jobseekers.slug','jobseekers.id','jobseekers.gender','jobseekers.name','jobseekers.email','jobseekers.pic','jobseekers.cv','jobseekers.state_id','jobseekers.dob','jobseekers.phone','experiances.name as exp_name','jobseekers.sector_id','jobseekers.phone','countries.name as country_name','states.name as state_name','qualifications.name as ex_name','user_id')
					->where('jobseekers.slug','=',$jobseeker)
					->get();
		$arrdata = json_decode(json_encode($users), true);
		foreach($arrdata as $arrdatak)
		{
		    $jobseeker_id=$arrdatak['id'];
		}
		$company = DB::table('companies_jobseekers')
				->select('company_name','start_date','end_date')
				->where('jobseeker_id','=',$jobseeker_id)
				->orderBy('end_date','desc')
				->get();
			$compCount = count($company);
				//->get();
				//dd($company);
			//$compCount = count($company);
			/* End previous company   */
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
		$course = DB::table('category_jobseekers')
		->select('category_jobseekers.category_id')
		->where('jobseeker_id','=',$jobseeker_id)
		->get();
		// dd($course);
		$skillset =array();
		foreach($course as $c){
			$skillname=DB::table('categories')
			->select('name')
			->where('id','=',$c->category_id)
			->get();
			$skillset[]=$skillname[0]->name;
		}
		//$skill=implode(", ",$skillset);
		// dd($skill);
		
			//$arrdata = json_decode(json_encode($users), true);
		return view('front.admin.profile',compact('users','skillset','company'))->with('stdata',$stdata);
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
	public function JobseekerList(Request $request){
		
				$skills =$request->skills;
			if($skills!="") 
		{
			$skillsid = DB::select( DB::raw("SELECT GROUP_CONCAT(DISTINCT(jobseeker_id)) as skillid FROM `category_jobseekers` WHERE  category_id='".$skills."' ") );
			$skillid = $skillsid[0]->skillid;
			$skillidArr = explode(",",$skillid);
		}
		 $experiances = Experiance::where('status','=','1')->get();
		$category = Category::where('status','=','1')->orderBy('name','asc')->get();
		$country = Country::where('status','=','1')->get();
		$state = State::where('status','=','1')->get();
		$usersSql = DB::table('jobseekers')
				->join('countries','jobseekers.country_id','=','countries.id','left')
				//->join('states','jobseekers.state_id','=','states.id','inner')
				//->join('experiances','experiances.id','=','jobseekers.experance_id','inner')
				//->join('category_jobseekers','category_jobseekers.jobseeker_id','=','jobseekers.id','left')
				->select('jobseekers.slug','jobseekers.id','jobseekers.name','jobseekers.email','jobseekers.pic','jobseekers.cv','jobseekers.state_id','jobseekers.dob','jobseekers.phone','jobseekers.sector_id','countries.name as country_name','user_id')
				//->where('jobseekers.old_status',"=" '0')
				->where('jobseekers.old_status','=','0')->orderBy('jobseekers.id', 'ASC');	
				
		$state = array();
        if($request->country>0){
            $cid = $request->country;
            $state = State::where('country_id',$cid)->get();
            $usersSql = $usersSql->where('jobseekers.country_id',$cid);
            }
            if($request->city>0){
                $city = $request->city;
                $usersSql = $usersSql->where('state_id',$city);
                }
            if($request->experiance>0){
                    $experiance = $request->experiance;
                    $usersSql = $usersSql->where('experance_id',$experiance);
                    }
			if($skills!=""){
				$usersSql->whereIn('jobseekers.id', $skillidArr);
				}
				 if($request->email !=''){
                $email = $request->email;
				$usersSql =$usersSql->where('jobseekers.email','like','%'.$email.'%');
			
                }
				$users = $usersSql->paginate(12);
				
		$sta_arr=array();
        if($sta_arr!=''){
        $stateSet = DB::table('states')
                    ->select('name')
					->where('id','=',$sta_arr)
                   // ->whereIn('id',$sta_arr)
                    ->get();
        }
        $stat = array();
        foreach($stateSet as $st){
            $stat[] = $st->name;
        }
				 return view('front.old-jobseeker.jobseeker-list',compact('users','country','state','category','experiances'));
			
	}
	public function Editjobseeker($id)
	{
		//	dd($id);
       $country = Country::where('status','=','1')->get();
        $category = Category::where('status','=','1')->get();
        $states = State::where('status','=','1')->get();
		$experience = Experiance::where('status','=','1')->get();
        $Qualification = Qualification::where('status','=','1')->get();
		    $users = DB::table('jobseekers')
            ->join('countries','jobseekers.country_id','=','countries.id','left')
            ->join('experiances','experiances.id','=','jobseekers.experance_id','left')
            ->select('jobseekers.id','jobseekers.slug','jobseekers.name','jobseekers.country_id','jobseekers.qualification_id','jobseekers.state_id','jobseekers.email','jobseekers.gender','jobseekers.pic','jobseekers.cv','jobseekers.dob','jobseekers.phone','jobseekers.state_id','jobseekers.experance_id','experiances.name as exp_name','jobseekers.sector_id','countries.name as country_name','user_id')
            ->where('jobseekers.slug','=',$id)
            ->get();
				$arrdata = json_decode(json_encode($users), true);
		foreach($arrdata as $arrdatak)
		{
			$id=$arrdatak['id'];
		}
            $skills = DB::table('category_jobseekers')
            ->select(array('category_id'))
            ->where('jobseeker_id','=',$id)
            ->get();
           
		 return view('front.old-jobseeker.jobseeker-edit',compact('users','country','category','skills','states','Qualification','experience'));
    
	}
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
        $jobseeker->old_status = '1';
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
					   $users = DB::table('jobseekers')
		   ->join('users','jobseekers.user_id','=','users.id','left')
            ->select('jobseekers.id','jobseekers.name','jobseekers.email','jobseekers.pic','jobseekers.cv','jobseekers.dob','jobseekers.phone','jobseekers.state_id','jobseekers.sector_id','user_id','users.new_pass as password',)
            ->where('jobseekers.id','=',$id)
            ->get();
			
		   $data = array(
            "name"=>$users[0]->name,
            "email"=>$users[0]->email,
            "password"=>$users[0]->password
            //"password"=>session('ndh3gda0af579adh7')
        );
        $jobseeker->update();
		\Mail::to($users[0]->email)->send(new JobseekerMail($data));
		return redirect('old-jobseeker-list')->with(['status'=>"Data updated successfully"]);
    }
	
	
	public function editrec(Request $request)
	{
	//dd($request);
	$recregid=Session::get('rec_id');
	
	$c_person=$request->input('cperson_name');
	//echo "$c_person";
	//die();
	$org_name=$request->input('org_name');
	 $recmobil=$request->input('recmobil'); 
	$recemail=$request->input('recemail');
	  $recmodel=recruiter_registation::find($recregid);
	 
	  $recmodel->name = $c_person;
	  $recmodel->phone = $recmobil;
	//  $recmodel->email = $recemail; 
	  $recmodel->organization_name = $org_name;
	  if($org_name !='' && $recmobil !='' && $c_person !='' ){
	  $recmodel->update();
	  //return redirect('recruiter_jobseeker_list')->with(['reced'=>"Data updated successfully"]);
	  return response()->json(['status' => 'Data is successfully updated']);
	}
	//  echo $recmodel->update();
	//  die();
	// print_r($recmodel->update());
	 //die();
	//return redirect(recuriter_jobseeker_list)->with(['status'=>"Data updated successfully"]);
	
  }
}
