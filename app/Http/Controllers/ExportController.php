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
class ExportController extends Controller
{
    /**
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
		return view('front.scholarship.export',compact('users','cours','country','total_coun'));
    }
    public function index(Request $request)
    {
      //dd("hii");
	 // $cours = Course::orderBy('qualification_name')->where('status','=','1')->get();
		// $country = Country::where('status','=','1')->get();
		$usersSql = DB::table('scholarships')
            ->select('scholarships.slug','scholarships.scholarship_id','scholarships.scholarship_name','scholarships.eligibility','scholarships.description','scholarships.amount','scholarships.responsible_id');
            $usersSql->where('scholarships.status','=','1');
		$users = $usersSql->get();
		
        $filename = 'Scholership'.date('Ymd').'.csv'; 
	   header('Content-Encoding: UTF-8');
	   header('Content-type: text/csv; charset=UTF-8');
       header("Content-Description: File Transfer"); 
       header("Content-Disposition: attachment; filename=$filename"); 
       header("Content-Type: application/csv; ");
	   echo "\xEF\xBB\xBF";
       $file = fopen('php://output', 'w');
     
       $header = array("Scholarship Name","Eligibility","Description","App_sel_procedure","Documents","Date and Deadline","Amount","Country Name","Durations","Subject" ,"Sponser","Courese","Source"); 
     
       fputcsv($file, $header);
       foreach ($users as $key=>$line){ 
         fputcsv($file,$line); 
       }
       fclose($file); 
       exit; 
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
