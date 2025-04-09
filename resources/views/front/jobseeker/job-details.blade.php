@extends('front.layouts.master')
@section('title',  $job->title.' job in ' .  $job->State->name .', '.  $job->Country->name.' at '. $job->Organization->name )
@section('content')
<style>
.ijobs_listing_left_sidebar_wrapper a{
    color: #337ab7;
}
.job-txt a{
    color: #337ab7;
}
.skill_required{
    color: #392ab1;
    font-weight: 700;
    font-size: smaller;
    text-decoration: underline;
}
.expired{
    color: #ffffff;
    background: red;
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
            @php
                $data = ( \Carbon\Carbon::parse($job->closing_date) ) < (\Carbon\Carbon::now()) ;
            @endphp
                <h4>{{ $job->title }} 
                    @if ($data==true)
                    <span class="expired" >{{"Expired"}}</span>
                    @endif 
                </h4>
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
                                    <div class="job-top">
                                        <div class="job-img">
                                            <img src="{{ asset('storage')}}/organization/{{ $job->Organization->logo }}"/>
                                        </div>
                                        <div class="job-txt">
                                            <div><h4 class="inner-job">{{ $job->title }}</h4></div>
                                            <div class="job-short-desc">
                                            	<div>
                                                	<p><i class="fa fa-building"></i> {{ $job->Organization->name }}</p>
                                                    <p><i class="fa fa-map-marker"></i> <a class="redir_link" href="{{url('/'.'?country='.$job->Country->id.'&city='.$job->State->id)}}">{{ $job->State->name }}, {{ $job->Country->name }}</a></p>
                                                </div>
                                                <div>
                                                	<p><i class="fa fa-briefcase"></i> Experience: <a class="redir_link" href="{{url('/'.'?experiance='.$job->experiance_id)}}"> {{ $job->Experiance->name }} </a></p>
                                                    <p><i class="fa fa-graduation-cap"></i> Skill Required :  <a class="redir_link" href="{{url('/'.'?skills='.$job->CategoryJobpostCategory[0]->category_id)}}"><span>  @php echo implode(',',$catarr); @endphp</span></a></p>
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
                    </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">
                <div class="ijobs_first_right_sidebar_main_wrapper">
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="side-bar">
                                <div class="top-bar">
                                    <h3>Premium Jobs</h3>
                                </div>
                                <div class="row">
                                    @includeIf('front.job.paidjob')
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="side-bar">
                               <div id="leatest_story" >sss</div>
                            </div>
                        </div>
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
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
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
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- jp first sidebar Wrapper End -->

@endsection