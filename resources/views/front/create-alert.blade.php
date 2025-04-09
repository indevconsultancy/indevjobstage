@extends('front.layouts.master')
@section('title',  'Get Funding and Job Information Instantly' )
@section('meta_keywords',  'Subscribe here and get information on job and funding information from UN Agency, International NGOs' )
@section('meta_description', 'Funding for NGOs, Jobs in UN, World Bank')
@section('content')
<style>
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

	/* Quiz Css */
.mockup-test-container{
	padding: 15px 15px;
	background-color: #fff;
	border-radius: 4px;
	box-shadow: 0 0 10px 0 rgb(0 24 128 / 10%);
	display: block;
	position: relative;
}
.mockup-test-container.observation-sheet {
    padding: 0px;
    background-color: #fff;
    border-radius: 0px;
    box-shadow: none;
    display: block;
    position: relative;
}
.row-bottom.custom-margin{
	margin-bottom:20px !important;
}

#msform fieldset:not(:first-of-type) {
	display: none;
}


#msform .action-button {
	width: 100px;
	cursor: pointer;
	margin: 10px 0px 10px 5px;
	float: right
}

.job-alert{
    margin-top: 2%;
}

.note-bene{
    font-style: initial;
    color: red;
    font-weight: 700;
}

button.disabled {
     pointer-events: none;
}
button.enabled {
    pointer-events: auto;
}
</style>
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
<div class="breadcrumb-bg">
    <div class="container">
        <div class=" breadcrumb-div mb-0">
            <div>
                <h4>Get Alert from Indevjobs</h4>
            </div>
            <div>
                <div class="ijobs_tittle_breadcrumb_wrapper">
                    <ul>
                        <li><a href="{{url('/')}}">Home</a> <i class="fa fa-angle-right"></i></li>
                        <li>Get Alert from Indevjobs </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
{{-- Error Messages --}}
@if (count($errors) > 0)
        <div class="alert alert-danger">
            <ol>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ol>
        </div>
    @endif

    @if (session('status'))
    <h4 class="alert alert-warning">{{session('status')}}</h4>
    @endif
<div class="ijobs_first_sidebar_main_wrapper">

    <div class="container">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            	<div class="ijobs_listing_left_sidebar_wrapper">
                	<div class="row">
                    	<div class="col-md-12">
                            
                            <div class="row">
                                <div class="col-md-10 offset-md-1">
                        	<div class="mockup-test-container mb-4">
                                <p>Subscribe here and get information on job and funding information from UN Agency, Corporate Social Responsibility (CSR) unit of the private entity and International NGOs.</p>
                        <form id="msform" method="POST" action="{{ route('alert-register') }}">

                            @csrf

                            <input type="hidden" name="password" value="{{ implode($pass);}}">
                            <input type="hidden" name="user_type" value="subscriber">
                            {{-- {{ implode($pass);}} --}}
                            <fieldset id="alert-first">

                            <div class="row">
                            	<div class="col-md-12" id="username">
                                    <div class="form-group">
                                        <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                                        <input type="text" name="name" id="name" class="form-control" placeholder="Enter Your Name" required>
                                                @error('name')
                                                    <div class="error-msg">{{$errors->first('name')}} </div>
                                                @enderror
                                    </div>
                                </div>
                                <div class="col-md-12" id="email_id">
                                    <div class="form-group">
                                        <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                        <input type="email" name="email" id="" class="form-control" placeholder="Enter Your Email ID" required>
                                         @error('email')
                                            <div class="error-msg">{{$errors->first('email')}} </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-12" id="whatsapp">
                                    <div class="form-group">
                                        <label for="country_id" class="form-label">WhatsApp</label>
                                        <div class="row mb-2" >
                                            <div class="col-md-3">
                                                 <select class="form-control basic-select @error('country_id') is-invalid @enderror" name="country_id" required>
                                                    <option value="">Select Country</option>
                                                    @foreach($country as $countrydata)
                                                    <option value="{{ $countrydata->id }}">{{ $countrydata->name }}</option>
                                                   @endforeach
                                                </select>
                                                @error('country_id')
                                                    <div class="invalid-feedback">{{$errors->first('country_id')}} </div>
                                                @enderror
                                            </div>
                                            <div class="col-md-9">
                                                <input type="number" name="phone" id="" class="form-control" placeholder="Mobile Number">
                                                 @error('phone')
                                                    <div class="error-msg">{{$errors->first('phone')}} </div>
                                                 @enderror
                                            </div>

                                        </div>

                                        <div class="col-md-12 job-alert">
                                            <div class="d-flex align-items-center mb-15">
                                                <input type="checkbox" name="job_alert" id="job_alert_main" class="m-0" value="1" ><span class="job-alert-check-box"><h5 id="text_job">I Want a Job Alert</h5></span>
                                            </div>
                                        </div>

                                            <div class="col-md-12">
                                                <div class="d-flex align-items-center mb-15">
                                                    <input type="checkbox" name="funding_alert" id="funding_alert_main" class="m-0" value="2"><span class="job-alert-check-box"><h5 id="text_funding">I Want a Funding Opportunity Alert</h5></span>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                            <div class="g-recaptcha" data-sitekey="6Le4PrchAAAAACn3rhzvoVbxvwAiS9u1qSGiBOxC"></div>
                                        </div>
											<?php /*?><div class="col-md-9">
												<div class="d-flex align-items-center mb-15">
														<h5 class="tag-line"><span class="note-bene">NB:</span> You need to select job alert or funding alert or both to proceed further.</h5>
												</div>
											</div><?php */?>

                                    </div>
                                    {{-- <?php /*?><div  id="danger-check1" class="mt-3">
                                    <span class="alert alert-danger"><span class="note-bene">NB:</span> You need to select job alert or funding alert or both to proceed further.</span>
                                </div><?php */?> --}}

                                </div>
                                <!-- <h5 class="">You need to select job alert or funding alert or both to proceed further.</h5>
                                <hr class="m-t20">-->
                            </div>
							<div class="alert alert-danger alert-dismissible mt-5" role="alert" id="checked-alert">
                              <strong>Sorry!</strong> You need to select job alert or funding alert or both to proceed further.
                            </div>
                            <button class="btn btn-primary next action-button" id='next' type="button">Next</button>

                            </fieldset>

							<fieldset>
                            	<div id="job-field-container">


                                </div>
                                <div id="funding-field-container">


                                </div>
                                <div id="job_submit">
                                    <div class="col-md-8" >
                                            <input type="checkbox" name="" id="myCheck123"><span class="job-alert-check-box" required><span id="code-dragon">I agree to receive funding and job alerts from Indevjobs.</span> </span>
                                    </div>
                                    <div class="col-md-4 text-right">

                                        <input type="submit" value="Submit" id="submit" class="btn btn-primary btn-outline mt-2">
                                    </div>
                                </div>
                               <button class="btn btn-primary next action-button" id='next2' type="button">Next</button>
                               <button id="c1" class="btn btn-secondary previous action-button" type="button">Previous</button>
							</fieldset>

                            <fieldset>
                            	<div id="funding-field-container2">


                                </div>
                                <div id="job_submit2">
                                    <div class="col-md-8" >
                                            <input type="checkbox" name="" id="myCheck" required><span class="job-alert-check-box" id="i-agree">I agree to receive funding and job alerts from Indevjobs.</span>
                                            {{-- <ol>
                                                <li><em> By signing up in this form you will be able to get notifications of jobs and funding opportunities from Indevjobs.
                                                </em></li>
                                                <li><em> We respect your privacy and your Personal details submitted will remain in safe Custody</em></li>
                                            </ol> --}}
                                    </div>
                                    <div class="col-md-4 text-right">

                                        <input type="submit" value="Submit" id="submit" class="btn btn-primary btn-outline mt-2">
                                    </div>
                                </div>
                               <button id="c1" class="btn btn-secondary previous action-button" type="button" >Previous</button>
							</fieldset>


                        </form>
                     </div>
                        </div>
                    </div>
                        </div>
                    </div>
                </div>
            </div>







                	{{-- <form method="POST" action="{{ route('register') }}">
                	     @csrf
                	     <input type="hidden" name="password" value="Indev@456">
                	     <input type="hidden" name="user_type" value="subscriber">

                    	<div class="row">
                        	<div class="col-md-12" id="username">
                                <div class="form-group">
                                    <label for="" class="form-label">Name <span class="text-danger">*</span></label>
                                    <input type="text" name="name" id="" class="form-control" placeholder="Enter Your Name" required>
                                            @error('name')
                                                <div class="error-msg">{{$errors->first('name')}} </div>
                                            @enderror
                                </div>
                            </div>
                            <div class="col-md-12" id="email_id">
                                <div class="form-group">
                                    <label for="" class="form-label">Email <span class="text-danger">*</span></label>
                                    <input type="email" name="email" id="" class="form-control" placeholder="example@email.com" required>
                                                     @error('email')
                                                        <div class="error-msg">{{$errors->first('email')}} </div>
                                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-12" id="whatsapp">
                                <div class="form-group">
                                    <label for="" class="form-label">WhatsApp</label>
                                    <div class="row" >
                                        <div class="col-md-3">
                                             <select class="form-control basic-select @error('country_id') is-invalid @enderror" name="country_id" required>
                                                <option value="">Select Country</option>
                                                @foreach($country as $countrydata)
                                                <option value="{{ $countrydata->id }}">{{ $countrydata->name }}</option>
                                               @endforeach
                  						    </select>
                                            @error('country_id')
                                                <div class="invalid-feedback">{{$errors->first('country_id')}} </div>
                                            @enderror
                                        </div>
                                        <div class="col-md-9">
                                            <input type="number" name="phone" id="" class="form-control" placeholder="Mobile Number">
                                             @error('phone')
                                                <div class="error-msg">{{$errors->first('phone')}} </div>
                                             @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                            <div class="d-flex align-items-center mb-15">
                            	<input type="checkbox" name="" id="job_alert_main" class="m-0" ><span class="job-alert-check-box"><h5 id="text_job">I Want a Job Alert</h5></span>
                                </div>
                            </div>
                            <div class="col-md-12">
                            	<div id="job_alert_submain" class="row">
                                <div class="col-md-12">
                                    <div class="form-group">

                                        <div class="want-job-alert">
                                        <label for="" class="form-label">Category <span class="text-danger">*</span></label>
                                        <div class="row">
                                            <div class="col-md-12">
                                            <div class="d-flex">
                                            <input type="checkbox" name="job_type[]" id="" value="National" ><span class="job-alert-check-box mr-15">National</span><br>

                                            <input type="checkbox" name="job_type[]" id="" value="InterNational"><span class="job-alert-check-box">InterNational</span></div>
                                             @error('job_type')
                                                <div class="invalid-feedback">{{$errors->first('job_type')}} </div>
                                            @enderror
                                            </div>
                                        </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">

                                        <div class="row">
                                        <div class="want-job-alert">
                                            <div class="col-md-6">
                                                  <select class="form-control basic-select @error('country_id_job') is-invalid @enderror select2-search" data-live-search="true" data-live-search-style="startsWith" name="country_id_job" id="country">
                    <option value="" selected="selected">Select Country</option>
                    @foreach($country as $countrydata)
                    <option value="{{ $countrydata->id }}">{{ $countrydata->name }}</option>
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
                                                    <input type="checkbox" class="checked-radio" name="skill_set[]" id="skill_set" value="{{ $categorydata->id }}">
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
                                            <div class="col-md-6">
                                            <div class="form-group">
                                            <select class="form-control basic-select @error('experiance_id') is-invalid @enderror select2-search" data-live-search="true" data-live-search-style="startsWith" name="experiance_id">
                                            <option value="" selected="selected">Select Experience</option>
                                                @foreach($experiances as $experiance)
                                                <option value="{{ $experiance->id }}">{{ $experiance->name }}</option>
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
                                </div>
                            </div>


                          <!--  <div class="col-md-12">
                            <div class="d-flex align-items-center mb-15">
                            	<input type="checkbox" name="" id="funding_alert_main" class="m-0"><span class="job-alert-check-box"><h5 id="text_funding">I Want a Funding Opportunbity Alert</h5></span>
                                </div>
                            </div> -->
                            <div class="col-md-12">
                            	<div id="funding_alert_submain" class="row">
                                <div class="col-md-12">
                                <div class="want-job-alert">
                                    <div class="form-group">
                                        <label for="" class="form-label">Category <span class="text-danger">*</span></label>
                                        <div class="row">
                                            <div class="col-md-12">
                                            	<div class="d-flex">
                                                <input type="checkbox" name="funding_type[]" id="" value="National" ><span class="job-alert-check-box mr-15">National</span><br>

                                            <input type="checkbox" name="funding_type[]" id="" value="InterNational"><span class="job-alert-check-box">InterNational</span></div>
                                             @error('funding_type')
													<div class="invalid-feedback">{{$errors->first('funding_type')}} </div>
												@enderror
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
														<input type="checkbox" class="checked-radio" name="work_area[]" id="work_area" value="{{ $categorydata->id }}">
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

                             <div class="col-md-12">
                             	<hr />
                             </div>


                            <div id="agree_check">
                            <div class="col-md-8" >
                                    <input type="checkbox" name="" id=""><span class="job-alert-check-box">I agree to receive funding and job alerts from Indevjobs.</span>
                                </div>
                                <div class="col-md-4 text-right">
                                    <input type="submit" value="Submit" class="btn btn-primary btn-outline mt-2">
                                </div>

                            </div>

                        </div>
                    </form> --}}
                    {{-- <div class="col-md-12 text-right">
                        <button type="button" class="btn btn-primary btn-outline mt-2" id="next" disabled>Next</button>
                     </div> --}}
                </div>
            </div>
        </div>
            {{-- <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">
                <div class="ijobs_first_right_sidebar_main_wrapper">
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="ijobs_add_resume_wrapper">
                                <div class="ijobs_add_resume_img_overlay"></div>
                                <div class="ijobs_add_resume_cont">
                                    <img src="https://stage.indevjobs.org/public/assets/images/header/logo.png"
                                        alt="logo">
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
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="ijobs_rightside_career_wrapper mt-30">
                                <div class="ijobs_rightside_career_heading">
                                    <h4>On Facebook</h4>
                                </div>
                                <div class="ijobs_rightside_career_main_content ">
                                    <div class="fb-page" data-href="https://www.facebook.com/indevjobs.org/"
                                        data-tabs="timeline" data-width="" data-height="" data-small-header="true"
                                        data-adapt-container-width="true" data-hide-cover="true"
                                        data-show-facepile="false"></div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div> --}}
        </div>
    </div>
</div>
<script>
//$('#next').prop('disabled',true);
$('#checked-alert').hide();
/*$('#next').click(function () {
	if(!$('#funding_alert_main').is(":checked") && !$('#job_alert_main').is(":checked")){
		$('#checked-alert').show();
		//$('#c1').trigger("click");
		$('#job-field-container').html("");
		$('#funding-field-container').html("");
		$('#funding-field-container2').html("");
	}else{
		$('#checked-alert').hide();
	}
});*/
//$('#danger-check1').hide();
$("#job_alert_main, #funding_alert_main").click(function () {
	if ($('#job_alert_main').is(":checked") && !$('#funding_alert_main').is(":checked")) {
		//alert('job_alert not Funding');
		//$('#alert-first').next();

		/*$.ajax({
			type: "GET",
			url: "{{route('job-alert')}}",
			data: {},
			success: function(data){
				$('#fieldsets').html(data);
				$('#fieldsets input[type="name"]').val($('#alert-first input[type="name"]'));
				$('#alert-first').remove();
			}
		});*/
		//$('#next').prop('disabled',false);
		$('#funding-field-container').html("");
		$('#funding-field-container2').html("");
		$('#job-field-container').load("{{route('job-alert')}}");
		$('#next2').css("display","none");
		$('#job_submit').css("display","block");
		$('#job_submit2').css("display","none");
        $('#code-dragon').text('I agree to receive job alerts from Indevjobs.');
		//$('#fund_ing').css("display","none");
        //$('#danger-check1').hide();



		//$('#alert-first').after($('<fieldset id="job_field">').load("{{route('job-alert')}}"));
	}
	if ($('#funding_alert_main').is(":checked") && !$('#job_alert_main').is(":checked")) {
		//$('#next').prop('disabled',false);
		// alert('funding_alert not Job');
		$('#funding-field-container').load("{{route('funding-alert')}}");
		$('#funding-field-container2').html("");
		$('#job-field-container').html("");
		$('#next2').css("display","none");
		//$('#job_second').css("display","none");
		$('#job_submit').css("display","block");
		$('#job_submit2').css("display","none");
        $('#i-agree').text().replace("funding and job","funding");
        $('#code-dragon').text('I agree to receive funding alerts from Indevjobs.');
       // $('#danger-check1').hide();


	}
	if ($('#funding_alert_main').is(":checked") && $('#job_alert_main').is(":checked")) {
		//$('#next').prop('disabled',false);
		// alert('funding & job alert');

		$('#job_submit').css("display","none");
		$('#job_submit2').css("display","block");
		$('#next2').css("display","inline-block");
		$('#funding-field-container').html("");
		$('#job-field-container').load("{{route('job-alert')}}");
		$('#funding-field-container2').load("{{route('funding-alert')}}");
        //$('#danger-check1').hide();

	}
	if(!$('#funding_alert_main').is(":checked") && !$('#job_alert_main').is(":checked")){
		//$('#next').prop('disabled',true);
		$('#job-field-container').html("");
		$('#funding-field-container').html("");
		$('#funding-field-container2').html("");
		//$('#checked-alert').show();

		//$('#c1').click();
		//$('#danger-check1').show();
        // $('#danger-check1').show();
        // $('#next').click(function(){
        //     if($(this).data('clicked', true)){
        //         $('#danger-check1').show();
        //     }else{
        //         $('#danger-check1').hide();
        //     }
        // })

}


})

// $('#next').click(function(){
//             if($(this).data('clicked', true)){
//                 if(!$('#funding_alert_main').is(":checked") && !$('#job_alert_main').is(":checked")){
//                     $('#danger-check1').show();
//                     window.location.href = 'javascript:void(0)';
//                 }

//             }else{
//                 $('#danger-check1').hide();
//             }
//         })
</script>
<script>
    // $("#job_alert_submain").hide();
    // $(function () {
    //     $("#job_alert_main").click(function () {
    //         if ($(this).is(":checked")) {
    //             $("#job_alert_submain").show();
    //         } else {
    //             $("#job_alert_submain").hide();
    //         }
    //     });
    // });



</script>

<script>
    // $("#funding_alert_submain").hide();
    // $(function () {
    //     $("#funding_alert_main").click(function () {
    //         if ($(this).is(":checked")) {
    //             $("#funding_alert_submain").show();
    //         } else {
    //             $("#funding_alert_submain").hide();
    //             $("#not_needed").hide();
    //         }
    //     });
    // });

	/*if($('#job_alert_main').prop('checked')) {
		$("#job_alert_submain").show();
	}
	if($('#funding_alert_main').prop('checked')) {
		$("#funding_alert_submain").show();
	} */

    // Multiple screen




    // National and International
// 	$("#country_list").hide();
// 	 $(function() {
//         $('#national_job').click(function(){
//             if($(this).is(':checked')){
//                 $('#country_list').show();
//             }else{
//                 $('#country_list').hide();
//             }
//         })
//     })

// $("#country_list").hide();
//     $(function() {
//         $('#international_job').click(function(){
//             if($(this).is(':checked')){
//                 $('#country_list').hide();
//             }else{
//                 $('#country_list').show();
//             }
//         })
//     })

// 	$("#country_list1").hide();
// 		 $(function() {
//         $('#funding_national').click(function(){
//             if($(this).is(':checked')){
//                 $('#country_list1').show();
//             }else{
//                 $('#country_list1').hide();
//             }
//         });
//     })

// 	$("#country_list1").hide();
// 	  $(function() {
//         $('#funding_international').click(function(){
//             if($(this).is(':checked')){
//                 $('#country_list1').hide();
//             }else{
//                 $('#country_list1').show();
//             }
//         })
//     })

    // $(function(){
    //     $('#next').click(function(){
    //         if($(this).data('clicked',true)){
    //             // $('#username').css('visibility','hidden');
    //             // $('#email_id').css('visibility','hidden');
    //             // $('#whatsapp').css('visibility','hidden');
    //             // $('#job_alert_main').css('visibility','hidden');
    //             // $('#funding_alert_main').css('visibility','hidden');
    //             // $('#text_job').css('visibility','hidden');
    //             // $('#text_funding').css('visibility','hidden');
    //             // alert('hi');

    //         }
    //     })
    // })

</script>
<script>

$(document).ready(function(){

var current_fs, next_fs, previous_fs; //fieldsets
var opacity;
var current = 1;
//var steps = $("fieldset").length;

//setProgressBar(current);

$(".next, .skip").click(function(){

current_fs = $(this).parent();
next_fs = $(this).parent().next();
var recaptcha = document.forms["msform"]["g-recaptcha-response"].value;
//if($(this).parent().input.val==''){
if(!$("#msform").valid()){
	alert('Please fill the required fields');
}else if (($("#msform").valid()) && (!$('#funding_alert_main').is(":checked") && !$('#job_alert_main').is(":checked"))){
	$('#checked-alert').show();
	$(function() {
    // setTimeout() function will be fired after page is loaded
    // it will wait for 3 sec. and then will fire
        setTimeout(function() {
            $("#checked-alert").hide('blind', {}, 500)
        }, 5000);
    });
	}else if (recaptcha == "") {
        alert("Please fill reCAPTCHA");
        return false;
    
    }else{
	//Add Class Active
	$('#checked-alert').hide();
	$("#progressbar li").eq($("fieldset").index(next_fs)).addClass("active");

	//show the next fieldset
	next_fs.show();
	//hide the current fieldset with style
	current_fs.animate({opacity: 0}, {
	step: function(now) {
	// for making fielset appear animation
	opacity = 1 - now;

	current_fs.css({
	'display': 'none',
	'position': 'relative'
	});
	next_fs.css({'opacity': opacity});
	},
	duration: 500
	});

}

//setProgressBar(++current);
});

$(".previous").click(function(){

    current_fs = $(this).parent();
    previous_fs = $(this).parent().prev();
    //de-activate current step on progressbar
    $("#progressbar li").eq($("fieldset").index(current_fs)).removeClass("active");
    //show the previous fieldset
    previous_fs.show();
    //hide the current fieldset with style
	//hide the current fieldset with style
	current_fs.animate({opacity: 0}, {
	step: function(now) {
	// for making fielset appear animation
	opacity = 1 - now;

	current_fs.css({
	'display': 'none',
	'position': 'relative'
	});
	previous_fs.css({'opacity': opacity});
	},
	duration: 500
	});
	//setProgressBar(--current);

});


/*function setProgressBar(curStep){
	var percent = parseFloat(100 / steps) * curStep;
	percent = percent.toFixed();
	$(".progress-bar").css("width",percent+"%");

	$(".qinfo").each(function(){	//
		if($(this).attr('data-step')== (curStep - 1)){
			$(this).addClass('completed');
			//alert(curStep);
		}
	});
}*/

/*$(".submit").click(function(){
return false;
})*/

});

// document.getElementById("myCheck").required = true;



</script>

@endsection
