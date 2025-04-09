@extends('front.layouts.master')
@section('content')
<style type="text/css">
.ijobs_table_wrapper.profile-table > table {
    border: 1px solid #ddd;

}
.ijobs_table_wrapper.profile-table {
	margin-bottom:20px;
	margin-top:40px;
}
.cc_featured_product_main_wrapper.profile-page {
	float:none;
}
.td-w0 {
    width: 0%;
}
.td-w25 {
    width: 25%;
}
.td-w10 {
    width: 10%;
}
.td-w65 {
    width: 65%;
}
.job-box.subscription .job-data p.text-success {
    color: #12c562;
}
.job-box.subscription .job-data p.text-danger {
    color: #f00;
}
.job-box.subscription .job-data {
    min-height: auto;
}
.job-box.subscription .job-data .job-top {
    margin-bottom: 0;
}
.job-box.subscription .job-footer a{
    color: #f00;
}
.job-box.subscription .job-footer a:hover{
    color: #000000;
}
.job-box.subscription .job-footer a.unsub{
    color: #000000;
}
.job-box.subscription .job-footer a.unsub:hover{
    color: #f00;
}
.job-alert-check-box{
        margin-left: 1%;
    }
    /*.want-job-alert{
        margin-left: 3%;
    }*/
    .text-danger{
        color: red;
    }
	.m-0{
		margin:0px !important;
	}
	.mr-15{
		margin-right:15px;
	}
	.mb-15{
		margin-bottom:15px;
	}
	#job_alert_submain, #funding_alert_submain{
		border: 1px solid #eee;
		margin: 0;
		margin-top: 0px;
		padding-top: 15px;
		padding-bottom: 15px;
		margin-bottom:15px;
	}
</style>

<div class="ijobs_first_sidebar_main_wrapper">
    <div class="container">
        @if(session('status'))
        <h4 class="alert alert-success">{{session('status')}}</h4>
        @endif
        {{-- {{dd($sub_status[0])}} --}}
        <div class="row">
            <div class="col-lg-9 col-md-9">

                	<div class="ijobs_listing_left_sidebar_wrapper">

                        <div class="cc_featured_product_main_wrapper profile-page">
                            <div class="ijobs_hiring_heading_wrapper ijobs_job_post_heading_wrapper mb-3">
                                <h2>My Account </h2>
                            </div>
                            <a href="{{ url('/logout') }}" class="btn btn-primary pull-right">Logout</a>
                        </div>

						<div class="ijobs_table_wrapper profile-table">

							<table class="table table-striped ">
                                <tbody>
                                    <tr>
                                        <td class="td-w10"> Name</td>
                                        <td class="td-w0">:</td>
                                        <td class="td-w65">{{ $userdata->name }}</td>
                                    </tr>
                                    <tr>
                                        <td>Email</td>
                                        <td>:</td>
                                        <td>{{ $userdata->email }}</td>
                                    </tr>
                                    <tr>
                                        <td>Country</td>
                                        <td>:</td>
                                        <td>{{$userdata->country_name}}</td>
                                    </tr>
                                    <tr>
                                        <td>Whatsapp</td>
                                        <td>:</td>
                                        <td>{{ $userdata->phone}}</td>
                                    </tr>

                                </tbody>
                            </table>
						</div>
                        <div class="cc_featured_product_main_wrapper profile-page">
                            <div class="ijobs_hiring_heading_wrapper ijobs_job_post_heading_wrapper mb-3">
                                <h2>Subscriptions </h2>
                            </div>
                        </div>

                        <div class="row">
                        	<div class="col-md-6">
                            	<div class="job-box subscription">
                                    <div class="job-data">
                                        <div class="job-top">
                                        	<div class="job-img">
                                                @if($sub_status[0]->job_status!='0')
                                                <i class="fa fa-bell fa-2x"></i>
                                                @else
                                                <i class="fa fa-bell-o fa-2x"></i>
                                                @endif

                                            </div>
                                            <div class="job-txt">
                                            	<h4>Job Alert</h4>
                                            	@if($sub_status[0]->job_status!='0')
                                                <p class="text-success">Subscribed</p>
                                                @else
                                                 <p class="text-danger">Not Subscribed</p>
                                                @endif
                                            </div>
                                        </div>

                                    </div>
                                    <div class="job-footer">
                                    	<p><span><a href="#" data-toggle="modal" data-target="#jobmodal"><i class="fa fa-pencil"></i> Edit Subscription</a></span>
                                            @if($sub_status[0]->job_status!='0')
                                            <span><a href="{{url('/unsubscribe-job/'.$subscriber->id)}}" class="unsub" onclick="return confirm('Are you sure, you want to unsubscribe this alert?');">Unsubscribe</a></span>
                                            @else
                                            <span><a href="{{url('/subscribe-job/'.$subscriber->id)}}" class="unsub" onclick="return confirm('Are you sure, you want to subscribe this alert?');">Subscribe</a></span>
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                            	<div class="job-box subscription">
                                    <div class="job-data">
                                        <div class="job-top">
                                        	<div class="job-img">
                                                @if($sub_status[0]->funding_status!='0')
                                                <i class="fa fa-bell fa-2x"></i>
                                                @else
                                                <i class="fa fa-bell-o fa-2x"></i>
                                                @endif
                                            </div>
                                            <div class="job-txt">
                                            	<h4>Funding Alert</h4>
                                               	@if($sub_status[0]->funding_status!='0')
                                                <p class="text-success">Subscribed</p>
                                                @else
                                                 <p class="text-danger">Not Subscribed</p>
                                                @endif
                                            </div>
                                        </div>

                                    </div>
                                    <div class="job-footer">
                                    	<p><span><a href="{#" data-toggle="modal" data-target="#fundingmodal"><i class="fa fa-pencil"></i> Edit Subscription</a></span>
                                            @if($sub_status[0]->funding_status!='0')
                                            <span><a href="{{url('/unsubscribe-funding/'.$subscriber->id)}}" class="unsub" onclick="return confirm('Are you sure, you want to unsubscribe this alert?');" >Unsubscribe</a></span>
                                            @else
                                            <span><a href="{{url('/subscribe-funding/'.$subscriber->id)}}" onclick="return confirm('Are you sure, you want to subscribe this alert?');" class="unsub">Subscribe</a></span>
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                    {{-- {{print_r($subscriber->experiance_id)}} --}}
            </div>

            <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">
                <div class="ijobs_first_right_sidebar_main_wrapper">
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="ijobs_add_resume_wrapper">
                                <div class="ijobs_add_resume_img_overlay"></div>
                                <div class="ijobs_add_resume_cont">
                                    <img src="{{ asset('/assets/images/header/logo.png') }}" alt="logo">
                                    <h4>Write for Indevjobs and Get global outreach</h4>
                                    <ul>
                                        <li><a href="#"><i class="fa fa-envelope"></i> editor@indevjobs.org</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <a href="#" class="mt-30 btn btn-side">Job Seekers Sign Up</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade bannerformmodal" tabindex="-1" role="dialog" aria-labelledby="bannerformmodal" aria-hidden="true" id="jobmodal">
<div class="modal-dialog modal-md">
        <div class="modal-content">
          <div class="modal-content">
                <div class="modal-header">
                	<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                	<h4 class="modal-title" id="myModalLabel">Job Alert</h4>
                </div>
                <div class="ijobs_listing_left_sidebar_wrapper" style="border:none; margin-bottom:0;">
                	<form id="jobform" method="POST" action="{{url('/alert-update')}}" name="requestacallform">
                        @csrf
                        <input type="hidden" name="hd" value="{{$subscriber->id}}">
                    	<div id="job_alert_submain" class="row">

                        	<div class="col-md-12">
                                <div class="form-group">
                                    <div class="want-job-alert">
                                    <label for="" class="form-label">Country <span class="text-danger">*</span></label>
                                    <!-- <div class="row">
                                       <div class="col-md-12">
                                            <div class="d-flex">
                                            	<input type="radio" name="job_type" id="" value="National" >
                                            	<span class="job-alert-check-box mr-15">National</span><br>
                                            	<input type="radio" name="job_type" id="" value="InterNational">
                                            	<span class="job-alert-check-box">InterNational</span>
                                            </div>
                                            @error('job_type')
    										<div class="invalid-feedback">{{$errors->first('job_type')}} </div>
											@enderror
                                       </div>
                                    </div> -->
                            	 </div>
                              </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <div class="row">
                                        <div class="want-job-alert">
                                            <div class="col-md-12">
                                                 <select class="form-control basic-select @error('country_id_job') is-invalid @enderror select2-search" data-live-search="true" data-live-search-style="startsWith" name="country_id_job" id="country">
                            <option value="" selected="selected">Select Country</option>
                            @foreach($country as $countrydata)
                            <option value="{{ $countrydata->id }}" {{($subscriber->country_id==$countrydata->id)? "selected":''; }}>{{ $countrydata->name }}</option>
                            @endforeach
                            </select>
                            @error('country_id_job')
                                    <div class="invalid-feedback">{{$errors->first('country_id_job')}} </div>
                            @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="want-job-alert">
                                    <div class="form-group">
                                        <label for="" class="form-label">Skill Set</label>
                                        <div class="row">
                                               @foreach($category as $categorydata)
                                        	<div class="col-md-6">
                                            	<label class="input-checkbox">
                                                    <input type="checkbox" class="checked-radio" name="skill_set[]" id="skill_set" value="{{ $categorydata->id }}"
                                                    @foreach ($sub_cat as $cat)
                                                        @if($cat->category_id==$categorydata->id)
                                                            checked
                                                        @endif
                                                    @endforeach
                                                    >
                                                    <span class="checkmark"></span> {{ $categorydata->name }}
                                                </label>
                                            </div>
                                            @endforeach
                                              @error('skill_set')
    <div class="invalid-feedback">{{$errors->first('skill_set')}} </div>
@enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="want-job-alert">
                                      <label for="" class="form-label">Experience (optional)</label>
                                      <div class="row">
                                          <div class="col-md-12">
                                              <div class="form-group">
                                                  <select class="form-control basic-select @error('experiance_id') is-invalid @enderror select2-search" data-live-search="true" data-live-search-style="startsWith" name="experiance_id">
                                            <option value="" selected="selected">Select Experience</option>
                      @foreach($experiances as $experiance)

                    <option value="{{ $experiance->id }}" {{($subscriber->experiance_id==$experiance->id) ? 'selected' : '';}}>{{ $experiance->name }}</option>

                    @endforeach
                  </select>
                  @error('experiance_id')
    <div class="invalid-feedback">{{$errors->first('experiance_id')}} </div>
@enderror
                                              </div>
                                          </div>
                                      </div>
                                </div>
                            </div>
                            <div class="col-md-12 text-right">
                             <button type="submit" class="btn btn-primary" name="job_submit">Submit</button>
                            </div>



                        </div>
                    </form>
                </div>
           </div>
        </div>
      </div>
    </div>

<div class="modal fade bannerformmodal" tabindex="-1" role="dialog" aria-labelledby="bannerformmodal" aria-hidden="true" id="fundingmodal">
<div class="modal-dialog modal-md">
        <div class="modal-content">
          <div class="modal-content">
                <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title" id="myModalLabel">Funding Opportunity Alert</h4>
                </div>

                	<div class="ijobs_listing_left_sidebar_wrapper" style="border:none; margin-bottom:0;">
                     <form id="fundingform" method="POST" action="{{url('/alert-update')}}" name="requestacallform">
                        @csrf
                        <input type="hidden" name="hd" value="{{$subscriber->id}}">
                            	<div id="funding_alert_submain" class="row">
                                <div class="col-md-12">
                                <div class="want-job-alert">
                                    <div class="form-group">
                                        <label for="" class="form-label">Country <span class="text-danger">*</span></label>
                                        <!-- <div class="row">
                                            <div class="col-md-12">
                                            	<div class="d-flex">
                                               <input type="radio" name="funding_type" id="" value="National" ><span class="job-alert-check-box mr-15">National</span><br>

                                            <input type="radio" name="funding_type" id="" value="InterNational"><span class="job-alert-check-box">InterNational</span></div>
                                             @error('funding_type')
                                    <div class="invalid-feedback">{{$errors->first('funding_type')}} </div>
                                           @enderror     </div>


                                            </div> -->
                                                    <div class="row">
                                                        <div class="want-job-alert">
                                                            <div class="col-md-12">
                                                                 <select class="form-control basic-select @error('country_id_job') is-invalid @enderror select2-search" data-live-search="true" data-live-search-style="startsWith" name="country_id_funding" id="country_funding">
                                    <option value="" selected="selected">Select Country</option>
                                    @foreach($country as $countrydata)
                                    <option value="{{ $countrydata->id }}" {{($subscriber->country_id_funding==$countrydata->id)? "selected":''; }}>
                                        {{ $countrydata->name }}</option>
                                   @endforeach
                                  </select>
                                  @error('country_id_job')
                    <div class="invalid-feedback">{{$errors->first('country_id_job')}} </div>
                @enderror
                                                            </div>
                                                        </div>
                                                    </div>

                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="want-job-alert">
                                        <div class="form-group">
                                            <label for="" class="form-label">Work Area</label>
                                            <div class="row">
                                                  @foreach($work as $categorydata)
                                        	<div class="col-md-6">
                                            	<label class="input-checkbox">
                                                    <input type="checkbox" class="checked-radio" name="work_area[]" id="work_area" value="{{ $categorydata->id }}"
                                                    @foreach ($sub_work as $wok)
                                                        @if($wok->work_id==$categorydata->id)
                                                            checked
                                                        @endif
                                                    @endforeach
                                                    >
                                                    <span class="checkmark"></span> {{ $categorydata->name }}
                                                </label>
                                            </div>
                                            @endforeach
                                              @error('work_area')
                <div class="invalid-feedback">{{$errors->first('work_area')}} </div>
                                             @enderror
                                            </div>
                                        </div>
                                    </div>
                               	</div>

                            <div class="col-md-12 text-right">
                            	<button type="submit" name="funding_submit" class="btn btn-primary">Submit</button>
                            </div>
						</div>
                    </form>
                    </div>

        </div>
        </div>
      </div>
    </div>


@endsection
