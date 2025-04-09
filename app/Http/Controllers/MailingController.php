<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use DB;
use Mail;
use App\Mail\SendDailyMail;
use App\Mail\SendFundingMail;
use App\Mail\JobFundingMail;
use Carbon\Carbon;



class MailingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    
// Send daily email which is set in cron according to the subscribers status
    public function sendDailyEmail(Request $request){

        if(Auth::user()==''){
            return redirect('/');
        }elseif(Auth::user()!='' && Auth::user()->user_type=='admin'){

        $ids = $request->check;
        $matching_jobs = array();
        $matching_fundings = array();
        $dt = Carbon::now()->subDays(2);
        
        
        $all_emails = array();
        $job_type_counter = 0;
        $funding_type_counter = 0;
        $both_type_counter = 0;
		$total = 0;
        $email_counter=0;


        $subscriberData = DB::table('subscribers')->select('subscribers.id','users.email','users.email_verified_at','subscribers.country_id','job_type','experiance_id','users.name','subscribers.country_id_funding')->join('users','users.id','=','subscribers.user_id')->where('users.user_type','subscriber')->where('subscribers.status','1')->where('users.email_verified_at','!=','')->get();
        // ->where('users.email','kedar.dash@gmail.com')
        // ->where('users.email_verified_at','!=','')
        // dd($subscriberData);
        foreach ($subscriberData as $subscribers){
                $sub_status = DB::table('subscriber_users')->select('job_status','funding_status')->where('subscriber_id','=',$subscribers->id)->get();

                foreach($sub_status as $st){
                    $job_status = $st->job_status;
                    $funding_status = $st->funding_status;
                }

                // Both job and funding alert
                if(($job_status)=='1' && ($funding_status)=='1'){
                    $userss = array();
                    
                    $jobs = DB::table('jobposts')->select('jobposts.id','title','jobposts.country_id','jobposts.experiance_id','job_type','organizations.name as org_name','job_type','states.name as state_name','countries.name as count_name','experiances.name as exp_name','closing_date','jobposts.slug')->join('organizations','organizations.id','=','jobposts.organisation_id')->join('states','states.id','=','jobposts.state_id')->join('countries','countries.id','=','jobposts.country_id')->join('experiances','experiances.id','=','jobposts.experiance_id')->whereDate('jobposts.created_at', '>', $dt)->get();
                    
                    $category_data = DB::table('category_subscribers')->select('category_id')->where('subscriber_id',$subscribers->id)->get();
                    $category_arr = array();
                    foreach($category_data as $cat_data){
                    $category_arr[]=$cat_data->category_id;
                    }

                    foreach($jobs as $job){

                    $category_table = DB::table('category_jobposts')->select('category_id')->where('job_id',$job->id)->get();
                    $category_list = array() ;
                    foreach($category_table as $c_table){
                        $category_list[]=$c_table->category_id;
                    }
                    
                    
                    if($job->country_id == $subscribers->country_id && $job->job_type==$subscribers->job_type){
                    $counter = 0;

                    // if($job->experiance_id==$subscribers->experiance_id){
                    //     foreach($category_arr as $cat){
                    //         if(in_array($cat,$category_list)){
                    //             $counter++;
                    //         }
                    //     }
                    // }elseif($job->experiance_id=='0'){
                    //     foreach($category_arr as $cat){
                    //         if(in_array($cat,$category_list)){
                    //             $counter++;
                    //         }
                    //     }

                    // }
                    foreach($category_arr as $cat){
                        if(in_array($cat,$category_list)){
                            
                            $counter++;
                        }
                    }

                    $sub_status = DB::table('subscriber_users')->select('job_status')->where('subscriber_id',$subscribers->id)->get();

                    if($counter>0 && $sub_status[0]->job_status=='1'){
                        $matching_jobs[] = [
                            "title"=> $job->title,
                            "org_name"=> $job->org_name,
                            "state_name"=> $job->state_name,
                            "count_name"=> $job->count_name, 
                            "exp_name"=> $job->exp_name, 
                            "closing_date"=> $job->closing_date, 
                            "slug"=> $job->slug
                        ];
                    }
                    
                }
            }
            // dd($matching_jobs);

            $fundings = DB::table('fundings')->select('fundings.id','title','agencies.name as agency_name','closing_date','fundings.slug','works.name as work_area','fundings.work_id')->join('agencies','agencies.id','=','fundings.agency_id')->join('works','works.id','=','fundings.work_id')->whereDate('fundings.created_at', '>', $dt)->get();

                $work_data = DB::table('subscriber_works')->select('work_id')->where('subscriber_id',$subscribers->id)->get();
                foreach($work_data as $wok_d){
                    $work_arr []=$wok_d->work_id;
                }

                foreach($fundings as $job){
                
                $funding_country_obj = DB::table('country_fundings')->select('country_id')->where('funding_id',$job->id)->get();
                $funding_data =array();
                foreach($funding_country_obj as $funding_arr){
                $funding_data[]=$funding_arr->country_id;
                }

                
                // $fun_arr = DB::table('category_fundings')->select('category_id')->where('funding_id',$job->id)->get();
                // $fun_work=array();
                // foreach($fun_arr as $fff){
                //     $fun_work[]=$fff->category_id;
                // }

                // dd($funding_data, $subscribers->country_id_funding);
                
                if(in_array($subscribers->country_id_funding,$funding_data) ){
                    $counter = 0;
                    if(in_array($job->work_id,$work_arr)){
                        $counter++;
                    }
                    // dd($work_arr, $fun_work);
                    // foreach($work_arr as $wok){
                    //     // dd($request->work_id);
                    //     if(in_array($wok,$fun_work)){
                    //         $counter++;
                    //     }
                    // }
                    // dd($counter);
                    $sub_status = DB::table('subscriber_users')->select('funding_status')->where('subscriber_id',$subscribers->id)->get();
                   
                    if($counter>0 && $sub_status[0]->funding_status){
                    // dd($subscribers->email, $counter);
                    $fun_country = DB::table('country_fundings')->select('countries.name as count_name')->join('countries','countries.id','=','country_fundings.country_id')->where('funding_id',$job->id)->get();

                        $userss = [
                            "name"=>$subscribers->name,
                            'sub_id'=>$subscribers->id,
                            "count_name"=>$fun_country[0]->count_name
                        ];

                        
                        $matching_fundings[] = [
                            "title"=>$job->title,
                            "agency_name"=>$job->agency_name,
                            "count_name"=>$fun_country[0]->count_name,
                            "work_area"=>$job->work_area,
                            "closing_date"=>$job->closing_date,
                            "slug"=>$job->slug
                        ];
                    }
                }
                }
                if($matching_jobs!='' && count($matching_jobs)>0 && $matching_fundings!='' && count($matching_fundings)>0 && $userss!='' && count($userss)>0) {
                    $matching_jobs = array_unique($matching_jobs, SORT_REGULAR);
                    $matching_fundings = array_unique($matching_fundings, SORT_REGULAR);

                    // $limited_jobs=array();
                    // $limited_fundings=array();
                    // if(count($matching_jobs)>5){
                    //     $limited_jobs = array_slice($matching_jobs,0,5);
                    // }else{
                    //     $limited_jobs = $matching_jobs;
                    // }

                    // if(count($matching_fundings)>5){
                    //     $limited_fundings = array_slice($matching_fundings,0,5);
                    // }else{
                    //     $limited_fundings = $matching_fundings;
                    // }

                    
					$total=count($matching_fundings);
                    if($ids!=""){
                    if(in_array($subscribers->id,$ids)){
                    \Mail::to($subscribers->email)->send(new JobFundingMail($matching_fundings,$userss,$matching_jobs));
                        }
                    }
                    // $all_emails[] ="Both jobs and funding opportunity sent to ".$subscribers->email;
                    if(count($matching_jobs)==count($matching_fundings)){
                        $both_type_counter++;
                    }
                    $all_emails[] = [
                        "id"=>$subscribers->id,
                        "email"=>$subscribers->email,
                        "alert_type"=>"Job & Funding alert",
						"total"=>$total
                    ];
                }elseif($matching_jobs!='' && count($matching_jobs)>0  && $userss!='' && count($userss)>0){
                    $matching_jobs = array_unique($matching_jobs, SORT_REGULAR);
                    $limited_jobs=array();

                    if(count($matching_jobs)>5){
                            $limited_jobs = array_slice($matching_jobs,0,5);
                        }else{
                            $limited_jobs = $matching_jobs;
                        }

                    if($ids!=""){
                        if(in_array($subscribers->id,$ids)){
                            \Mail::to($subscribers->email)->send(new SendDailyMail($limited_jobs,$userss));
                            }
                        }
                    $job_type_counter++;
                    $all_emails[] = [
                        "id"=>$subscribers->id,
                        "email"=>$subscribers->email,
                        "alert_type"=>"Job alert",
						"total"=>$total
                    ];
                }elseif($matching_fundings!='' && count($matching_fundings)>0 && $userss!='' && count($userss)>0){
                    $matching_fundings = array_unique($matching_fundings, SORT_REGULAR);
                    // $limited_fundings=array();

                    // if(count($matching_fundings)>5){
                    //     $limited_fundings = array_slice($matching_fundings,0,5);
                    // }else{
                    //     $limited_fundings = $matching_fundings;
                    // }
                    if($ids!=""){
                        if(in_array($subscribers->id,$ids)){
                            \Mail::to($subscribers->email)->send(new SendFundingMail($matching_fundings,$userss));
                            }
                        }
                    $funding_type_counter++;
                    $all_emails[] = [
                        "id"=>$subscribers->id,
                        "email"=>$subscribers->email,
                        "alert_type"=>"Funding alert",
						"total"=>$total
                    ];
                }

                // Job alert
                }elseif(($job_status)=='1' && ($funding_status)=='0'){
                    $users = array();
                    
            
                    $jobs = DB::table('jobposts')->select('jobposts.id','title','jobposts.country_id','jobposts.experiance_id','job_type','organizations.name as org_name','job_type','states.name as state_name','countries.name as count_name','experiances.name as exp_name','closing_date','jobposts.slug')->join('organizations','organizations.id','=','jobposts.organisation_id')->join('states','states.id','=','jobposts.state_id')->join('countries','countries.id','=','jobposts.country_id')->join('experiances','experiances.id','=','jobposts.experiance_id')->whereDate('jobposts.created_at', '>', $dt)->get();
            
                    
                        $category_data = DB::table('category_subscribers')->select('category_id')->where('subscriber_id',$subscribers->id)->get();
                         $category_arr = array();
                         foreach($category_data as $cat_data){
                        $category_arr[]=$cat_data->category_id;
                         }
            
            
                        foreach($jobs as $job){
            
                        $category_table = DB::table('category_jobposts')->select('category_id')->where('job_id',$job->id)->get();
                        $category_list = array() ;

                        foreach($category_table as $c_table){
                            $category_list[]=$c_table->category_id;
                        }
            
                        if($job->country_id == $subscribers->country_id && $job->job_type==$subscribers->job_type){
                        $counter = 0;
                        foreach($category_arr as $cat){
                            if(in_array($cat,$category_list)){
                                $counter++;
                            }
                        }

                        // if($job->experiance_id==$subscribers->experiance_id){
                        //     foreach($category_arr as $cat){
                        //         if(in_array($cat,$category_list)){
                        //             $counter++;
                        //         }
                        //     }
                        // }elseif($job->experiance_id=='0'){
                        //     foreach($category_arr as $cat){
                        //         if(in_array($cat,$category_list)){
                        //             $counter++;
                        //         }
                        //     }
                        // }
            
                        $sub_status = DB::table('subscriber_users')->select('job_status')->where('subscriber_id',$subscribers->id)->get();
            
                        if($counter>0 && $sub_status[0]->job_status=='1'){
                            $users = [
                                "id"=>$subscribers->id,
                                "name"=>$subscribers->name,
                                "sub_id"=>$subscribers->id
                            ];


                            $matching_jobs[] = [
                                "title"=> $job->title,
                                "org_name"=> $job->org_name,
                                "state_name"=> $job->state_name,
                                "count_name"=> $job->count_name, 
                                "exp_name"=> $job->exp_name, 
                                "closing_date"=> $job->closing_date, 
                                "slug"=> $job->slug
                            ];
                        }
                        
                    }
                  }
                  if($matching_jobs!='' && count($matching_jobs)>0 && $users!='' && count($users)>0){
                    $matching_jobs = array_unique($matching_jobs, SORT_REGULAR);
					$total=count($matching_jobs);

                    // $limited_jobs=array();
                    // if(count($matching_jobs)>5){
                    //     $limited_jobs = array_slice($matching_jobs,0,5);
                    // }else{
                    //     $limited_jobs = $matching_jobs;
                    // }
                    
                    if($ids!=""){
                    if(in_array($subscribers->id,$ids)){
                    \Mail::to($subscribers->email)->send(new SendDailyMail($matching_jobs,$users));
                        }
                    }
                    // $all_emails[] ="Job alert sent to ".$subscribers->email;
                    $job_type_counter++; 
                    $all_emails[] = [
                        "id"=>$subscribers->id,
                        "email"=>$subscribers->email,
                        "alert_type"=>"Job alert",
						"total"=>$total
                    ];
                }


                // Funding alert
                }elseif(($job_status)=='0' && ($funding_status)=='1'){
                    $user = array();

                    $fundings = DB::table('fundings')->select('fundings.id','title','agencies.name as agency_name','closing_date','fundings.slug','works.name as work_area','fundings.work_id')->join('agencies','agencies.id','=','fundings.agency_id')->join('works','works.id','=','fundings.work_id')->whereDate('fundings.created_at', '>', $dt)->get();

                    $work_data = DB::table('subscriber_works')->select('work_id')->where('subscriber_id',$subscribers->id)->get();
                    foreach($work_data as $wok_d){
                        $work_arr []=$wok_d->work_id;
                    }

                    foreach($fundings as $job){
                    
                    $funding_country_obj = DB::table('country_fundings')->select('country_id')->where('funding_id',$job->id)->get();
                    $funding_data =array();
                    foreach($funding_country_obj as $funding_arr){
                    $funding_data[]=$funding_arr->country_id;
                    }


                    $fun_arr = DB::table('category_fundings')->select('category_id')->where('funding_id',$job->id)->get();
                    foreach($fun_arr as $fff){
                        $fun_work[]=$fff->category_id;
                    }
                    // dd($fun_work);
                    if(in_array($subscribers->country_id_funding,$funding_data) ){
                        $counter = 0;if(in_array($job->work_id,$work_arr)){
                            $counter++;
                        }

                        // foreach($work_arr as $wok){
                        //     if(in_array($wok,$fun_work)){
                        //         $counter++;
                        //     }
                        // }

                        $sub_status = DB::table('subscriber_users')->select('funding_status')->where('subscriber_id',$subscribers->id)->get();
                        // dd($sub_status);
                        if($counter>0 && $sub_status[0]->funding_status){

                        $fun_country = DB::table('country_fundings')->select('countries.name as count_name')->join('countries','countries.id','=','country_fundings.country_id')->where('funding_id',$job->id)->get();

                            $user = [
                                "name"=>$subscribers->name,
                                'sub_id'=>$subscribers->id,
                                "count_name"=>$fun_country[0]->count_name
                            ];

                            
                            $matching_fundings[] = [
                                "title"=>$job->title,
                                "agency_name"=>$job->agency_name,
                                "count_name"=>$fun_country[0]->count_name,
                                "work_area"=>$job->work_area,
                                "closing_date"=>$job->closing_date,
                                "slug"=>$job->slug
                            ];
                        }
                    }

                    }
                    if($matching_fundings!='' && count($matching_fundings)>0 && $user!='' && count($user)>0){
                        $matching_fundings = array_unique($matching_fundings, SORT_REGULAR);
						$total=count($matching_fundings);

                        // $limited_fundings=array();

                        // if(count($matching_fundings)>5){
                        //     $limited_fundings = array_slice($matching_fundings,0,5);
                        // }else{
                        //     $limited_fundings = $matching_fundings;
                        // }
                        if($ids!=""){
                            if(in_array($subscribers->id,$ids)){
                            \Mail::to($subscribers->email)->send(new SendFundingMail($matching_fundings,$user));
                            }
                        }
                        // $all_emails[] ="Funding alert sent to ".$subscribers->email;
                        $funding_type_counter++;
                        $all_emails[] = [
                            "id"=>$subscribers->id,
                            "email"=>$subscribers->email,
                            "alert_type"=>"Funding alert",
							"total"=>$total
                        ];
                    }
                }
        
        }
        return view('mail.total-email-sent', compact('all_emails'))->with('no',1)->with('job_c',$job_type_counter)->with('fund_c',$funding_type_counter)->with('both_c',$both_type_counter);
    }else{
        return redirect('/');
    }
}



    public function ClickHereToSendMail(Request $request){
            if($request->check!=''){
            $sub_ids = $request->check;
            
 
            $matching_jobs = array();
            $matching_fundings = array();
            $user = array();
            $users = array();
            $userss = array();
            $all_emails = array();
            $email_counter=0;
    
    
            $subscriberData = DB::table('subscribers')->select('subscribers.id','users.email','subscribers.country_id','job_type','experiance_id','users.name','subscribers.country_id_funding')->join('users','users.id','=','subscribers.user_id')->where('users.user_type','subscriber')->where('subscribers.status','1')->whereIn('subscribers.id',$sub_ids)->get();
            // dd($subscriberData);
    
            foreach ($subscriberData as $subscribers){
                    $sub_status = DB::table('subscriber_users')->select('job_status','funding_status')->where('subscriber_id','=',$subscribers->id)->get();
    
                    foreach($sub_status as $st){
                        $job_status = $st->job_status;
                        $funding_status = $st->funding_status;
                    }
    
                    // Both job and funding alert
                    if(($job_status)=='1' && ($funding_status)=='1'){
                        
                        $jobs = DB::table('jobposts')->select('jobposts.id','title','jobposts.country_id','jobposts.experiance_id','job_type','organizations.name as org_name','job_type','states.name as state_name','countries.name as count_name','experiances.name as exp_name','closing_date','jobposts.slug')->join('organizations','organizations.id','=','jobposts.organisation_id')->join('states','states.id','=','jobposts.state_id')->join('countries','countries.id','=','jobposts.country_id')->join('experiances','experiances.id','=','jobposts.experiance_id')->whereDate('jobposts.created_at', '=', date("Y-m-d"))->get();
                        // dd($jobs);
    
                        $category_data = DB::table('category_subscribers')->select('category_id')->where('subscriber_id',$subscribers->id)->get();
                        $category_arr = array();
                        foreach($category_data as $cat_data){
                        $category_arr[]=$cat_data->category_id;
                        }
    
                        foreach($jobs as $job){
    
                        $category_table = DB::table('category_jobposts')->select('category_id')->where('job_id',$job->id)->get();
                        $category_list = array() ;
                        foreach($category_table as $c_table){
                            $category_list[]=$c_table->category_id;
                        }
                    
                        if($job->country_id == $subscribers->country_id && $job->job_type==$subscribers->job_type){
                        $counter = 0;
    
                        // if($job->experiance_id==$subscribers->experiance_id){
                        //     foreach($category_arr as $cat){
                        //         if(in_array($cat,$category_list)){
                        //             $counter++;
                        //         }
                        //     }
                        // }elseif($job->experiance_id=='0'){
                        //     foreach($category_arr as $cat){
                        //         if(in_array($cat,$category_list)){
                        //             $counter++;
                        //         }
                        //     }
    
                        // }
                        foreach($category_arr as $cat){
                            if(in_array($cat,$category_list)){
                                $counter++;
                            }
                        }
    
                        $sub_status = DB::table('subscriber_users')->select('job_status')->where('subscriber_id',$subscribers->id)->get();
    
                        if($counter>0 && $sub_status[0]->job_status=='1'){
                            $matching_jobs[] = [
                                "title"=> $job->title,
                                "org_name"=> $job->org_name,
                                "state_name"=> $job->state_name,
                                "count_name"=> $job->count_name, 
                                "exp_name"=> $job->exp_name, 
                                "closing_date"=> $job->closing_date, 
                                "slug"=> $job->slug
                            ];
                        }
                        
                    }
                }
    
                $fundings = DB::table('fundings')->select('fundings.id','title','agencies.name as agency_name','closing_date','fundings.slug','works.name as work_area')->join('agencies','agencies.id','=','fundings.agency_id')->join('works','works.id','=','fundings.work_id')->whereDate('fundings.created_at', '=', date("Y-m-d"))->get();
    
                    $work_data = DB::table('subscriber_works')->select('work_id')->where('subscriber_id',$subscribers->id)->get();
                    foreach($work_data as $wok_d){
                        $work_arr []=$wok_d->work_id;
                    }
    
                    foreach($fundings as $job){
                    $funding_country_obj = DB::table('country_fundings')->select('country_id')->where('funding_id',$job->id)->get();
                    $funding_data =array();
                    foreach($funding_country_obj as $funding_arr){
                    $funding_data[]=$funding_arr->country_id;
                    }
    
    
                    $fun_arr = DB::table('category_fundings')->select('category_id')->where('funding_id',$job->id)->get();
                    foreach($fun_arr as $fff){
                        $fun_work[]=$fff->category_id;
                    }
    
                    if(in_array($subscribers->country_id_funding,$funding_data) ){
                        $counter = 0;
                        foreach($work_arr as $wok){
                            // dd($request->work_id);
                            if(in_array($wok,$fun_work)){
                                $counter++;
                            }
                        }
    
                        $sub_status = DB::table('subscriber_users')->select('funding_status')->where('subscriber_id',$subscribers->id)->get();
                        // dd($sub_status);
                        if($counter>0 && $sub_status[0]->funding_status){

                        $fun_country = DB::table('country_fundings')->select('countries.name as count_name')->join('countries','countries.id','=','country_fundings.country_id')->where('funding_id',$job->id)->get();

                            $userss = [
                                "name"=>$subscribers->name,
                                'sub_id'=>$subscribers->id,
                                "count_name"=>$fun_country[0]->count_name
                            ];
    
                            
                            $matching_fundings[] = [
                                "title"=>$job->title,
                                "agency_name"=>$job->agency_name,
                                "count_name"=>$fun_country[0]->count_name,
                                "work_area"=>$job->work_area,
                                "closing_date"=>$job->closing_date,
                                "slug"=>$job->slug
                            ];
                        }
                    }
                    }
                    if($matching_jobs!='' && count($matching_jobs)>0 && $matching_fundings!='' && count($matching_fundings)>0 && $userss!='' && count($userss)>0){
                        $matching_jobs = array_unique($matching_jobs, SORT_REGULAR);
                        $matching_fundings = array_unique($matching_fundings, SORT_REGULAR);
                        dd('bye');
                        \Mail::to($subscribers->email)->send(new JobFundingMail($matching_fundings,$userss,$matching_jobs));
                        // $all_emails[] ="Both jobs and funding opportunity sent to ".$subscribers->email;
                        $email_counter++;

                    }elseif($matching_jobs!='' && count($matching_jobs)>0  && $userss!='' && count($userss)>0){

                        $matching_jobs = array_unique($matching_jobs, SORT_REGULAR);
                        \Mail::to($subscribers->email)->send(new SendDailyMail($matching_jobs,$user));
                        $email_counter++;
                        
                    }elseif($matching_fundings!='' && count($matching_fundings)>0 && $userss!='' && count($userss)>0){

                        $matching_fundings = array_unique($matching_fundings, SORT_REGULAR);
                        \Mail::to($subscribers->email)->send(new SendFundingMail($matching_fundings,$user));
                        $email_counter++;
                    }
    
                    // Job alert
                    }elseif(($job_status)=='1' && ($funding_status)=='0'){
    
                        
                
                        $jobs = DB::table('jobposts')->select('jobposts.id','title','jobposts.country_id','jobposts.experiance_id','job_type','organizations.name as org_name','job_type','states.name as state_name','countries.name as count_name','experiances.name as exp_name','closing_date','jobposts.slug')->join('organizations','organizations.id','=','jobposts.organisation_id')->join('states','states.id','=','jobposts.state_id')->join('countries','countries.id','=','jobposts.country_id')->join('experiances','experiances.id','=','jobposts.experiance_id')->whereDate('jobposts.created_at', '=', date("Y-m-d"))->get();
                       // dd($jobs);
                            $category_data = DB::table('category_subscribers')->select('category_id')->where('subscriber_id',$subscribers->id)->get();
                             $category_arr = array();
                             foreach($category_data as $cat_data){
                            $category_arr[]=$cat_data->category_id;
                             }
                
                
                            foreach($jobs as $job){
                
                            $category_table = DB::table('category_jobposts')->select('category_id')->where('job_id',$job->id)->get();
                            $category_list = array() ;

                            foreach($category_table as $c_table){
                                $category_list[]=$c_table->category_id;
                            }
                            // dd($job->country_id,$subscribers->country_id, $job->job_type, $subscribers->job_type);
                            if($job->country_id == $subscribers->country_id && $job->job_type==$subscribers->job_type){
                            $counter = 0;
                            foreach($category_arr as $cat){
                                if(in_array($cat,$category_list)){
                                    $counter++;
                                }
                            }
                            
                            // if($job->experiance_id==$subscribers->experiance_id){
                            //     foreach($category_arr as $cat){
                            //         if(in_array($cat,$category_list)){
                            //             $counter++;
                            //         }
                            //     }
                            // }elseif($job->experiance_id=='0'){
                            //     foreach($category_arr as $cat){
                            //         if(in_array($cat,$category_list)){
                            //             $counter++;
                            //         }
                            //     }
                            // }
                
                            $sub_status = DB::table('subscriber_users')->select('job_status')->where('subscriber_id',$subscribers->id)->get();
                
                            if($counter>0 && $sub_status[0]->job_status=='1'){
                                $users = [
                                    "name"=>$subscribers->name,
                                    "sub_id"=>$subscribers->id
                                ];


                                $matching_jobs[] = [
                                    "title"=> $job->title,
                                    "org_name"=> $job->org_name,
                                    "state_name"=> $job->state_name,
                                    "count_name"=> $job->count_name, 
                                    "exp_name"=> $job->exp_name, 
                                    "closing_date"=> $job->closing_date, 
                                    "slug"=> $job->slug
                                ];
                            }
                            
                        }
                      }
                    //   dd($matching_jobs);
                      if($matching_jobs!='' && count($matching_jobs)>0 && $users!='' && count($users)>0){
                      dd($subscribers->email);
                        $matching_jobs = array_unique($matching_jobs, SORT_REGULAR);
                        \Mail::to($subscribers->email)->send(new SendDailyMail($matching_jobs,$users));
                        $email_counter++;
 
                        $all_emails[] = [
                            "email"=>$subscribers->email,
                            "job_type"=>"Job alert"
                        ];
                    }
    
                    // Funding alert
                    }elseif(($job_status)=='0' && ($funding_status)=='1'){
    
                        $fundings = DB::table('fundings')->select('fundings.id','title','agencies.name as agency_name','closing_date','fundings.slug','works.name as work_area')->join('agencies','agencies.id','=','fundings.agency_id')->join('works','works.id','=','fundings.work_id')->whereDate('fundings.created_at', '=', date("Y-m-d"))->get();
    
                        $work_data = DB::table('subscriber_works')->select('work_id')->where('subscriber_id',$subscribers->id)->get();
                        foreach($work_data as $wok_d){
                            $work_arr []=$wok_d->work_id;
                        }
    
                        foreach($fundings as $job){
                        
                        $funding_country_obj = DB::table('country_fundings')->select('country_id')->where('funding_id',$job->id)->get();
                        $funding_data =array();
                        foreach($funding_country_obj as $funding_arr){
                        $funding_data[]=$funding_arr->country_id;
                        }
    
    
                        $fun_arr = DB::table('category_fundings')->select('category_id')->where('funding_id',$job->id)->get();
                        foreach($fun_arr as $fff){
                            $fun_work[]=$fff->category_id;
                        }
                        // dd($fun_work);
                        if(in_array($subscribers->country_id_funding,$funding_data) ){
                            $counter = 0;
                            foreach($work_arr as $wok){
                                if(in_array($wok,$fun_work)){
                                    $counter++;
                                }
                            }
    
                            $sub_status = DB::table('subscriber_users')->select('funding_status')->where('subscriber_id',$subscribers->id)->get();
                            // dd($sub_status);
                            if($counter>0 && $sub_status[0]->funding_status){
    
                            $fun_country = DB::table('country_fundings')->select('countries.name as count_name')->join('countries','countries.id','=','country_fundings.country_id')->where('funding_id',$job->id)->get();
    
                                $user = [
                                    "name"=>$subscribers->name,
                                    'sub_id'=>$subscribers->id,
                                    "count_name"=>$fun_country[0]->count_name
                                ];
    
                                
                                $matching_fundings[] = [
                                    "title"=>$job->title,
                                    "agency_name"=>$job->agency_name,
                                    "count_name"=>$fun_country[0]->count_name,
                                    "work_area"=>$job->work_area,
                                    "closing_date"=>$job->closing_date,
                                    "slug"=>$job->slug
                                ];
                            }
                        }
    
                        }
                        if($matching_fundings!='' && count($matching_fundings)>0 && $user!='' && count($user)>0){
                            dd('hi');
                            $matching_fundings = array_unique($matching_fundings, SORT_REGULAR);
                            \Mail::to($subscribers->email)->send(new SendFundingMail($matching_fundings,$user));
                            $email_counter++;
                            // $all_emails[] ="Funding alert sent to ".$subscribers->email;
                            $all_emails[] = [
                                "email"=>$subscribers->email,
                                "job_type"=>"Funding alert"
                            ];
                        }
                    }
            }
        }else{
            return redirect()->back()->with(["status"=>"Please select atleast one item"]);
        }
        if($email_counter>0){
            return redirect()->back()->with(["status"=>"Emails have dispatched successfully"])->with("counter",$email_counter);
        }else{
            return redirect()->back()->with(["status"=>"Please check, we are not able to send any emails"]);
        }
            
        }
    
    


}
