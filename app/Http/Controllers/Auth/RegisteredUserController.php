<?php

namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Support\Facades\DB;
use App\Models\Subscriber;
use App\Models\CategorySubscriber;
use App\Models\SubscriberWork;
use App\Models\SubscriberUser;
use App\Mail\ThanksMail;
use Session;
use Crypt;
class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request)
    {
    //    dd($request->country_id);

            $exist_users = DB::table('users')->select('email')->get();
                
            foreach($exist_users as $email){
                if($email->email == $request->email){
                return redirect()->back()->with(['status'=>"User with this email is already exist"]);	
                }
            }
            $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'string', 'email', 'max:255'],
                'password' => ['required', Rules\Password::defaults()],
                'user_type'=>'required',
                'phone'=>'required|min:10',
                'country_id'=>'required',
                // 'job_type'=>'required',
                // 'funding_type'=>'required',
                // 'skill_set'=>'required',
                // 'work_area'=>'required'
            ]);
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'user_type' => $request->user_type,
                'country_id' => $request->country_id,
                'password' => Hash::make($request->password),
            ]);
            // dd($request->user_type);

            $id = $user->id;

            $Subscriber = Subscriber::create([
                'user_id' => $user->id,
                'country_id' => $request->country_id_job,
                'experiance_id' => $request->experiance_id,
                'job_type' => $request->job_type,
                'funding_type' => $request->funding_type,
                'country_id_funding'=>$request->country_id_funding
            ]);

          if($request->job_type!='' && $request->funding_type!=''){
            DB::insert('insert into subscriber_users (subscriber_id,job_status,funding_status) values (?, ?, ?)', [$Subscriber->id, '1','1']);
          }

          if($request->job_type!='' && $request->funding_type==''){
            DB::insert('insert into subscriber_users (subscriber_id,job_status,funding_status) values (?, ?, ?)', [$Subscriber->id, '1','0']);           
          }

          if($request->job_type=='' && $request->funding_type!=''){
            DB::insert('insert into subscriber_users (subscriber_id,job_status,funding_status) values (?, ?, ?)', [$Subscriber->id, '0','1']);
          }

            if(isset($request->skill_set)){
                if(count($request->skill_set)>0){
                    foreach($request->skill_set as $skill_setid){
                        $skillsdata['subscriber_id']=$Subscriber->id;
                        $skillsdata['category_id']=$skill_setid;
                        $skillsarr[]=$skillsdata;
                    }
        CategorySubscriber::insert($skillsarr);
    }
    }

        if(isset($request->work_area)){
            if(count($request->work_area)>0){
                foreach($request->work_area as $work_areaid){
                $work_area['subscriber_id']=$Subscriber->id;
                $work_area['work_id']=$work_areaid;
                $work_areaarr[]=$work_area;
        }


        SubscriberWork::insert($work_areaarr);
    }
    }
    if($id!=""){

        $hash_id = Crypt::encrypt($id);
        User::where('id',$id)
      ->update(['resend_verify_email' => "https://indevjobs.org/verification/".$hash_id]);
    }
            // event(new Registered($user));
            Auth::login($user);
            // return redirect(RouteServiceProvider::HOME);
            $data = [
                'name'=>$user->name,
            ];
            \Mail::to($user->email)->send(new ThanksMail($data));
            Session::put('user_id', $id);
            Session::put('QretResrtdf', $request->password);
            // session(['user_id' => $id]);
            return view("mail.subscriber-thank-you")->with(["status"=>"Subscription Successful."]);
          }
// dev_mk20
    public function edit($id)
    {
        //
    }
}
