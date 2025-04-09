@extends('front.layouts.master')
@section('content')
<div class="ijobs_first_sidebar_main_wrapper"> 
   <div class="container">
   	<div class="col-md-12">
		@if (count($errors) > 0)
                    <div class="alert alert-danger">
                            @foreach ($errors->all() as $error)
                               <strong>{{ $error }}</strong>
                            @endforeach
                    </div>
                @endif
				
                @if(session('status'))
                <div class="alert alert-danger" >
                    <strong>{{session('status')}}</strong>
                      </div>
               
                @endif
				@if(session('msg'))
					<div class="alert alert-danger">
                    <strong>{{session('msg')}}<</strong>
					</div>
                @endif
        <div class="jp_register_section_main_wrapper">
            <div class="jp_regis_left_side_box_wrapper">
                <div class="jp_regis_left_side_box">
                    <h4>Login</h4>
                    <div class="login-box">
                    <form method="POST" action="{{ route('login') }}" class="post-form" id="lgform">
                        @csrf
                        <div class="form-group row">
                            <div class="col-md-12">
                                <label class="label">Email ID<span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="email" placeholder="Enter Email Id" value="{{ old('email') }}" required>
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-md-12">
                                <label class="label">Password<span class="text-danger">*</span></label>
                                <input type="Password" name="password" class="form-control"  placeholder="Enter Password" required>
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
                             <div class="col-md-8">
                                <input type="submit" value="Login Now" class="submit-button">
                            </div>
                             <div class="col-md-4">
                                 <div class="text-right fpass">
                                 @if (Route::has('password.request'))
                      <a href="{{ route('password.request') }}">{{ __('Forgot Password?') }}</a>
                      @endif
                                </div>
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
   </div>'
  
   <script>
$(document).ready(function() {
  $('#captcha_img').on('mousedown', function(e) {
      e.preventDefault();
  });
});
</script>
<script>
  const pasteBox = document.getElementById("captcha");
  pasteBox.onpaste = e => {
    e.preventDefault();
    return false;
  };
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

   <script>
$(function() {
setTimeout(function() { $("#hideDiv").fadeOut(1500); }, 5000)
})
</script>

   @endsection
