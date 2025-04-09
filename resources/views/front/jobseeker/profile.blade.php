@extends('front.layouts.master')
@section('title')Profile | indevjobs.org @endsection
@section('content')
<link rel="stylesheet" type="text/css" href="{{asset('assets/css/profile.css')}}"/>
<div class="profile-bg-sec">
    <div class="container">
        <div class=" profile-div mb-0">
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
				<div class="inner-profile-view">
					<div class="div-profile-container">
						<div class="inner-profile-data">
						    <div>
							<h4>{{ucfirst($users[0]->name)}}</h4>

							<p>Date of Birth (Age): {!!date('d M Y', strtotime($users[0]->dob)) !!} (<span id="agetext" value="{!!date('d M Y', strtotime($users[0]->dob)) !!}"></span> Years)</p>
							<input type="hidden" id="ages" value="{!!date('d M Y', strtotime($users[0]->dob)) !!}">
							<div class="user-details">
								<ul>
									<li>
										<i class="fa fa-user"></i> Gender: {{ucfirst($users[0]->gender)}}
									</li>
									<li>
										<i class="fa fa-globe"></i>Country:  {{$users[0]->country_name}}
									</li>
									<li>
										<i class="fa fa-map-marker"></i> State: {{$stdata}}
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
							<!--<div class="buttons-div">
									<a href="{{ url('/edit-profile/')."/".$users[0]->slug}}" class="btn btn-primary">Edit Profile</a>
								</div>-->
							</div>
							
						</div>
						<div class="inner-profile-end">
							<div>
								<div class="profile-img">
									@if($users[0]->pic!='')
									<div>
										<img  src="{{ asset('assets')}}/images/jobseekers/{{$users[0]->pic }}"  alt="">
									</div>
									@else
									<div>
									<img  src="{{ asset('assets')}}/images/jobseekers/user-jobseeeker-default.png"  alt="">
									</div>
									@endif
									<!--<a href="#"><i class="fa fa-camera"></i></a>	-->						
								</div>
								<a href="{{ url('/edit-profile/')."/".encrypt($users[0]->slug)}}" class="btn btn-primary">Edit Profile</a>
								<!--<div class="buttons-div">
									<a href="{{ url('/edit-profile/')."/".$users[0]->slug}}" class="btn btn-primary">Edit Profile</a>
								</div> -->
							<!--	<a href="#" class="profile-view"><i class="fa fa-eye"></i> {{$view}} Views</a> -->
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
										@if($comp->start_date!='1970-01-01' && $comp->end_date!='1970-01-01' && $comp->company_name!='')
										<li>
											<b>{{$comp->company_name}}</b>
											<div>
											<b>From</b> {!!date('d M Y', strtotime($comp->start_date)) !!} <b>To</b> 
											{!!date('d M Y', strtotime($comp->end_date)) !!} 
											</div>
										</li>
										@endif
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
				<div class="ijobs_first_sidebar_main_wrapperr mt-0">
				<div class="ijobs_first_sidebar_main_wrapperr mt-0">
					<div class="profile-content-box">
						<div class="row">
							<div class="col-lg-12 col-md-12">
								<div class="ijobs_listing_left_sidebar_wrapper profile-page" style="padding:0; ">
									<div class="row">
										<div class="col-md-12">
										   <div class="cc_featured_product_main_wrapper profile-page pb-3">
												<div class="ijobs_hiring_heading_wrapper ijobs_job_post_heading_wrapper ">
													<h2>Jobs found by your skillset</h2>
												</div>
											</div>                            
										</div>  
									</div>
								   <div class="jobs">
									  <div class="row">
									   @forelse ($jobpost as $job)
										 <div class="col-md-4">
											<a href="{{ url('/jobs/')."/".$job->slug}}">
												@php
												  $data = ( \Carbon\Carbon::parse($job->closing_date) ) < (\Carbon\Carbon::now()) ;
													@endphp
												<div class="job-box @if ($data==true){{'expired'}} @endif">	
													<div class="job-data">
														<div class="job-top">
															<div class="job-img">
																<img src="{{ asset('storage')}}/organization/{{ $job->logo }}"/>
															</div>
															<div class="job-txt">
																<h4>{!!$job->title!!}</h4>
																<p>{!!$job->org_name!!}</p>
															</div>
														</div>
														<p>Experience: {{$job->exp}}</p>
														<p>{{$job->country_name}}, {{$job->state_name}}</p>                                                
													</div>
													<div class="job-footer">
														<p><span>Apply By:</span> <span>{!!date('d M Y', strtotime($job->closing_date))!!}</span></p>
													</div>
												 </div>
											  </a>
										  </div>
										  @empty
										 <h3 style=" text-align: center;">No job found by your skillset</h3>
										 @endforelse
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
</div>
<script>
$(function() {
setTimeout(function() { $("#hideDiv").fadeOut(1500); }, 2000)
})
var head = $("#iframe-doc").contents().find("head");
var css = '<style type="text/css">' +
          '.ndfHFb-c4YZDc-Wrql6b{display:none}; ' +
          '</style>';
$(head).append(css);
</script>
@endsection