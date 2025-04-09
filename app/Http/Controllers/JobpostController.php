<?php

namespace App\Http\Controllers;

use App\Models\Jobpost;
use Illuminate\Http\Request;
use App\Models\Experiance;
use App\Http\Requests\JobRequest;
use App\Models\Jobposition;
use App\Models\Category;
use App\Models\Country;
use App\Models\State;
use App\Models\Organization;
use App\Models\CategoryJobpost;
use Mail;
use App\Mail\JobaddedMail;
use Auth;
use DB;

class JobpostController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
{
    $query = Jobpost::query();

    // Filter by country
    if ($request->has('country') && $request->country != '') {
        $query->where('country_id', $request->country);
    }

    // Filter by city (state)
    if ($request->has('state_id') && $request->state_id != '') {
        $query->where('state_id', $request->state_id);
    }

    // Filter by job type (Paid/Free)
    if ($request->has('jobtype') && $request->jobtype != '') {
        $query->where('is_paid', $request->jobtype == 1 ? 1 : 0);
    }

    // Retrieve filtered job listings with associated country, state, and organization information
    $jobs = $query->with('Country', 'State', 'Organization')
        ->orderBy('id', 'DESC')
        ->paginate(10);

    // Retrieve countries for the country filter dropdown
    $countries = Country::where('status', '=', '1')->get();

    return view('admin.job.index', compact('jobs', 'countries'));
}

    // public function index()
    // {
    //     $jobs = Jobpost::with('Country', 'State', 'Organization')->orderBy('id', 'DESC')->paginate(10);
    //     $country = Country::where('status', '=', '1')->get();
    //     //dd($jobs);
    //     return view('admin.job.index', compact('jobs', 'country'));
    // }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $authUser = Auth()->user();
        $experiances = Experiance::where('status', '=', '1')->get();
        $jobpositions = Jobposition::where('status', '=', '1')->get();
        $category = Category::where('status', '=', '1')->get();
        $country = Country::where('status', '=', '1')->get();
        $organization = Organization::where('status', '=', '1')->get();
        return view('admin.job.create', compact('authUser', 'experiances', 'jobpositions', 'category', 'country', 'organization'));
    }
    public function createfreejob()
    {
        $authUser = Auth()->user();
        $experiances = Experiance::where('status', '=', '1')->get();
        $jobpositions = Jobposition::where('status', '=', '1')->get();
        $category = Category::where('status', '=', '1')->get();
        $country = Country::where('status', '=', '1')->get();
        $organization = Organization::where('status', '=', '1')->get();
        return view('front.add-free-job', compact('authUser', 'experiances', 'jobpositions', 'category', 'country', 'organization'));
    }

    public function premiumjob()
    {
        $authUser = Auth()->user();
        $experiances = Experiance::where('status', '=', '1')->get();
        $jobpositions = Jobposition::where('status', '=', '1')->get();
        $category = Category::where('status', '=', '1')->get();
        $country = Country::where('status', '=', '1')->get();
        $organization = Organization::where('status', '=', '1')->get();
        return view('front.add-premiumjob', compact('authUser', 'experiances', 'jobpositions', 'category', 'country', 'organization'));
    }

    // {
    //     return view('front.add-premiumjob');
    // }

    public function createpremiumjob()
    {

        $authUser = Auth()->user();
        $experiances = Experiance::where('status', '=', '1')->get();
        $jobpositions = Jobposition::where('status', '=', '1')->get();
        $category = Category::where('status', '=', '1')->get();
        $country = Country::where('status', '=', '1')->get();
        $organization = Organization::where('status', '=', '1')->get();
        return view('front.add-premium-job', compact('authUser', 'experiances', 'jobpositions', 'category', 'country', 'organization'));
    }

    public function createjobposting()
    {

        $authUser = Auth()->user();
        $experiances = Experiance::where('status', '=', '1')->get();
        $jobpositions = Jobposition::where('status', '=', '1')->get();
        $category = Category::where('status', '=', '1')->get();
        $country = Country::where('status', '=', '1')->get();
        $organization = Organization::where('status', '=', '1')->get();
        return view('front.job-posting', compact('authUser', 'experiances', 'jobpositions', 'category', 'country', 'organization'));
    }

    public function popupmessage()
    {
        return view('front.job-thank-you');
    }

    public function thanksmessge()
    {
        return view('front.jobfree-thank-you');
    }

    public function thank_premiumjob()
    {
        return view('front.thank-premiumjob');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(JobRequest $request)
    {
        // dd($request);
        $user_id = Auth::user()->id;
        if ($request->org_name != '') {

            $OrganizationObj = new Organization;
            $OrganizationObj->name = $request->org_name;
            if ($request->hasFile('org_logo')) {
                $img_logo = $request->file('org_logo');
                $fileName_img_logo = "img-" . time() . '-' . uniqid() . '.' . $img_logo->getClientOriginalExtension();
                $request->org_logo->storeAs('public/organization', $fileName_img_logo);
                $data['org_logo'] = "" . $fileName_img_logo;
                if ($data['org_logo']) {
                    $OrganizationObj->logo = $data['org_logo'];
                }
            }
            $record = $OrganizationObj->save();
            $org_id = $OrganizationObj->id;
        } else {
            $org_id = $request->organisation_id;
        }

        if ($request->state_name != '') {
            $state = new State;
            $state->name = $request->state_name;
            $state->country_id = $request->c_id;
            $savestate = $state->save();
            $country_id = $request->c_id;
            $state_id = $state->id;
        } else {
            $country_id = $request->country_id;
            $state_id = $request->state_id;
        }

        $job = new Jobpost;
        $job->title = $request->title;
        $job->organisation_id = $org_id;
        $job->description = $request->description;
        $job->country_id = $country_id;
        $job->state_id = $state_id;
        $job->experiance_id = $request->experiance_id;
        $job->job_type = $request->job_type;
        $job->email_for_cv = $request->email_for_cv;
        $job->url_for_cv = $request->url_for_cv;
        $job->rank = $request->rank;
        $job->is_paid = $request->is_paid;
        $job->added_by = $user_id;
        //$date_of_birth = date('Y-m-d', strtotime($request->input('closing_date')));
        //$job->closing_date = $date_of_birth;  
        $job->closing_date = $request->closing_date;
        $savejob = $job->save();
        if (count($request->skill_set) > 0) {
            foreach ($request->skill_set as $skills) {
                $skillsdata['job_id'] = $job->id;
                $skillsdata['category_id'] = $skills;
                $skillsarr[] = $skillsdata;
            }
            CategoryJobpost::insert($skillsarr);
        }

        if ($savejob) {
            request()->session()->flash('success', 'Job Added successfully.');
            return redirect()->route('jobs.index');
        } else {
            request()->session()->flash('error', 'Something went wrong.');
            return redirect()->route('jobs.create');
        }
    }

    public function storefreejob(JobRequest $request)
    {
        $recaptcha = $_POST['g-recaptcha-response'];
        $secret_key = env('google_secret_ke');
        $url = 'https://www.google.com/recaptcha/api/siteverify?secret='
            . $secret_key . '&response=' . $recaptcha;

        // Making request to verify captcha
        // $response = file_get_contents($url);

        // Response return by google is in
        // JSON format, so we have to parse
        // that json
        // $response = json_decode($response);

        // // Checking, if response is true or not
        // if ($response->success == true || 1>0) {

        // } else {
        //    request()->session()->flash('error','Error in Google reCAPTACHA.');
        //      return redirect()->route('add-free-job');
        // }

        // dd($request);
        $Organization = Organization::where('name', '=', $request->org_name)->first();
        if ($Organization === null) {

            $OrganizationObj = new Organization;
            $OrganizationObj->name = $request->org_name;
            if ($request->hasFile('org_logo')) {
                $img_logo = $request->file('org_logo');
                $fileName_img_logo = "img-" . time() . '-' . uniqid() . '.' . $img_logo->getClientOriginalExtension();
                $request->org_logo->storeAs('public/organization', $fileName_img_logo);
                $data['org_logo'] = "" . $fileName_img_logo;
                if ($data['org_logo']) {
                    $OrganizationObj->logo = $data['org_logo'];
                }
            }
            $record = $OrganizationObj->save();
            $org_id = $OrganizationObj->id;
        } else {
            $org_id = $Organization->id;
        }

        if ($request->state_name != '') {
            $state = new State;
            $state->name = $request->state_name;
            $state->country_id = $request->c_id;
            $savestate = $state->save();
            $country_id = $request->c_id;
            $state_id = $state->id;
        } else {
            $country_id = implode($request->country_id,",");
            $state_id = implode($request->state_id,",");
        }

        $job = new Jobpost;
        $job->title = $request->title;
        $job->organisation_id = $org_id;
        $job->description = $request->description;
        $job->country_id = $country_id;
        $job->state_id = $state_id;
        $job->experiance_id = $request->experiance_id;
        $job->job_type = $request->job_type;
        $job->email_for_cv = $request->email_for_cv;
        $job->url_for_cv = $request->url_for_cv;
        $job->rank = $request->rank;
        $job->is_paid = 0;
        $job->status = 0;
        $date_of_birth = date('Y-m-d', strtotime($request->input('closing_date')));
        $job->closing_date = $date_of_birth;
        //$job->closing_date = $request->closing_date;

        $savejob = $job->save();
        if (count($request->skill_set) > 0) {
            foreach ($request->skill_set as $skills) {
                $skillsdata['job_id'] = $job->id;
                $skillsdata['category_id'] = $skills;
                $skillsarr[] = $skillsdata;
            }
            CategoryJobpost::insert($skillsarr);
        }

        if ($savejob) {

            $myArrayValue = explode(',', env("ADMIN_EMAIL"));

            Mail::to($myArrayValue)->send(new JobaddedMail($job));

            request()->session()->flash('success', 'Job Added successfully.');
            return redirect()->route('sucess-job');
        } else {
            request()->session()->flash('error', 'Something went wrong.');
            return redirect()->route('add-free-job');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Jobpost  $jobpost
     * @return \Illuminate\Http\Response
     */
    public function show(Jobpost $jobpost)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Jobpost  $jobpost
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $jobdata = Jobpost::find($id);
        $authUser = Auth()->user();
        $experiances = Experiance::where('status', '=', '1')->get();
        $jobpositions = Jobposition::where('status', '=', '1')->get();
        $category = Category::where('status', '=', '1')->get();
        $country = Country::where('status', '=', '1')->get();
        $city = State::where('status', '=', '1')->where('country_id', $jobdata->country_id)->get();
        $organization = Organization::where('status', '=', '1')->get();
        return view('admin.job.edit', compact('authUser', 'experiances', 'jobpositions', 'category', 'country', 'organization', 'jobdata', 'city'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Jobpost  $jobpost
     * @return \Illuminate\Http\Response
     */
    public function update(JobRequest $request, $id)
    {

        if ($request->org_name != '') {

            $OrganizationObj = new Organization;
            $OrganizationObj->name = $request->org_name;
            if ($request->hasFile('org_logo')) {
                $img_logo = $request->file('org_logo');
                $fileName_img_logo = "img-" . time() . '-' . uniqid() . '.' . $img_logo->getClientOriginalExtension();
                $request->org_logo->storeAs('public/organization', $fileName_img_logo);
                $data['org_logo'] = "" . $fileName_img_logo;
                if ($data['org_logo']) {
                    $OrganizationObj->logo = $data['org_logo'];
                }
            }
            $record = $OrganizationObj->save();
            $org_id = $OrganizationObj->id;
        } else {
            $org_id = $request->organisation_id;
        }

        if ($request->state_name != '') {
            $state = new State;
            $state->name = $request->state_name;
            $state->country_id = $request->c_id;
            $savestate = $state->save();
            $country_id = $request->c_id;
            $state_id = $state->id;
        } else {
            $country_id = $request->country_id;
            $state_id = $request->state_id;
        }

        $job = Jobpost::find($id);
        $job->title = $request->title;
        $job->organisation_id = $org_id;
        $job->description = $request->description;
        $job->country_id = $country_id;
        $job->state_id = $state_id;
        $job->experiance_id = $request->experiance_id;
        $job->job_type = $request->job_type;
        $job->email_for_cv = $request->email_for_cv;
        $job->url_for_cv = $request->url_for_cv;
        $job->rank = $request->rank;
        $job->is_paid = $request->is_paid;
        $job->closing_date = $request->closing_date;
        $savejob = $job->save();
        CategoryJobpost::where('job_id', $id)->delete();
        if (count($request->skill_set) > 0) {
            foreach ($request->skill_set as $skills) {
                $skillsdata['job_id'] = $job->id;
                $skillsdata['category_id'] = $skills;
                $skillsarr[] = $skillsdata;
            }
            CategoryJobpost::insert($skillsarr);
        }
        if ($savejob) {
            request()->session()->flash('success', 'Job Added successfully.');
            return redirect()->route('jobs.index');
        } else {
            request()->session()->flash('error', 'Something went wrong.');
            return redirect()->route('jobs.create');
        }
    }

    public function delete($id)
    {
        $jobs = Jobpost::find($id);
        if (!$jobs) {
            return redirect()->back()->with('error', 'Jobs not found.');
        }

        $jobs->delete();

        return redirect()->back()->with('success', 'Jobs deleted successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Jobpost  $jobpost
     * @return \Illuminate\Http\Response
     */
    public function destroy(Jobpost $jobpost)
    {
        //
    }
    public function statusChange(Request $request)
    {

        Jobpost::where('id', $request->id)->update(['status' => $request->status]);
    }
    public function AddState(Request $request)
    {
        $state = $request->input('state_name');
        $country = $request->input('country');

        $model = new State;
        $model->name = $request->input('state_name');
        $model->country_id = $request->input('country');
        $insertstate = $model->save();
        echo $last_id = $model->id;
        // alert($last_id);
        // return response()->json($last_id);
    }
    public function Report()
    {
        //$jobs = Jobpost::with('Country','State','Organization')->orderBy('idd', 'DESC')->where('created_at','CURDATE()')->paginate(10);
        //dd($jobs);
        $jobs = DB::table('jobposts')
            ->SELECT('users.name as username', 'users.id as userid', 'jobposts.created_at as upload_date', DB::raw('COUNT(jobposts.id) AS total_post'))
            ->leftJoin('users', 'users.id', '=', 'jobposts.added_by')
            //  ->leftJoin('fundings', 'fundings.added_by', '=', 'jobposts.added_by')
            ->where('jobposts.status', '=', '1')
            ->whereDate('jobposts.created_at', DB::raw('CURDATE()'))
            ->groupBy('users.name')
            ->get();
        $funding = DB::table('fundings')
            ->SELECT('users.name as username', 'fundings.created_at as upload_date', DB::raw('COUNT(fundings.id) AS total_funding'))
            ->leftJoin('users', 'users.id', '=', 'fundings.added_by')
            //  ->leftJoin('fundings', 'fundings.added_by', '=', 'jobposts.added_by')
            ->where('fundings.status', '=', '1')
            ->whereDate('fundings.created_at', DB::raw('CURDATE()'))
            ->groupBy('users.name')
            ->get();

        // dd($jobs,$funding);
        return view('admin.job.report', compact('jobs', 'funding'));
    }

    public function store_premium_job(JobRequest $request)
    {

        // dd($request);
        $recaptcha = $_POST['g-recaptcha-response'];
        $secret_key = env('google_secret_ke');
        $url = 'https://www.google.com/recaptcha/api/siteverify?secret='
            . $secret_key . '&response=' . $recaptcha;

        // Making request to verify captcha
        $response = file_get_contents($url);

        // Response return by google is in
        // JSON format, so we have to parse
        // that json
        $response = json_decode($response);

        // Checking, if response is true or not
        if ($response->success == true) {
        } else {
            request()->session()->flash('error', 'Error in Google reCAPTACHA.');
            return redirect()->route('add-free-job');
        }

        // dd($request);
        $Organization = Organization::where('name', '=', $request->org_name)->first();
        if ($Organization === null) {

            $OrganizationObj = new Organization;
            $OrganizationObj->name = $request->org_name;
            if ($request->hasFile('org_logo')) {
                $img_logo = $request->file('org_logo');
                $fileName_img_logo = "img-" . time() . '-' . uniqid() . '.' . $img_logo->getClientOriginalExtension();
                $request->org_logo->storeAs('public/organization', $fileName_img_logo);
                $data['org_logo'] = "" . $fileName_img_logo;
                if ($data['org_logo']) {
                    $OrganizationObj->logo = $data['org_logo'];
                }
            }
            $record = $OrganizationObj->save();
            $org_id = $OrganizationObj->id;
        } else {
            $org_id = $Organization->id;
        }

        if ($request->state_name != '') {
            $state = new State;
            $state->name = $request->state_name;
            $state->country_id = $request->c_id;
            $savestate = $state->save();
            $country_id = $request->c_id;
            $state_id = $state->id;
        } else {
            $country_id = $request->country_id;
            $state_id = $request->state_id;
        }

        $job = new Jobpost;
        $job->title = $request->title;
        $job->organisation_id = $org_id;
        $job->description = $request->description;
        $job->country_id = $country_id;
        $job->state_id = $state_id;
        $job->experiance_id = $request->experiance_id;
        $job->job_type = $request->job_type;
        $job->email_for_cv = $request->email_for_cv;
        $job->url_for_cv = $request->url_for_cv;
        $job->rank = $request->rank;
        $job->is_paid = 1;
        $job->status = 0;
        $job->closing_date = $request->closing_date;
        $savejob = $job->save();
        if (count($request->skill_set) > 0) {
            foreach ($request->skill_set as $skills) {
                $skillsdata['job_id'] = $job->id;
                $skillsdata['category_id'] = $skills;
                $skillsarr[] = $skillsdata;
            }
            CategoryJobpost::insert($skillsarr);
        }

        if ($savejob) {

            $myArrayValue = explode(',', env("ADMIN_EMAIL"));

            Mail::to($myArrayValue)->send(new JobaddedMail($job));

            request()->session()->flash('success', 'Job Added successfully.');
            return redirect()->route('add-premiumjob');
        } else {
            request()->session()->flash('error', 'Something went wrong.');
            return redirect()->route('add-premiumjob');
        }
    }
}
