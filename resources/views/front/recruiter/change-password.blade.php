@extends('front.layouts.master')
@section('title')
	Generate Password
@endsection
@section('content')
<div class="ijobs_first_sidebar_main_wrapper"> 
	<div class="container">
		<div class="col-md-12">
			@if(count($errors) > 0)
                    <div class="alert alert-danger">
                            @foreach ($errors->all() as $error)
                               <strong>{{ $error }}</strong>
                            @endforeach
                    </div>
                @endif
			@if(session('status'))
			<div class="danger-status">
				<h4 class="alert alert-danger">{{session('status')}}</h4>
			</div>
			@endif
			@if(session('msg'))
					<div class="danger-status" id="hideDiv">
					<h4 class="alert alert-danger">{{session('msg')}}</h4>
					</div>
                @endif
			@if(session('unmatched'))
			<div class="danger-status">
				<h4 class="alert alert-success">{{session('unmatched')}}</h4>
			</div>
			@endif
			<div class="jp_register_section_main_wrapper">
				<div class="jp_regis_left_side_box_wrapper">
					<div class="jp_regis_left_side_box">
						<h4>Generate  Your Password</h4>
						<form action="/save-password/{{$loginid[0]->user_id}}" method="POST" class="post-form" autocomplete="off" id="cngform">
							@csrf
							<div class="login-box">
								<div class="form-group row">
									<div class="col-md-12">
										<label class="label">Email ID <span class="text-danger">*</span></label>
										<input type="text" class="form-control" name="email"  readonly value="{{$loginid[0]->email}}" >
									</div>
								</div>
								<div class="form-group row">
									<div class="col-md-12">
										<label class="label">Password <span class="text-danger">*</span></label>
										<input type="password" class="form-control" id="new_password" name="new_password" value="{{ old('password') }}" required>
									</div>
								</div>
								<div class="form-group row">
									<div class="col-md-12">
										<label class="label">Confirm Password <span class="text-danger">*</span></label>
										<input type="password" class="form-control" name="confirm_password" value="{{ old('confirm_password') }}" required>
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
										<input type="submit" value="{{ __('Submit') }}" class="submit-button">
									</div>
								</div>
							</div>
						</form>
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
		</div>	
	</div>	
</div>	
<script>
$(function() {
setTimeout(function() { $("#hideDiv").fadeOut(1500); }, 5000)
})
</script>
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
@endsection
