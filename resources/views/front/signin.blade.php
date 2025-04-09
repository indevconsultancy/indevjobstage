@extends('front.layouts.master')
@section('content')
<div class="ijobs_first_sidebar_main_wrapper"> 
   <div class="container">
   	<div class="col-md-12">
        <div class="jp_register_section_main_wrapper">
            <div class="jp_regis_left_side_box_wrapper">
                <div class="jp_regis_left_side_box">
                    <h4>Welcome to Indev Jobs</h4>
                    <div class="left-login-btns">
                        <div>
                            <h4>Login as</h4>
                        </div>
                        <div>
                            <a href="{{route('login')}}"> Job Seeker</a>
                            <a href="{{route('login')}}"> Subscriber</a>
                            <a href="{{url('recruiter')}}"> Recruiter</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="jp_regis_right_side_box_wrapper">
                <div class="jp_regis_right_img_overlay"></div>
                <div class="jp_regis_right_side_box">
                   <h4>Don't have an account?</h4>
                    <p>Create your profile and reach out to the potential employer </p>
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
   </div>
    
@endsection