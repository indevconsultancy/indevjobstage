<?php

namespace App\Http\Controllers;
use App\Models\State;
use App\Models\Jobseeker;
use App\Models\recruiter_registation;
use Illuminate\Http\Request;
use App\Models\Country;
use App\Models\JobseekerType;
use App\Models\User;
use App\Models\Category;
use App\Models\Experiance;
use App\Models\CategoryJobseeker;
use Illuminate\Support\Facades\Hash;
use App\Mail\RecruiterCredMail;
use App\Mail\RecruiterapproveMail;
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
use Illuminate\Support\Facades\URL;
use Carbon\Carbon;
class AdminRecuriterController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
   $country = Country::where('status','=','1')->orderBy('name','asc')->get();
		$usersSql = DB::table('recruiter_registations')
			->join('countries','recruiter_registations.country_id','=','countries.id','inner')
			->select('recruiter_registations.id','recruiter_registations.name','organization_name','email','phone','country_id','approved_status','recruiter_registations.status','countries.name as country_name')
			->where('recruiter_registations.status','=','1')->orderBy('recruiter_registations.id', 'DESC');
		//	->get();
		  if($request->country>0){
            $cid = $request->country;
            $usersSql = $usersSql->where('recruiter_registations.country_id',$cid);
            }
		 if($request->status>0){
            $sid = $request->status;
            $usersSql = $usersSql->where('recruiter_registations.approved_status',$sid);
            }
			$recuriter = $usersSql->paginate(10);
			
      //
        return view('admin.recuriter.recuriter-list',compact('recuriter','country'));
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
	public function statusChange(Request $request)
	{
			recruiter_registation::where('id', $request->id)->update(['approved_status' => $request->status]);
			$id=$request->id;
			
		$recuriter = DB::table('recruiter_registations')->select('id','name','organization_name','email','phone','country_id','approved_status','recruiter_registations.status','user_id')
			->where('recruiter_registations.id','=',$id)
			->get();
			$name=$recuriter[0]->name;
			$email=$recuriter[0]->email;
			$old_uid=$recuriter[0]->organization_name;
			$ap_status=$recuriter[0]->approved_status;
			$user_id=$recuriter[0]->user_id;
			$data=[
			"name"=>$name,
			"email"=>$email,
			"user_id"=>encrypt($user_id)
			]; 
            $user_id = encrypt($user_id);
            $url = URL::temporarySignedRoute( 
                'recruiter-change-password', now()->addMinutes(60), ['id'=>$user_id]
            );
			if($ap_status == '1'){
			// \Mail::to($recuriter['email'])->send(new RecruiterCredMail($data));
			 \Mail::to($email)->send(new RecruiterapproveMail($data,$url));
			}
	}
}
