<?php

namespace App\Http\Controllers;

use App\Models\Funding;
use Illuminate\Http\Request;
use App\Models\Theme;
use App\Models\Country;
use App\Models\Work;
use App\Models\Agency;
use App\Models\tender_source;
use App\Http\Requests\FundingRequest;
use App\Models\CountryFunding;
use App\Models\Jobpost;
use App\Models\Story;
use App\Models\Category;
use App\Models\Sector;
use App\Models\CategoryFunding;
use App\Models\FundingState;
use App\Models\State;
use App\Models\FundingSector;
use App\Models\User;
use Auth;
use DB;

class FundingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $tender_source = tender_source::where('status', '=', '1')->get();

        $fundingQuery = Funding::with('Agency')->orderBy('id', 'DESC');

        // Applying filters
        if ($request->has('country') && $request->country != '') {
            $countryId = $request->input('country');
            $fundingQuery->whereHas('CountryFunding', function ($query) use ($countryId) {
                $query->where('country_id', $countryId);
            });
        }

        if ($request->filled('fromdate') && $request->filled('todate') && $request->fromdate != '' && $request->todate != '') {
            $fromDate = $request->input('fromdate');
            $toDate = $request->input('todate');
            $fundingQuery->whereBetween(DB::raw('DATE(created_at)'), [DB::raw(DB::connection()->getPdo()->quote($fromDate)), DB::raw(DB::connection()->getPdo()->quote($toDate))]);
        }

        if ($request->has('user_uploder') && $request->user_uploder != '') {
            $userId = $request->input('user_uploder');
            $fundingQuery->where('added_by', $userId);
        }
        // Number of items per page selection
        $itemsPerPage = $request->itemsPerPage ?? 10;

        // Paginate with persisting filter parameters and items per page selection
        $funding = $fundingQuery->paginate($itemsPerPage)->appends($request->query());
        // Paginate with persisting filter parameters
        // $funding = $fundingQuery->paginate(10)->appends($request->query());

        $userIds = $funding->pluck('added_by')->unique()->toArray();
        $users = User::whereIn('id', $userIds)->pluck('name', 'id');

        $countries = Country::where('status', '=', '1')->get();
        $username = User::where('user_type', '=', 'admin')->get();

        return view('admin.funding.index', compact('funding', 'tender_source', 'countries', 'users', 'username', 'itemsPerPage'));
    }






    // public function index(Request $request)
    // {
    //     $tender_source = tender_source::where('status', '=', '1')->get();

    //     $fundingQuery = Funding::with('Agency')->orderBy('id', 'DESC');

    //     if ($request->has('country')) {
    //         $countryId = $request->input('country');
    //         $fundingQuery->whereHas('CountryFunding', function ($query) use ($countryId) {
    //             $query->where('country_id', $countryId);
    //         });
    //     }

    //     $funding = $fundingQuery->paginate(10);

    //     // Get user IDs from the funding collection
    //     $userIds = $funding->pluck('user_id')->unique()->toArray();

    //     // Retrieve usernames from the users table based on the user IDs
    //     $users = User::whereIn('id', $userIds)->pluck('name', 'id');

    //     $countries = Country::where('status', '=', '1')->get(); 
    //     $username = User::where('old_status', '=', '1')->get(); 

    //     return view('admin.funding.index', compact('funding', 'tender_source', 'countries', 'users', 'username'));
    // }



    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $category = Category::where('status', '=', '1')->get();
        $country = Country::where('status', '=', '1')->get();
        $agency = Agency::where('status', '=', '1')->get();
        $theme = Theme::where('status', '=', '1')->get();
        $work = Work::where('status', '=', '1')->orderBy('name', 'asc')->get();
        $sector = Sector::where('status', '=', '1')->get();
        $state = State::where('status', '=', '1')->get();
        $tender_source = tender_source::where('status', '=', '1')->get();
        return view('admin.funding.create1', compact('country', 'agency', 'work', 'theme', 'category', 'state', 'sector', 'tender_source'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(FundingRequest $request)
    {
        $user_id = Auth::user()->id;

        if ($request->org_name != '') {

            $OrganizationObj = new Agency;
            $OrganizationObj->name = $request->org_name;
            if ($request->hasFile('org_logo')) {
                $img_logo = $request->file('org_logo');
                $fileName_img_logo = "img-" . time() . '-' . uniqid() . '.' . $img_logo->getClientOriginalExtension();
                $request->org_logo->storeAs('public/agency', $fileName_img_logo);
                $data['org_logo'] = "" . $fileName_img_logo;
                if ($data['org_logo']) {
                    $OrganizationObj->logo = $data['org_logo'];
                }
            }
            $record = $OrganizationObj->save();
            $org_id = $OrganizationObj->id;
        } else {
            $org_id = $request->agency_id;
        }

        // echo $org_id ;die;
        $job = new Funding;
        $job->title = $request->title;
        $job->agency_id = $org_id;
        $job->description = $request->description;
        $job->theme_id = $request->theme_id;
        $job->work_id = $request->work_id;
        $job->closing_date = $request->closing_date;
        $job->added_by = $user_id;
        $job->is_paid = $request->is_paid;
        $job->tender_source_id = $request->tender_source_id;

        $savejob = $job->save();
        if (isset($request->country_id)) {
            // if (count($request->country_id) > 0) {
            // foreach ($request->country_id as $country_ids) {
            $skillsdata['funding_id'] = $job->id;
            $skillsdata['country_id'] = $request->country_id;
            $skillsarr[] = $skillsdata;
            //   }
            CountryFunding::insert($skillsarr);
            // }
        }
        if (isset($request->state_id)) {
            // if (count($request->country_id) > 0) {
            // foreach ($request->country_id as $country_ids) {
            $skillsdata1['funding_id'] = $job->id;
            $skillsdata1['state_id'] = $request->state_id;
            $skillsarr1[] = $skillsdata1;
            //   }
            FundingState::insert($skillsarr1);
            // }
        }
        if (isset($request->skill_set)) {
            if (count($request->skill_set) > 0) {
                foreach ($request->skill_set as $ids) {
                    $arrdata['funding_id'] = $job->id;
                    $arrdata['category_id'] = $ids;
                    $insertarr[] = $arrdata;
                }
                CategoryFunding::insert($insertarr);
            }
        }
        if (isset($request->sector)) {
            if (count($request->sector) > 0) {
                foreach ($request->sector as $ids) {
                    $arrdata1['funding_id'] = $job->id;
                    $arrdata1['sector_id'] = $ids;
                    $insertarr1[] = $arrdata1;
                }
                FundingSector::insert($insertarr1);
            }
        }

        if ($savejob) {
            request()->session()->flash('success', 'Funding Added successfully.');
            return redirect()->route('funding.index');
        } else {
            request()->session()->flash('error', 'Something went wrong.');
            return redirect()->route('funding.create');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Funding  $funding
     * @return \Illuminate\Http\Response
     */
    public function show(Funding $funding)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Funding  $funding
     * @return \Illuminate\Http\Response
     */
    public function edit(Funding $funding)
    {
        $category = Category::where('status', '=', '1')->get();
        $country = Country::where('status', '=', '1')->get();
        $agency = Agency::where('status', '=', '1')->get();
        $theme = Theme::where('status', '=', '1')->get();
        $work = Work::where('status', '=', '1')->orderBy('name', 'asc')->get();
        $sector = Sector::where('status', '=', '1')->get();

        // Assuming the Funding model has a relationship named 'country'
        $confunding = CountryFunding::where('funding_id', '=', $funding->id)->first();
        $countryId = $confunding->country_id ?? null;

        // Fetch states for the specific country
        $state = State::where('status', '=', '1')->where('country_id', '=', $countryId)->get();

        $tender_source = tender_source::where('status', '=', '1')->get();

        return view('admin.funding.edit', compact('country', 'agency', 'work', 'theme', 'funding', 'category', 'sector', 'state', 'tender_source'));
    }



    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Funding  $funding
     * @return \Illuminate\Http\Response
     */

    public function delete($id)
    {
        $funding = Funding::find($id);
        if (!$funding) {
            return redirect()->back()->with('error', 'Funding not found.');
        }

        $funding->delete();

        return redirect()->back()->with('success', 'Funding deleted successfully.');
    }


    public function update(Request $request, Funding $funding)
    {
        if ($request->org_name != '') {

            $OrganizationObj = new Agency;
            $OrganizationObj->name = $request->org_name;
            if ($request->hasFile('org_logo')) {
                $img_logo = $request->file('org_logo');
                $fileName_img_logo = "img-" . time() . '-' . uniqid() . '.' . $img_logo->getClientOriginalExtension();
                $request->org_logo->storeAs('public/agency', $fileName_img_logo);
                $data['org_logo'] = "" . $fileName_img_logo;
                if ($data['org_logo']) {
                    $OrganizationObj->logo = $data['org_logo'];
                }
            }
            $record = $OrganizationObj->save();
            $org_id = $OrganizationObj->id;
        } else {
            $org_id = $request->agency_id;
        }
        $job = Funding::find($funding->id);
        $job->title = $request->title;
        $job->agency_id = $org_id;
        $job->description = $request->description;
        $job->theme_id = $request->theme_id;
        $job->work_id = $request->work_id;
        $job->tender_source_id = $request->tender_source_id;
        $job->closing_date = $request->closing_date;
        $savejob = $job->save();
        CountryFunding::where('funding_id', $funding->id)->delete();
        if (isset($request->country_id)) {
            if (count($request->country_id) > 0) {
                foreach ($request->country_id as $country_ids) {
                    $skillsdata['funding_id'] = $job->id;
                    $skillsdata['country_id'] = $country_ids;
                    $skillsarr[] = $skillsdata;
                }
                CountryFunding::insert($skillsarr);
            }
        }
        if (isset($request->state_id)) {
            // if (count($request->state_id) > 0) {
            // foreach ($request->state_id as $state_ids) {
            $skillsdata1['funding_id'] = $job->id;
            $skillsdata1['state_id'] = $request->state_id;
            $skillsarr1[] = $skillsdata1;
            // }
            FundingState::insert($skillsarr1);
            // }
        }
        CategoryFunding::where('funding_id', $funding->id)->delete();
        if (isset($request->skill_set)) {
            if (count($request->skill_set) > 0) {
                foreach ($request->skill_set as $ids) {
                    $arrdata['funding_id'] = $job->id;
                    $arrdata['category_id'] = $ids;
                    $insertarr[] = $arrdata;
                }
                CategoryFunding::insert($insertarr);
            }
        }

        FundingSector::where('funding_id', $funding->id)->delete();
        if (isset($request->sector)) {
            if (count($request->sector) > 0) {
                foreach ($request->sector as $ids) {
                    $arrdata1['funding_id'] = $job->id;
                    $arrdata1['sector_id'] = $ids;
                    $insertarr1[] = $arrdata1;
                }
                FundingSector::insert($insertarr1);
            }
        }

        if ($savejob) {
            request()->session()->flash('success', 'Funding Updated successfully.');
            return redirect()->route('funding.index');
        } else {
            request()->session()->flash('error', 'Something went wrong.');
            return redirect()->route('funding.create');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Funding  $funding
     * @return \Illuminate\Http\Response
     */
    public function destroy(Funding $funding)
    {
        //
    }

    public function fundinglist(Request $request)
    {
        $agency = Agency::where('status', '=', '1')->get();
        $theme = Theme::where('status', '=', '1')->get();
        $work = Work::where('status', '=', '1')->orderBy('name', 'asc')->get();
        $country = Country::where('status', '=', '1')->get();
        $jobs = Funding::where('status', '=', '1')->whereDate('closing_date', '>', Date("Y-m-d"));

        $pfunding = Funding::where('status', '=', '1')->whereDate('closing_date', '>=', Date("Y-m-d"))->where('is_paid', '1')->get();

        $state = array();
        if ($request->work > 0) {
            $workid = $request->work;
            $jobs = $jobs->where('work_id', $workid);
        }
        if ($request->theme > 0) {
            $themeid = $request->theme;
            $jobs = $jobs->where('theme_id', $themeid);
        }
        if ($request->country > 0) {
            $eid = $request->country;
            $jobs = $jobs->whereHas('CountryFunding', function ($q) use ($eid) {
                $q->where('country_id', '=', $eid);
            });
        }
        $popularpost = Story::with(['Author', 'StoryType'])->where('status', '1')->orderBy('total_visit', 'DESC')->limit(5)->get();
        $jobs = $jobs->with('Agency', 'Theme', 'Work')->orderBy('id', 'DESC')->paginate(30);
        $pjobs = Jobpost::where('status', '=', '1')->whereDate('closing_date', '>', Date("Y-m-d"))->where('is_paid', '1')->with('Country', 'State', 'Organization', 'Experiance')->limit(5)->orderBy('id', 'DESC')->get();
        return view('front.funding.index', compact('pjobs', 'pfunding', 'jobs', 'theme', 'work', 'agency', 'country', 'popularpost'));
    }



    public function fundingdetails($slug)
    {
        $job = Funding::where('slug', '=', $slug)->with('Agency', 'Theme', 'Work', 'CountryFundingCountry')->first();
        if ($job == null) {
            return redirect('/funding');
        }
        $popularpost = Story::with(['Author', 'StoryType'])->where('status', '1')->orderBy('total_visit', 'DESC')->limit(5)->get();
        $pjobs = Jobpost::where('status', '=', '1')->whereDate('closing_date', '>', Date("Y-m-d"))->where('is_paid', '1')->with('Country', 'State', 'Organization', 'Experiance')->limit(5)->get();
        return view('front.funding.detail', compact('pjobs', 'job', 'popularpost'));
    }

    public function fundingdemo($slug)
    {
        $job = Funding::where('slug', '=', $slug)->with('Agency', 'Theme', 'Work', 'CountryFundingCountry')->first();
        if ($job == null) {
            return redirect('/funding');
        }
        $popularpost = Story::with(['Author', 'StoryType'])->where('status', '1')->orderBy('total_visit', 'DESC')->limit(5)->get();
        $pjobs = Jobpost::where('status', '=', '1')->whereDate('closing_date', '>', Date("Y-m-d"))->where('is_paid', '1')->with('Country', 'State', 'Organization', 'Experiance')->limit(5)->get();
        return view('front.funding.detail1', compact('pjobs', 'job', 'popularpost'));
    }
    public function fundingdemo1($slug)
    {
        $job = Funding::where('slug', '=', $slug)->with('Agency', 'Theme', 'Work', 'CountryFundingCountry')->first();
        if ($job == null) {
            return redirect('/funding');
        }
        $popularpost = Story::with(['Author', 'StoryType'])->where('status', '1')->orderBy('total_visit', 'DESC')->limit(5)->get();
        $pjobs = Jobpost::where('status', '=', '1')->whereDate('closing_date', '>', Date("Y-m-d"))->where('is_paid', '1')->with('Country', 'State', 'Organization', 'Experiance')->limit(5)->get();
        return view('front.funding.detail2', compact('pjobs', 'job', 'popularpost'));
    }
    public function statusChange(Request $request)
    {

        Funding::where('id', $request->id)->update(['status' => $request->status]);
    }
    public function create1()
    {
        $category = Category::where('status', '=', '1')->get();
        $country = Country::where('status', '=', '1')->get();
        $agency = Agency::where('status', '=', '1')->get();
        $theme = Theme::where('status', '=', '1')->get();
        $work = Work::where('status', '=', '1')->get();
        $sector = Sector::where('status', '=', '1')->get();
        $tender_source = tender_source::where('status', '=', '1')->get();
        return view('admin.funding.create1', compact('country', 'agency', 'work', 'theme', 'category', 'sector', 'tender_source'));
    }

    // public function store(FundingRequest $request)
    // {
    //     $user_id = Auth::user()->id;

    //     if ($request->org_name != '') {

    //         $OrganizationObj = new Agency;
    //         $OrganizationObj->name = $request->org_name;
    //         if ($request->hasFile('org_logo')) {
    //             $img_logo = $request->file('org_logo');
    //             $fileName_img_logo = "img-" . time() . '-' . uniqid() . '.' . $img_logo->getClientOriginalExtension();
    //             $request->org_logo->storeAs('public/agency', $fileName_img_logo);
    //             $data['org_logo'] = "" . $fileName_img_logo;
    //             if ($data['org_logo']) {
    //                 $OrganizationObj->logo = $data['org_logo'];
    //             }
    //         }
    //         $record = $OrganizationObj->save();
    //         $org_id = $OrganizationObj->id;
    //     } else {
    //         $org_id = $request->agency_id;
    //     }


    //     $job = new Funding;
    //     $job->title = $request->title;
    //     $job->agency_id = $org_id;
    //     $job->description = $request->description;
    //     $job->theme_id = $request->theme_id;
    //     $job->work_id = $request->work_id;
    //     $job->closing_date = $request->closing_date;
    //     $job->added_by = $user_id;
    //     $job->is_paid = $request->is_paid;
    //     // $job->tender_source_user_id = $request->tender_source_user_id;

    //     $savejob = $job->save();
    //     if (isset($request->country_id)) {
    //         if (count($request->country_id) > 0) {
    //             foreach ($request->country_id as $country_ids) {
    //                 $skillsdata['funding_id'] = $job->id;
    //                 $skillsdata['country_id'] = $country_ids;
    //                 $skillsarr[] = $skillsdata;
    //             }
    //             CountryFunding::insert($skillsarr);
    //         }
    //     }
    //     if (isset($request->skill_set)) {
    //         if (count($request->skill_set) > 0) {
    //             foreach ($request->skill_set as $ids) {
    //                 $arrdata['funding_id'] = $job->id;
    //                 $arrdata['category_id'] = $ids;
    //                 $insertarr[] = $arrdata;
    //             }
    //             CategoryFunding::insert($insertarr);
    //         }
    //     }
    //     if (isset($request->sector)) {
    //         if (count($request->sector) > 0) {
    //             foreach ($request->sector as $ids) {
    //                 $arrdata1['funding_id'] = $job->id;
    //                 $arrdata1['sector_id'] = $ids;
    //                 $insertarr1[] = $arrdata1;
    //             }
    //             FundingSector::insert($insertarr1);
    //         }
    //     }

    //     if ($savejob) {
    //         request()->session()->flash('success', 'Funding Added successfully.');
    //         return redirect()->route('funding.index');
    //     } else {
    //         request()->session()->flash('error', 'Something went wrong.');
    //         return redirect()->route('funding.create');
    //     }
    // }

}
