<?php

namespace App\Http\Controllers;
use App\Models\State;
use App\Models\Jobseeker;
use Illuminate\Http\Request;
use App\Models\Country;
use App\Models\Sponsor;
use App\Models\Subject;
use App\Models\Duration_category;
use App\Models\Duration;
use App\Models\Responsible;
use App\Models\Scholarship;
use App\Models\Scholarship_country;
use App\Models\Scholarship_duration;
use App\Models\Scholarship_qualification;
use App\Models\Scholarship_responsible;
use App\Models\Scholarship_sponsor;
use App\Models\Scholarship_subject;
use App\Models\Course;
use Illuminate\Pagination\Paginator;


use App\Models\User;
use Mail;
// use Requests;
use App\Mail\JobbseekerMail;
use App\Mail\JobseekerReg;
use DB;
use Session;
use Auth;
class ScholarshipController extends Controller
{
    /**ScholarshipController
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
	 public function home(Request $request)
	 {	
		$cours = Course::orderBy('qualification_name')->where('status','=','1')->get();
		$country = Country::where('status','=','1')->get();
		$usersSql = DB::table('scholarships')
            ->select('scholarships.slug','scholarships.scholarship_id','scholarships.scholarship_name','scholarships.eligibility','scholarships.description','scholarships.amount','scholarships.responsible_id');
            $usersSql->where('scholarships.status','=','1');
		$users = $usersSql->get();
		$arrdata = json_decode(json_encode($users), true);
		foreach($arrdata as $arrdatak)
		{
		    $scholarships_id[]=$arrdatak['scholarship_id'];
		}
		$country_list = array();
		foreach($scholarships_id as $id){
		$contr = DB::table('scholarship_countries')
		->select('scholarship_countries.country_id')
		->where('scholarship_id','=',$id)
		->get();
		$country_list[] = $contr[0]->country_id;
		}
		 $total_coun =array();
		foreach($country_list as $count_id){
	     $country = DB::table('countries')
            ->select('countries.id','countries.name')
           ->where('countries.id','=',$count_id)
            ->get();
		$total_coun[]=[
			"name"=>$country[0]->name,
			"country_id"=>$country[0]->id
		];
		}
		$total_coun = array_unique($total_coun, SORT_REGULAR);
		array_multisort($total_coun, SORT_ASC, $total_coun);
	    return view('front.scholarship.international-development-study',compact('users','cours','country','total_coun'));
       }
    public function index(Request $request)
    {
		 $course = Course::where('status','=','1')->get();
		 $responsible_name = Responsible::where('status','=','1')->get();
		 $duration_category = Duration_category::where('status','=','1')->get();
		 $subject_name = Subject::where('status','=','1')->get();
		 $sponsor_name = Sponsor::where('status','=','1')->get();
		 $country = Country::where('status','=','1')->get();
		return view('front.scholarship.add-international-funding-agency',compact('country','sponsor_name','subject_name','duration_category','responsible_name','course'));
        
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
		  
	}
		
    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($scholarship_id)
    {
		
		$users = DB::table('scholarships')
		->select('scholarships.scholarship_id','scholarships.scholarship_name','scholarships.eligibility','scholarships.description','scholarships.amount','scholarships.responsible_id','scholarships.source_url','scholarships.eligibility','scholarships.eligible_country','scholarships.app_sel_procedure','scholarships.document','scholarships.date_deadlines')
		->where('scholarships.slug','=',$scholarship_id)
		->get();
		$arrdata = json_decode(json_encode($users), true);
		foreach($arrdata as $arrdatak)
		{
		    $scholarship_id=$arrdatak['scholarship_id'];
		}
		$duration = DB::table('scholarship_durations')
		->select('durations.duration_category_id','durations.duration_value')
		->join('durations','scholarship_durations.duration_id','=','durations.duration_id','left')
		->where('scholarship_id','=',$scholarship_id)
		->get();
		 $duratcatid= $duration[0]->duration_category_id;
		$durationcatnm = DB::table('duration_categories')
		->select('duration_categories.duration_category_name')
		->where('duration_category_id','=',$duratcatid)
		->get();
		$course = DB::table('scholarship_qualifications')
		->select('scholarship_qualifications.qualification_id')
		->where('scholarship_id','=',$scholarship_id)
		->get();
		$coureselist =array();
		foreach($course as $c){
			$coursename=DB::table('courses')
			->select('qualification_name')
			->where('qualification_id','=',$c->qualification_id)
			->get();
			$coureselist[]=$coursename[0]->qualification_name;
			
		}
		$c_name=implode(" ,",$coureselist);
		$country = DB::table('scholarship_countries')
		->select('scholarship_countries.country_id')
		->where('scholarship_id','=',$scholarship_id)
		->get();
		$countrytlist =array();
		foreach($country as $cn){
			$countryname=DB::table('countries')
			->select('name')
			->where('id','=',$cn->country_id)
			->get();
			$countrytlist[]=$countryname[0]->name;
			
		}
		$cn_name=implode(" ,",$countrytlist);
		$subject = DB::table('scholarship_subjects')
		->select('scholarship_subjects.subject_id')
		->where('scholarship_id','=',$scholarship_id)
		->get();
		$subjectlist =array();
		foreach($subject as $sub){
			$subjectname=DB::table('subjects')
			->select('subject_name')
			->where('subject_id','=',$sub->subject_id)
			->get();
			$subjectlist[]=$subjectname[0]->subject_name;
					}
		$sub_name=implode(" ,",$subjectlist);
		$sponser = DB::table('scholarship_sponsors')
		->select('scholarship_sponsors.sponsor_id')
		->where('scholarship_id','=',$scholarship_id)
		->get();
		$sponser_list=[];
		foreach($sponser as $sp){
			$sponsername=DB::table('sponsors')
			->select('sponsor_name')
			->where('sponsor_id','=',$sp->sponsor_id)
			->get();
			$sponser_list[]=$sponsername[0]->sponsor_name;
			
		}
		$spon_name=implode(" ,",$sponser_list);
		
		
	return view('front.scholarship.chevening-scholarship',compact('users','duration','durationcatnm'))->with("course_name",$c_name)->with("country_name",$cn_name)->with("subj_name",$sub_name)->with("spons_name",$spon_name);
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
        //
		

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
