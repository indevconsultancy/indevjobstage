@extends('front.layouts.master')
@section('content')
<style>
.jp_regis_left_side_box {
    width: 100%;
}
.jp_regis_left_side_box .post-form .form-control {
    display: block;
    width: 100%;
}
.jp_regis_left_side_box_wrapper_new {
    float: left;
    width: 50%;
    text-align: center;
    background: #ffffff;
    border: 1px solid #e9e9e9;
    border-bottom: 1px solid #1e4067;
    border-right: 0;
    padding-top: 60px;
    padding-bottom: 7px;
}
</style>

	<!-- Validation Errors -->
	<div class="ijobs_first_sidebar_main_wrapper"> 
		<div class="container">
			<div class="col-md-12">
			@if (count($errors) > 0)
                    <div class="alert alert-danger"  id="hideDiv">
                            @foreach ($errors->all() as $error)
                               <strong>{{ $error }}</strong>
                            @endforeach
                    </div>
                @endif
				
                @if(session('status'))
                <div class="danger-status" id="hideDiv">
                <h4 class="alert alert-danger">{{session('status')}}</h4>
                </div>
                @endif
				@if(session('msg'))
					<div class="danger-status" id="hideDiv">
					<h4 class="alert alert-danger">{{session('msg')}}</h4>
					</div>
                @endif
				<div class="jp_register_section_main_wrapper">
					<div class="jp_regis_left_side_box_wrapper_new">
					<div class="mb-4 text-sm text-gray-600">
	
					</div>
					<div class="jp_regis_left_side_box">
                    <h4>Reset Password</h4>
					
                    <div class="login-box">
					<form method="POST" action="{{ route('password.update') }}" class="post-form" autocomplete="off" id="rstform">
						@csrf
						<!-- Password Reset Token -->
						<input type="hidden" name="token" value="{{ $request->route('token') }}">
						<!-- Email Address -->
						@php 
						
						$id = decrypt( Request::segment(2));
						
						$emaill = DB::table('users')->select('email')->where('id',$id)->get();
						
						@endphp
						<div class="form-group row">
							<div class="col-md-12">
								<label for="email" :value="__('Email')" >Email ID</label>
								<x-input id="email" class="form-control"  type="email" name="email" :value="old('email', $emaill[0]->email)" readonly autofocus />
							</div>
						</div>
						<!-- Password -->
						<div class="form-group row">
							<div class="col-md-12">
								<label for="password" :value="__('Password')">Password</label>
								<x-input id="password" class="form-control"  type="password" name="password" required />
							</div>
						</div>
						
						<!-- Confirm Password -->
						<div class="form-group row">
							<div class="col-md-12">
								<x-label for="password_confirmation" :value="__('Confirm Password')" />
								<x-input id="password_confirmation" class="form-control" 
								type="password"
								name="password_confirmation" required />
							</div>
						</div>
						<div class="form-group row">
							<div class="col-md-12">
								<div class="col-md-8" style="margin-left: -16px;">
									<label class="label"> <span class="text-danger"></span></label>
									<input id="captcha" type="text"  class="form-control" placeholder="Enter Captcha" name="captcha"  >
								</div>
								
									<label class="label">  <span class="text-danger"></span></label>
									<div class="captcha" id="captcha_img">
										<span id="newcaptcha"><img  src="https://indevjobs.org/captchaImage" /></span>
										<button type="button" class="btn btn-danger" id="refreshcaptcha" >
										↻
										</button>
									</div>
									
							</div>
						</div>	
						  
						  <div class="form-group row submit-div">
                             <div class="col-md-4 text-center">
                                <input type="submit" value="{{ __('Reset Password') }}" class="submit-button">
                            </div>
                        </div>
					</form>
				</div>
			</div>	
		</div>
		<div class="jp_regis_right_side_box_wrapper">
			<div class="jp_regis_right_img_overlay"></div>
				<div class="jp_regis_right_side_box">
					<h4>Don't have an account?</h4>
					<p>Create your profile and reach out<br> to the potential employer.</p>
					<ul>
					{{-- <li><a href="{{ route('register') }}">Register Now</a></li> --}}
					{{-- <li><a href="{{ url('/registration_form') }}">Register Now</a></li>--}}
					<li><a href="{{url('/jobseeker/register')}}">Register Now</a></li>
					</ul>
				</div>
				<div class="jp_regis_center_tag_wrapper">
			<p>OR</p>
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
$(function() {
setTimeout(function() { $("#hideDiv").fadeOut(1500); }, 5000)
})
</script>
@endsection