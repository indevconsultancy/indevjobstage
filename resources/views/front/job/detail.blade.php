@extends('front.layouts.master')
@section('title',  $job->title.' at '.$job->Organization->name .' in ' .  $job->State->name .', '.  $job->Country->name )
@section('meta_keywords',  $job->title.' at '.$job->Organization->name .', Jobs in ' .$job->Organization->name. ', '. $job->Experiance->name .' experience jobs in '.  $job->Country->name . ', ' . $job->Organization->name . ' Jobs, '.$job->title. ' job with '.$job->Experiance->name . ' of experience' )
@section('meta_description', $job->Organization->name.' is looking for a '.$job->title.' with '.$job->Experiance->name.' of experience. The position will be based out of ' .  $job->State->name .', '.  $job->Country->name.' at '. $job->Organization->name)
@section('content')

<style>
.ijobs_listing_left_sidebar_wrapper a{
    color: #337ab7;
}
.job-txt a{
    color: #337ab7;
}
@media only screen and (max-width:991px){
	.job-details .job-data {
		display: block;
	}
}
.job-details .job-data {
    display: block;
}
.top-right-side-content{
    margin: 6% 0 0 15%;
}
.skill_required{
    color: #392ab1;
    font-weight: 700;
    font-size: smaller;
    text-decoration: underline;
}
.apply_by{
    color: black;
    font-size: 1rem;
}
/* .job-location-experience {
    min-width: 223px;
    margin-left: 21%;
} */
.redir_link{
    text-decoration: underline;
    color: #337ab7;
}
</style>
<script type="text/javascript" src="https://platform-api.sharethis.com/js/sharethis.js#property=6279fca9c199720019a382be&product=inline-share-buttons" async="async">
</script>

@php 
$catarr = array();
foreach ($job->CategoryJobpostCategory as $key => $value) {
  foreach($value->Category as $catdata)
  {
  $catarr[] = $catdata->name;
  }
}

@endphp
<!-- Header Wrapper End -->
<div class="breadcrumb-bg">
    <div class="container">
        <div class=" breadcrumb-div mb-0">
            <div>
                <h4>{{ $job->title }} at {{ $job->Organization->name }}</h4>
            </div>
            <div>
                <div class="ijobs_tittle_breadcrumb_wrapper">
                    <ul>
                        <li><a href="{{ url('/') }}">Home</a> <i class="fa fa-angle-right"></i></li>
                        <li>Job Detail </li>
                    </ul>
                </div>
            </div>
        </div>
     </div>        
</div>
<!-- jp tittle slider Wrapper Start -->

</div>
<!-- jp tittle slider Wrapper End -->
<!-- jp first sidebar Wrapper Start -->
<div class="ijobs_first_sidebar_main_wrapper">
    <div class="container">
        <div class="row">
        
            <div class="col-lg-9 col-md-9 col-sm-12 col-xs-12">
                <div class="row">
                    
                
                    <div class="col-md-12">
                        
                            <div class="job-box job-details">
                                <div class="job-data">
                                    <div class="job-top justify-c-left">
                                        <div class="job-img mr-2">
                                            <img src="{{ asset('storage')}}/organization/{{ $job->Organization->logo }}"/>
                                        </div>
                                        <div class="job-txt"style="display: block; margin-left: 9px;">
                                            <div><h4 class="inner-job">{{ $job->title }} </h4></div>
                                            <div class="job-short-desc">
                                            	<div>
                                                	<p><span style="color: red"><i class="fa fa-building"></i></span> {{ $job->Organization->name }}</p>
                                                    <p><span style="color: red"><i class="fa fa-map-marker"></i></span> <a class="redir_link" href="{{url('/'.'?country='.$job->Country->id.'&city='.$job->State->id)}}">{{ $job->State->name }}, {{ $job->Country->name }}</a></p>
                                                </div>
                                                <div>
                                                	<p><span style="color: red"><i class="fa fa-briefcase"></i></span> Experience: <a class="redir_link" href="{{url('/'.'?experiance='.$job->experiance_id)}}"> {{ $job->Experiance->name }} </a></p>
                                                    <p><span style="color: red"><i class="fa fa-graduation-cap"></i></span> Skill Required:  <a class="redir_link" href="{{url('/'.'?skills='.$job->CategoryJobpostCategory[0]->category_id)}}"><span>  @php echo implode(',',$catarr); @endphp</span></a></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    
                                    
                                </div>
                                <div class="job-footer">
                                    <p><span><i class="fa fa-calendar"></i> Apply By: {{ $job->closing_date }}</span> <span></span></p>
                                </div>
                            </div>
                        
                    </div>
                    <div class="col-md-12" style="text-align: center">
                        @if($job->is_paid != '1')
                        <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-7668498691138814"
                            crossorigin="anonymous"></script>
                        <!-- Unit2 -->
                        <ins class="adsbygoogle"
                            style="display:inline-block;width:728px;height:90px"
                            data-ad-client="ca-pub-7668498691138814"
                            data-ad-slot="5285790500"></ins>
                        <script>
                            (adsbygoogle = window.adsbygoogle || []).push({});
                        </script>   
                        @endif
                        
                       </div>
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    
                       
                        <div class="ijobs_listing_left_sidebar_wrapper">
                            <div class="cc_featured_product_main_wrapper">
                                <div class="ijobs_hiring_heading_wrapper ijobs_job_post_heading_wrapper mb-3">
                                    <h2>Job Description</h2>
                                </div>
                            </div>
                            <!-- <h3>Description</h3> -->
                            <p class="text-justify">{!! $job->description !!}</p>

  <div class="sharethis-inline-share-buttons"></div>
                  <!---  <form action="" method="post" class="form-recommend">
                    <div class="cc_featured_product_main_wrapper">
                        <div class="ijobs_hiring_heading_wrapper ijobs_job_post_heading_wrapper mb-3">
                            <!-- <h2>Recommend your friend</h2>
                            
                        </div>
                    </div>
                    <!-- <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                        
                            <div class="formsix-pos">
                                <div class="form-group i-email">
                                    <input type="email" class="form-control" required="" id="email1" placeholder="Your Email*">
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                            <div class="formsix-pos">
                                <div class="form-group i-email">
                                    <input type="email" class="form-control" required="" id="email2" placeholder="Your Friend's Email*">
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <button type="submit" name="submit" class="submit_btn"><i class="fa fa-paper-plane"></i> Submit</button>
                                
                        </div>
                    </div> -->
                    </form>
                        </div>
                    </div>
                    
                </div>
            </div>
            
            <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">
                <div class="ijobs_first_right_sidebar_main_wrapper">
                    <div class="row">

                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
					
                            @if($pjobs_count>0)
								<div class="side-bar">
									<div class="top-bar">
										<h3>Premium Jobs</h3>
									</div>
									<div class="row">
										@includeIf('front.job.paidjob')
									</div>
								</div>
							@endif
                        
						<div class="side-bar">
							<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding: 0;">
								<div class="ijobs_add_resume_wrapper">
									<div class="ijobs_add_resume_img_overlay"></div>
									<div class="ijobs_add_resume_cont">
										<h4>Get instant alert on jobs and funding opportunities</h4>
										<ul>
											<li><a href="{{route('createalert')}}"> Register Here</a></li>
										</ul>
									</div>
								</div>
							</div>
								
								<div class="row">
									<div class="col-md-12">
										<div class="article-sld">
										</div>
									</div>
								</div>
					  </div>
						
                        
                        @if($job->is_paid != '1')
                        <div class="side-bar mt-30 pt-0 pb-0">
                            <div class="row" >
                            <div class="ads">
								@include('ads.unit3')
							</div>
							</div>
                       </div>
                        @endif
                        

                    {{-- <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="side-bar">
                                <div class="top-bar">
                                    <!-- <h3>Premium Jobs</h3> -->
                                </div>
                                <div class="row">
                                   <!-- Vertical1 -->
                                
                                </div>
                            </div>
                        </div> --}}
					</div>
                        @if($job->is_paid == '1')
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="ijobs_add_resume_wrapper">
                                <div class="ijobs_add_resume_img_overlay"></div>
                                <div class="ijobs_add_resume_cont">
                                    <img src="{{ asset('assets/images/header/logo2.png')}}" alt="logo" />
                                    <h4>Write for Indevjobs and Get global outreach</h4>
                                    <ul>
                                        <li><a href="#"><i class="fa fa-envelope"></i>  editor@indevjobs.org</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        @endif

                        {{-- @if($job->is_paid == '0')
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-top: 73%;">
                            <div class="ijobs_add_resume_wrapper">
                                <div class="ijobs_add_resume_img_overlay"></div>
                                <div class="ijobs_add_resume_cont">
                                    <img src="{{ asset('assets/images/header/logo2.png')}}" alt="logo" />
                                    <h4>Write for Indevjobs and Get global outreach</h4>
                                    <ul>
                                        <li><a href="#"><i class="fa fa-envelope"></i>  editor@indevjobs.org</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        @endif --}}
                        
                        
                        {{-- <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            
                        </div> --}}
						 
                        {{-- <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            
                            <div class="side-bar mt-30">
                                <div class="top-bar">
                                    <h3>Latest Articles</h3>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="article-sld">
                                            @foreach ($popularpost as $popularpostdata) 
                                            @php 
                              $posturl1 = "career/".$popularpostdata->StoryType['0']->Type['0']->slug."/".$popularpostdata->slug;
                            
                                                           @endphp 
                                            <div>
                                                <a href="{{ url('/'.$posturl1) }}">
                                                    <div class="job-list article">
                                                        <div class="job-img">
                                                            <div>
                                                                <img src="{{ asset('storage')}}/story/thumbnail/{{ $popularpostdata->thumbnail }}"/>
                                                            </div>
                                                        </div>
                                                        <div class="job-data">
                                                            <h4>{{ $popularpostdata->title }} </h4>
                                                            <p class="tags">
                                                                <span><i class="fa fa-user"></i></span> {{ $popularpostdata->Author->name }}
                                                                <span><i class="fa fa-calendar"></i></span>  {{ $popularpostdata->created_at }}
                                                            </p>
                                                            <p>The following article provides some very specific tips for a....</p>
                                                        </div>
                                                    </div>
                                                </a>
                                            </div>
                                           @endforeach
                                        </div>
                                    </div>
                                    
                                </div>
                            </div>
                        
                        
                            
                        </div> --}}
                        
                        
                    </div>
                </div>
            </div>
        </div>
        
        
        
        
    </div>
</div>
<!-- jp first sidebar Wrapper End -->

<script type="application/ld+json">
    {
      "@context": "https://schema.org/",
      "@type": "JobPosting",
      "title": "{{$job->title}}",
      "description": "{{$job->description}}",
      "hiringOrganization" : {
        "@type": "Organization",
        "name": "{{$job->Organization->name}}"
      },
      "datePosted": "{{$job->created_at}}",
      "validThrough": "{{$job->closing_date}}",
      "jobLocation": {
        "@type": "Place",
        "address": {
          "@type": "PostalAddress",
          "streetAddress": "{{$job->State->name}}",
          "addressLocality": "",
          "postalCode": "",
          "addressCountry": "{{$job->Country->name}}"
        }
      }
    }
    </script>
@endsection