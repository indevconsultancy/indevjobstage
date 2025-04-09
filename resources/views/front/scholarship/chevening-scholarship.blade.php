@extends('front.layouts.master')
@section('title')
	{{$users[0]->scholarship_name}}@endsection
@section('content')

<script  src="https://platform-api.sharethis.com/js/sharethis.js#property=6279fca9c199720019a382be&product=inline-share-buttons" async="async">

</script>
<div class="breadcrumb-bg">
  <div class="container">
    <div class=" breadcrumb-div mb-0">
      <div>
        <h4>{{$users[0]->scholarship_name}}</h4>
      </div>
      <div>
        <div class="ijobs_tittle_breadcrumb_wrapper">
          <ul>
            <li><a href="index.php">Home</a> <i class="fa fa-angle-right"></i></li>
            <li>Scholarship Details</li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="ijobs_first_sidebar_main_wrapper">
  <div class="container">
    <div class="row">
      <div class="col-lg-9 col-md-9 col-sm-12 col-xs-12">
        <div class="row">
          <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="ijobs_listing_left_sidebar_wrapper">
              <div class="cc_featured_product_main_wrapper">
                <div class="ijobs_hiring_heading_wrapper ijobs_job_post_heading_wrapper mb-3">
                  <h2>Program(s): {{$course_name}}</h2>
                </div>
              </div>
              <h3>Details: </h3>
              <p class="text-justify">{!!$users[0]->description!!}
			   <h3>Supported by: </h3>
              <p class="text-justify">{{$spons_name}}</p>
			  <h3>Eligibility: </h3>
              <p class="text-justify">{!!$users[0]->eligibility!!}
			  <h3>Application and Selection Procedure: </h3>
              <p class="text-justify">{!!$users[0]->app_sel_procedure!!}
			  <h3>Documents: </h3>
              <p class="text-justify">{!!$users[0]->document!!}
			  <h3>Date and Deadline:</h3>
              <p class="text-justify">{!!$users[0]->date_deadlines!!}
              <h3>Source : </h3>
              <a href="{{$users[0]->source_url}}" rel="nofollow" target="_blank"><p class="text-justify">{{$users[0]->source_url}}</p></a>
              <div class="sharethis-inline-share-buttons st-center st-has-labels  st-inline-share-buttons st-animated" id="st-1">
                <div class="st-btn st-first" data-network="facebook" style="display: inline-block;">
                  <img alt="facebook sharing button" src="https://platform-cdn.sharethis.com/img/facebook.svg">
                  <span class="st-label">Share</span>
                </div>
                <div class="st-btn" data-network="twitter" style="display: inline-block;">
                  <img alt="twitter sharing button" src="https://platform-cdn.sharethis.com/img/twitter.svg">
                  <span class="st-label">Tweet</span>
                </div>
                <div class="st-btn" data-network="email" style="display: inline-block;">
                  <img alt="email sharing button" src="https://platform-cdn.sharethis.com/img/email.svg">
                  <span class="st-label">Email</span>
                </div>
                <div class="st-btn" data-network="linkedin" style="display: inline-block;">
                  <img alt="linkedin sharing button" src="https://platform-cdn.sharethis.com/img/linkedin.svg">
                  <span class="st-label">Share</span>
                </div>
                <div class="st-btn st-last" data-network="whatsapp" style="display: inline-block;">
                  <img alt="whatsapp sharing button" src="https://platform-cdn.sharethis.com/img/whatsapp.svg">
                  <span class="st-label">Share</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">
        <div class="row">
          <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="ijobs_rightside_career_wrapper">
              <div class="ijobs_rightside_career_heading_a">
                <h4>Program Country(s)</h4>
                <p>{{$country_name}}</p>
              </div>
            </div>
          </div>
		    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="ijobs_rightside_career_wrapper">
              <div class="ijobs_rightside_career_heading_a">
                <h4>Subject(s)</h4>
                <p>{{$subj_name}}</p>
              </div>
            </div>
          </div>
		    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="ijobs_rightside_career_wrapper">
              <div class="ijobs_rightside_career_heading_a">
                <h4>Durations</h4>
                <p>{{$duration[0]->duration_value}} {{$durationcatnm[0]->duration_category_name}}</p>
              </div>
            </div>
          </div>
          <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="ijobs_rightside_career_wrapper">
              <div class="ijobs_rightside_career_heading_a">
                <h4>Grant Details</h4>
               <p>{{$users[0]->amount}}</p>
              </div>
            </div>
          </div>
		  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="ijobs_rightside_career_wrapper">
              <div class="ijobs_rightside_career_heading_a">
                <h4>Eligible Country(s)</h4>
               <p>{{$users[0]->eligible_country}}</p>
              </div>
            </div>
          </div>
        </div>
		<a href="https://validator.w3.org/check?uri=https://www.indevconsultancy.com/business-development-executive-at-indev.php"  target="_blank"><img src="http://www.w3.org/Icons/valid-xhtml10" alt="Valid XHTML 1.0!" height="31" width="88" /></a>
      </div>
    </div>
  </div>
</div>
@endsection