@extends('front.layouts.master')
@section('content')
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/thank-you.css')}}" />
<div class="ijobs_first_sidebar_main_wrapper_new">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 col-md-12">
                <div class="med-box">
                    <div class="cc_featured_product_main_wrapper">
                        <div class="ijobs_hiring_heading_wrapper ijobs_job_post_heading_wrapper mb-3">
                        	<h2>Thanks for Post the Job</h2>
                        </div>
                    </div>
                    <p> Job added successfully. Your job will be published after admin's approval.</p>
                  <a href="{{ url('recuriter_jobseeker_list') }}" class="btn btn-primary main-btn">Thank You</a>     
                   <!-- <a href="{{ url('/recuriter/one-month-premium-job') }}" class="btn btn-primary main-btn">Go back</a>  -->      
                </div>                    
            </div>
        </div>
    </div>
</div>
@endsection