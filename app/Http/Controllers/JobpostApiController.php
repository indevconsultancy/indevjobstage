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

class JobpostApiController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function getPendingJobs()
    {
        $jobs = Jobpost::where('status', '0')->select('title', 'slug')->get();

        return response()->json([
            'success' => true,
            'data' => $jobs
        ]);
    }
}
