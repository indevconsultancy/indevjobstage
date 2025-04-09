@extends('front.layouts.master')
@section('title')Profile | indevjobs.org @endsection
@section('content')

<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/r_profile.css')}}" />
<div class="breadcrumb-bg">
   <div class="container">
      <div class="breadcrumb-div mb-0  pl-0 pr-0">
         <ul>
            <li><i class="fa fa-angle-left" style="color:white;">&nbsp;&nbsp;&nbsp;</i><a href="{{ URL::previous() }}" style="color:white;"> Bookmark List</a></li>
         </ul>
         <div>
            <div class="ijobs_tittle_breadcrumb_wrapper">
               <ul>
                  <li><a href="{{ url('/recuriter_jobseeker_list') }}">Home</a> <i class="fa fa-angle-right"></i></li>
                  <li><a href="{{ URL::previous() }}">Bookmark List</a> <i class="fa fa-angle-right"></i></li>
                  <li>Jobseekers Details</li>
               </ul>
            </div>
         </div>
      </div>
   </div>
</div>
<div class="bg-profile">
   <div class="container">
      <div class="row">
         <div class="col-lg-12 col-md-12">
            @if (count($errors) > 0)
            <div class="alert alert-danger">
               <ol>
                  @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                  @endforeach
               </ol>
            </div>
            @endif
            @if(session('status'))
            <div class="danger-status" id="hideDiv">
               <h4 class="alert alert-success">{{session('status')}}</h4>
            </div>
            @endif
            <div class="inner-profile-view mt-4">
               <div class="div-profile-container">
                  <div class="inner-profile-data">
                     <div>
                        <h4>{{ucfirst($users[0]->name)}}</h4>
                        <input type="hidden" id="ages" value="{!!date('d M Y', strtotime($users[0]->dob)) !!}">
                        <div class="user-details">
                           <ul>
                              <li>
                                 <i class="fa fa-user"></i> Gender: {{ucfirst($users[0]->gender)}}
                              </li>
                              <li>
                                 <i class="fa fa-calendar"></i>Age:  <span id="agetext" value="{!!date('d M Y', strtotime($users[0]->dob)) !!}"></span> Years
                              </li>
                              <li>
                                 <i class="fa fa-map-marker"></i> Location: {{$stdata}}, {{$users[0]->country_name}}
                              </li>
                           </ul>
                           <ul>
                              <li>
                                 <i class="fa fa-whatsapp"></i> Contact: {{$users[0]->phone}}
                              </li>
                              <li>
                                 <i class="fa fa-envelope"></i>Email:  {{$users[0]->email}}
                              </li>
                           </ul>
                        </div>
                        <div class="buttons-div">
                        </div>
                     </div>
                  </div>
                  @php
                  $ssid = $users[0]->id;
                  $categories= DB::select( DB::raw(" SELECT name FROM `categories` WHERE id IN(SELECT category_id FROM `category_jobseekers` WHERE jobseeker_id='".$ssid."') ") );
                  $country_arr = array();
                  foreach($categories as $country){
                  $country_arr[] = $country->name;
                  }
                  $c_data = implode(', ',$country_arr);
                  @endphp
                  <div class="inner-profile-end">
                     <div>
                        <div class="profile-img">
                           <div>
                              <img  src="{{ asset('assets')}}/images/jobseekers/{{$users[0]->pic }}"  alt="">
                           </div>
                        </div>
				
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
<div class="container">
<div class="row">
<div class="col-lg-12 col-md-12">
<div class="ijobs_first_sidebar_main_wrapper  mt-0">
<div class="row">
   <div class="col-md-4">
      <div class="profile-content-box">
         <div class="cc_featured_product_main_wrapper profile-page pb-20 mb-10">
            <div class="ijobs_hiring_heading_wrapper ijobs_job_post_heading_wrapper">
               <h2>Education & Experience</h2>
            </div>
         </div>
         <div class="clearfix"></div>
         <div class="row">
            <div class="col-md-12">
               <div class="user-details">
                  <ul>
                     <li>
                        <i class="fa fa-book"></i> Highest Qualification: <strong>{{$users[0]->ex_name}}</strong>
                     </li>
                     <li>
                        <i class="fa fa-briefcase"></i>Total Years of Experience:<strong> {{$users[0]->exp_name}}</strong>
                     </li>
                  </ul>
               </div>
            </div>
         </div>
      </div>
   </div>
   <div class="col-md-4">
      <div class="profile-content-box">
         <div class="cc_featured_product_main_wrapper profile-page pb-20 mb-10">
            <div class="ijobs_hiring_heading_wrapper ijobs_job_post_heading_wrapper">
               <h2>Skillsets</h2>
            </div>
         </div>
         <div class="clearfix"></div>
         <div class="row">
            <div class="col-md-12">
               <div class="user-details">
                  <div class="clearfix"></div>
                  <div class="skillsets">
                     @foreach($skillset as $skill)
                     <div>
                        {{$skill}}
                     </div>
                     @endforeach
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
   <div class="col-md-4">
      <div class="profile-content-box">
         <div class="cc_featured_product_main_wrapper profile-page pb-20 mb-10">
            <div class="ijobs_hiring_heading_wrapper ijobs_job_post_heading_wrapper">
               <h2>PROFESSIONAL Experience</h2>
            </div>
         </div>
         <div class="clearfix"></div>
         <div class="row">
            @foreach($company as $comp)
            <div class="col-md-12">
               <ul class="checklist mb-10">
                  <li>
                     <b>{{$comp->company_name}}.</b>
                     <div>
                        <b>From</b> {!!date('d M Y', strtotime($comp->start_date)) !!} <b>To</b> 
                        {!!date('d M Y', strtotime($comp->end_date)) !!} 
                     </div>
                  </li>
               </ul>
            </div>
            @endforeach
         </div>
      </div>
   </div>
</div>
<div class="row">
   <div class="col-md-12">
      <div class="profile-content-box">
         <div class="cc_featured_product_main_wrapper profile-page pb-3">
            <div class="ijobs_hiring_heading_wrapper ijobs_job_post_heading_wrapper ">
               <h2>CV</h2>
            </div>
         </div>
         <div>
		 
            <a href="{{url('public/assets/cvs/'.$users[0]->cv)}}" class="embed"></a>
         </div>
      </div>
   </div>
</div>

@endsection
