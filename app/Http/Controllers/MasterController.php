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
use App\Mail\JobbseekerMail;
use App\Mail\JobseekerReg;
use DB;
use Session;
use Auth;
class MasterController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
     public function index(Request $request) {
		 //echo $request->scholarship_id;
		 $clountry_id=$request->country_id;
		  $course_id=$request->course; 
		  $sch_id=$request->scholarship_id;
		  
		  $scholarshipid =array();
            if($clountry_id!="")
    		{
    	//	$scolrships = DB::select( DB::raw(" SELECT GROUP_CONCAT(DISTINCT(scholarship_id)) as scholarshipid FROM `scholarship_countries` WHERE  country_id='".$clountry_id."' ") );
    		$scolrships = \DB::select(" SELECT GROUP_CONCAT(DISTINCT(scholarship_id)) as scholarshipid FROM `scholarship_countries` WHERE  country_id='".$clountry_id."' " );
    	  
    		$scholarshipid = $scolrships[0]->scholarshipid;
    		$scholarshipidArr = explode(",",$scholarshipid);
    	//	echo " SELECT GROUP_CONCAT(DISTINCT(name)) as countryname FROM `countries` WHERE  id in ($clountry_id) ";
    		//die();
    		$countryname = \DB::select(" SELECT GROUP_CONCAT(DISTINCT(name)) as countryname FROM `countries` WHERE  id in ($clountry_id) ");
    	    $countrynamedata = $countryname[0]->countryname;
    	    }
			// $countrynamedata = $countryname[0]->countryname;
    	    $scholarshipcorse =array();
    	    if($course_id!="")
    	    {
    		 $scolrships = DB::select( DB::raw("SELECT GROUP_CONCAT(DISTINCT(scholarship_id)) as scholarshipcorsekk FROM `scholarship_qualifications` WHERE  qualification_id='".$course_id."' ") );
    	 	 $scholarshipcorse = $scolrships[0]->scholarshipcorsekk;
    	 	 $scholarshipidCrr= explode(",", $scholarshipcorse);
    	 	 
    	 	 $courcename = \DB::select("SELECT GROUP_CONCAT(DISTINCT(qualification_name)) as courcename FROM `courses` WHERE  qualification_id in ($course_id) ");
    	     $courcenamedata = $courcename[0]->courcename;
    		}
    //      $cours = Course::where('status','=','1')->get();
    // 		$country = Country::where('status','=','1')->get();
    		$usersSql = DB::table('scholarships')
            ->select('scholarships.scholarship_id','scholarships.slug','scholarships.scholarship_name','scholarships.eligibility','scholarships.description','scholarships.amount','scholarships.responsible_id');
			if($clountry_id!=""){
				 $usersSql->whereIn('scholarships.scholarship_id', $scholarshipidArr);
			}
			if($course_id!=""){
				 $usersSql->whereIn('scholarships.scholarship_id', $scholarshipidCrr);
			}
			if($sch_id!=""){
            //$usersSql->where("scholarships.scholarship_name", '%".$sname."%');
			 $usersSql->where("scholarship_name", "LIKE", $sch_id . "%")->get();
            }
			$usersSql->where('scholarships.status','=','1');
			
			$users = $usersSql->get();  
			$array = json_decode(json_encode($users), true);
			
		foreach($array as $userdata)
		{
		    if($course_id=="")
		    {
		     $selqpid = DB::select( DB::raw(" SELECT GROUP_CONCAT(DISTINCT(qualification_id)) as scholarshipcorse FROM `scholarship_qualifications` WHERE  scholarship_id='".$userdata['scholarship_id']."' ") );
    	     $concatqpid = $selqpid[0]->scholarshipcorse;
    	 	 $courcename = \DB::select(" SELECT GROUP_CONCAT(DISTINCT(qualification_name)) as courcename FROM `courses` WHERE  qualification_id in ($concatqpid) ");
    	     $courcenamedata = $courcename[0]->courcename;
		    }
		    if($clountry_id=="")
		    {
		     $scolrships = \DB::select("SELECT GROUP_CONCAT(DISTINCT(country_id)) as scholarshipcntryid FROM `scholarship_countries` WHERE  scholarship_id='".$userdata['scholarship_id']."' " );
    	     $scholarshipid = $scolrships[0]->scholarshipcntryid;
    	    
    		 $countryname = \DB::select("SELECT GROUP_CONCAT(DISTINCT(name)) as countryname FROM `countries` WHERE  id in ($scholarshipid) ");
    	     $countrynamedata = $countryname[0]->countryname;
		    }
		   ?>
		    <tr>
		        <td><?=$userdata['scholarship_name'];?></td>
		        <td><?=$courcenamedata;?></td>
		        <td><?=$countrynamedata;?></td>
		        <td><a class="btn btn-secondary"href="<?= url('/scholarship/')."/".$userdata['slug'];?>" >view Details</a></td>
		    </tr>
		    <?php
		}
	    //return view('front.scholarship.international-development-study',compact('users','cours','country'));
        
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
    public function show($id)
    {
        //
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
