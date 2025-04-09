@extends('front.layouts.master')
@section('title')Profile | indevjobs.org @endsection
@section('content')
<link rel="stylesheet" type="text/css" href="{{asset('assets/css/profile.css')}}"/>
<div class="breadcrumb-bg">
   <div class="container">
      <div class="breadcrumb-div mb-0  pl-0 pr-0">
         <ul>
            <li><i class="fa fa-angle-left" style="color:white;">&nbsp;&nbsp;&nbsp;</i><a href="{{ URL::previous() }}" style="color:white;"> Recruiter Profile</a></li>
         </ul>
         <div>
            <div class="ijobs_tittle_breadcrumb_wrapper">
               <ul>
                  <li><a href="{{ url('/recruiter_jobseeker_list') }}">Home</a> <i class="fa fa-angle-right"></i></li>
                 
                  <li>Recruiter Profile</li>
               </ul>
            </div>
         </div>
      </div>
   </div>
</div>

<div class="bg-profile">
	<div class="container">
		<div class="row">
			<div class="col-lg-12 col-md-12">
			@if (count($errors) > 0)
                    <div class="alert alert-danger">
                        <ol>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ol>
                    </div>
                @endif
				
                @if(session('status'))
                <div class="danger-status" id="hideDiv">
                <h4 class="alert alert-success">{{session('status')}}</h4>
                </div>
                @endif
				<div class="inner-profile-view">
					<div class="div-profile-container">
						<div class="inner-profile-data justify-content-center">
						    <div>
							<h4 class="text-center">{{$users[0]->name}}</h4>

							
							<div class="user-details">
								<ul>
									<li>
										<i class="fa fa-user"></i> Organition Name: {{$users[0]->organization_name}}
									</li>
									<li>
										<i class="fa fa-globe"></i>Country:  {{$users[0]->cname}}
									</li>
                                    <li><a href="{{url('bookmarklist')}}"><i class="fa fa-bookmark"></i>Bookmark: {{Session::get('bookmark');}}</a></li>
								</ul>
                                <ul>
									
									<li>
										<i class="fa fa-whatsapp"></i> Contact: {{$users[0]->phone}}
									</li>
									<li>
										<i class="fa fa-envelope"></i>Email: {{$users[0]->email}}
									</li>
								</ul>
                                
                                
							</div>
                            <div class="text-center">
                            <button class="profile_button px-5 mb-2"data-bs-dismiss="offcanvas" data-toggle="modal"  data-target="#myModall">Edit Profile</button>
                            </div>
							
							</div>
							
						</div>
						
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<style type="text/css">
    .ijobs_bottom_footer_Wrapper {
        position: fixed !important;
        padding-bottom: 12px;
        left: 0;
        width: 86%;
        left: 92px;
        bottom: 0;
    }
</style>
<script>
$(function() {
setTimeout(function() { $("#hideDiv").fadeOut(1500); }, 2000)
})
var head = $("#iframe-doc").contents().find("head");
var css = '<style type="text/css">' +
          '.ndfHFb-c4YZDc-Wrql6b{display:none}; ' +
          '</style>';
$(head).append(css);
</script>
@endsection