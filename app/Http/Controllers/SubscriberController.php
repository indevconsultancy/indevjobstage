<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use App\Models\Experiance;
use App\Models\Category;
use App\Models\Country;
use App\Models\Work;
use App\Models\User;
use App\Models\Subscriber;
use App\Models\CategorySubscriber;
use App\Models\SubscriberWork;
use Carbon\Carbon;
use App\Models\Jobpost;
use App\Jobs\SendDailyMail;
use DB;
use Session;

class SubscriberController extends Controller
{

    public function account(){
        $experiances = Experiance::where('status','=','1')->get();
        $work = Work::where('status','=','1')-> orderBy('name','asc')->get();
        $category = Category::where('status','=','1')->orderBy('name','asc')->get();
        $country = Country::where('status','=','1')->get();
        // $userdata = User::where('id',Auth::user()->id)->first();
        $userdata = DB::table('users')->select('*','countries.name as country_name')->join('countries','countries.id','=','users.country_id')->where('users.id',Auth::user()->id)->first();
        $subscriber = DB::table('subscribers')->select('subscribers.id','countries.name','users.phone','users.email','job_type','funding_type','subscribers.country_id','subscribers.country_id_funding','experiance_id')->join('users','users.id','=','subscribers.user_id')->join('countries','countries.id','=','subscribers.country_id')->where('user_id',Auth::user()->id)->first();
        $sub_work = DB::table('subscriber_works')->select('work_id')->where('subscriber_id',$subscriber->id)->get();
        $sub_cat = DB::table('category_subscribers')->select('category_id')->where('subscriber_id',$subscriber->id)->get();
        $sub_status = DB::table('subscriber_users')->select('job_status','funding_status')->where('subscriber_id',$subscriber->id)->get();
      
        return view('front.subscriber-account',compact('experiances','work','category','country','userdata','subscriber','sub_work','sub_cat','sub_status'));
       }

       public function update( Request $request){

          $id = $request->input('hd');

         if(isset($_REQUEST['job_submit'])){

          DB::table('subscribers')
          ->where('id',$id)
          ->update([
              "country_id"=>$request->country_id_job,
              "experiance_id"=>$request->experiance_id
          ]);
          $skills = $request->skill_set;
          if($skills!=''){
            DB::table('category_subscribers')
              ->where('subscriber_id',$id)
              ->delete();

            foreach($skills as $sk){
              DB::table('category_subscribers')
              ->insert([
                  "subscriber_id"=>$id,
                  "category_id"=>$sk
              ]);
            }
          }
         }

         if(isset($_REQUEST['funding_submit'])){
          DB::table('subscribers')
          ->where('id',$id)
          ->update([
              "country_id_funding"=>$request->country_id_funding,
          ]);
          $works = $request->work_area;
          if($works!=''){
            DB::table('subscriber_works')
              ->where('subscriber_id',$id)
              ->delete();

            foreach($works as $wk){
              DB::table('subscriber_works')
              ->insert([
                  "subscriber_id"=>$id,
                  "work_id"=>$wk
              ]);
            }
          }
         }

           return redirect()->back()->with('status', ' Job Alert Subscription Updated!');

       }

    public function senddailymail(){
            $subscriber = Subscriber::where('status',1)->whereDate('mail_sent_on','!=',Carbon::today())->with('User');

            foreach($subscriber as $subscriberdata){
              if($subscriberdata->id>0){
                dispatch( new SendDailyMail($subscriberdata->id) )->delay(5);
              }
           }
        }


    public function updateSub($id){
      $update_sub =  DB::update('update subscriber_users set job_status = "0" where subscriber_id = ?',[$id]);
      return redirect()->back()->with(["status"=>"You have successfully unsubscribed the job alert. "]);
    }

    public function updateUnsub($id){
      $update_sub =  DB::update('update subscriber_users set job_status = "1" where subscriber_id = ?',[$id]);
      return redirect()->back()->with(["status"=>"You have successfully subscribed the job alert. Please select the required country and skill sets from the Edit Subscription button below to receive notifications."]);
    }

    public function fundingUnsub($id){
      $update_sub =  DB::update('update subscriber_users set funding_status = "0" where subscriber_id = ?',[$id]);
      return redirect()->back()->with(["status"=>"You have successfully unsubscribed the funding alert."]);
    }

    public function fundingSub($id){
      $update_sub =  DB::update('update subscriber_users set funding_status = "1" where subscriber_id = ?',[$id]);
      return redirect()->back()->with(["status"=>"You have successfully subscribed the funding alert. Please select the required country and work area from the Edit Subscription button below to receive notifications."]);
    }

    public function unsubJob($id){
      $update_sub =  DB::update('update subscriber_users set job_status = "0" where subscriber_id = ?',[$id]);
      return view('front.unsubscribe-account');
    }

    public function unsubFunding($id){
      $update_sub =  DB::update('update subscriber_users set funding_status = "0" where subscriber_id = ?',[$id]);
      return view('front.unsubscribe-account');
    }

}
