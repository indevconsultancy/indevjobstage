@extends('front.layouts.master')
@section('content')

<div class="breadcrumb-bg">
    <div class="container">
        <div class=" breadcrumb-div mb-0">
            <div>
                <h4>Complete Profile</h4>
            </div>
            <div>
                <div class="ijobs_tittle_breadcrumb_wrapper">
                    <ul>
                        <li><a href="https://indevjobs.org">Home</a> <i class="fa fa-angle-right"></i></li>
                        <li>Complete Profile </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="ijobs_first_sidebar_main_wrapper mt-0">
    <div class="container mt-3">
        <div class="row">
            <div class="col-md-12">
				@if(count($errors) > 0)
                    <div class="alert alert-danger"  id="hideDiv">
                            @foreach ($errors->all() as $error)
                               <strong>{{ $error }}</strong>
                            @endforeach
                    </div>
                @endif
                @if(session('status'))
                <div class="danger-status" id="hideDiv">
                <h4 class="alert alert-success">{{session('status')}}</h4>
                </div>
                @endif
				@if(session('msg'))
					<div class="danger-status" id="hideDiv">
					<h4 class="alert alert-danger">{{session('msg')}}</h4>
					</div>
                @endif
                <div class="ijobs_filter-box">
                    <div class="text-left">
                    	<div class="row">
                        	<div class="col-lg-12">
                            	<h4> Thanks for the confirmation.</h4>
                    			<p>Please complete your profile to activate your account.</p>
                                
                            </div>
                        </div>
                        <form method="POST" action="{{route('seeker-complete')}}" enctype="multipart/form-data" id="jsform2">
                            @csrf
                            <div class="row">
                                <div class="col-lg-4">
                                    <div class="form-group">
                                       <label class="col-form-label">Date of Birth<span class="form-required text-danger" title="This field is required.">*</span></label>
                                        <input type="text" autocomplete="off" placeholder="Date of Birth" name="dob" class="form-control datepicker input-sm" onkeydown="return false" value="{{old('dob')}}">
                                    </div>
                                </div>
                                <input type="hidden" name="hd" value="{{Request::get('id')}}">
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label class="col-form-label">Gender<span class="form-required text-danger" title="This field is required.">*</span></label>	
                                        <select class="form-control" name="gender" required>
                                            <option value="">- Select Gender -</option> 
                                            <option value="male" @if( old('gender')=='male') selected="selected"@endif>Male</option>
                                            <option value="female" @if( old('gender')=='female') selected="selected"@endif>Female</option>
                                            <option value="other" @if( old('gender')=='other') selected="selected"@endif>Other</option>
                                        </select>
                                    </div>
                                </div>
								<div class="col-lg-4">
                                    <div class="form-group">
                                        <label class="form-label">Qualification<span class="form-required text-danger" title="This field is required.">*</span></label>
                                        <select name="qualification_id" id="qualification_id" class="form-control" required>
                                            <option value="">- Select Qualification -</option>
                                            @foreach($Qualification as $qname)
                                            <option value="{{$qname->id}}" @if( old('qualification_id')  == $qname->id) selected="selected" @endif>{{$qname->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
							</div>
							<div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group login-select">
                                        <label class="col-form-label">Skillsets<?php $xyz=""; $abc = old('allskill_sets'); $xyz = explode(",",$abc); ?><span class="form-required text-danger" title="This field is required.">*</span></label>
										<input type="hidden" name="allskill_sets"  id="allskill_sets" />
                                        <select multiple="multiple" name="skill_sets[]" id="skill_sets" class=" form-control login-mt-select" data-live-search="true" required>
                                            @foreach ($category as $cat)
                                            <option value="{{$cat->id}}" <?php if($xyz) { if(in_array($cat->id,$xyz)){ echo "selected"; } } ?> >
                                            {{$cat->name}}</option>
                                            @endforeach
                                        </select>
                                        </select>
                                        {{-- <span>Hold ctrl Key to select multiple skill set</span> --}}

                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="col-form-label">Years of Experience<span class="form-required text-danger" title="This field is required.">*</span></label>
                                        <select class="form-control" name="experience_id" required>
                                            <option value="" disabled selected>- Select Experience -</option>
                                            @foreach ($experience as $exp)
                                            <option value="{{$exp->id}}" @if( old('experience_id')  == $exp->id) selected="selected"@endif>{{$exp->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                             </div>
							 <div class="row">
							 <label class="col-form-label mb-2">Looking For:</label>
							<div class="col-lg-12 mb-2">
								<input type="checkbox"  name="fulltime[]" id="fulltime" value="full-time"  > Full-Time 
								<input type="checkbox" name="fulltime[]" id="cunsaltant" value="cunsultant"  style="margin-left: 147px;">Consulting Assisnment 
								<input type="checkbox"  name="fulltime[]" id="internship" value="internship" style=" margin-left: 167px;">Internship
							</div>
							</div>
							 <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="col-form-label">Upload Image:</label>
                                        <input type="file" class="dropify-dp" accept="image/jpg,image/png,image/jpeg,image/gif" data-max-file-size="100K" size="100"  name="pic"  data-default-file="" value="{{old('pic')}}" />
                                        <span>Photo with a clear view. (The format must be in jpg, jpeg, png, and min. 100 KB in size)</span><br>
										<span>(Note: A photo is not required, but a photo can better assist in the employer's resume selection process)</span>
                                    </div>
                                </div>
                               <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="col-form-label">Upload CV<span class="form-required text-danger" title="This field is required.">*</span></label>
                                        <input type="file" class="dropify-cv" name="cv" data-allowed-file-extensions="doc pdf docx"  data-max-file-size="300K" size="300"  data-default-file="" required/>
                                        <span>Upload your Curriculum Vitae/ Resume/ Bio Data.
                                            Allowed file types: doc, pdf, docx.
                                        </span>
                                    </div>
                                </div>
								<div class="form-group row">
									<div class="col-md-12">
										<div class="col-md-6">
											<label class="label"> <span class="text-danger"></span></label>
											<input id="captcha" type="text"  class="form-control" placeholder="Enter Captcha" name="captcha"  >
										</div>
										<div class="col-md-2">
											<label class="label">  <span class="text-danger"></span></label>
											<div class="captcha" id="captcha_img">
												<span id="newcaptcha"><img  src="https://indevjobs.org/captchaImage" /></span>
												<button type="button" class="btn btn-danger" id="refreshcaptcha" >
												↻
												</button>
											</div>
										</div>	 
										<div class="col-md-2">
											 <button type="submit" name="Register"class="btn btn-primary btn-flat submitt-button">Submit</button>
										</div>	
									</div>
								</div>	
                               
                            </div>
                        </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
	<script>
 
 $('#refreshcaptcha').click(function () {
	$.ajax({
		type: 'GET',
		url: 'https://indevjobs.org/captchaImage',
		success: function (data) {
			$("#newcaptcha").html('<img  src="https://indevjobs.org/captchaImage" />');
		}
	});
 });
 
</script>
<script>
$(document).ready(function(){
  $('#skill_sets').click(function(){
	  var selected=$('#skill_sets option:selected').toArray().map(item => item.value).join();
	$("#allskill_sets").val(selected);
  });
});

$(function() {
setTimeout(function() { $("#hideDiv").fadeOut(1500); }, 5000)
})
</script>
<script type = "text/javascript" >  
    function preventBack() { window.history.forward(); }  
    setTimeout("preventBack()", 0);  
    window.onunload = function () { null };  
</script>
@endsection
