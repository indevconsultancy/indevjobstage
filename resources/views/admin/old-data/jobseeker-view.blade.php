@extends('layouts.admin')
@section('content')
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/r_profile.css')}}" />
<!-- Content Wrapper. Contains page content -->
<style>
.inner-profile-view {
    background: #fffffffc;
}
.inner-profile-view {
 /*   background: #4d5c6e;  */
    padding: 20px 25px;
    margin-bottom: 20px;
    box-shadow: 0px 0px 10px rgb(0 0 0 / 13%);
}
.inner-profile-view .div-profile-container .inner-profile-end > div {
	    margin-top: -213px;
    display: flex;
    flex-direction: column;
    width: 30%;
	    float: right;
    align-items: center;
    /* background: rgb(255 255 255); */
    border-radius: 5px;
    justify-content: center;
    padding: 15px 20px;
    box-shadow: 0px 0px 8px rgb(4 4 4 / 23%);
}
.inner-profile-view .div-profile-container .profile-img {
    border-radius: 50%;
    position: relative;
    margin-bottom: 15px;
}
.inner-profile-view .div-profile-container .inner-profile-data {
    width: 100%;
    display: flex;
}
.inner-profile-view .div-profile-container .profile-img > div > img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transform: scale(1.1);
    border-radius: 50%;
}

element.style {
}
.inner-profile-view .div-profile-container .profile-img > div {
    width: 120px;
    height: 120px;
    background: #ffffff;
    border: 3px solid #c0c0c0;
    padding: 0;
    border-radius: 50%;
    overflow: hidden;
    display: block;
    position: relative;
}
img {
    vertical-align: middle;
}
.col-md-4 {
    width: 33.33333333%;
}
.profile-box, .profile-content-box {
    margin-bottom: 10px;
}
.row {
    margin-right: -15px;
    margin-left: -15px;
}
.row {
    --bs-gutter-x: 1.5rem;
    --bs-gutter-y: 0;
    display: flex;
    flex-wrap: wrap;
    margin-top: calc(-1 * var(--bs-gutter-y));
    margin-right: calc(-.5 * var(--bs-gutter-x));
    margin-left: calc(-.5 * var(--bs-gutter-x));
}
@media (min-width: 992px)
.col-md-12 {
    width: 100%;
}
ul {
    list-style: none;
    margin: 0;
    padding: 0;
}	
.profile-content-box .user-details ul li {
    color: #000;
    position: relative;
    margin-bottom: 10px;
}
.profile-content-box .user-details ul li i {
    background: #10345e;
    padding: 2px;
    width: 20px;
    height: 20px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    text-align: center;
    border-radius: 2px;
    position: absolute;
    left: 0px;
}
@media (min-width: 992px)
.col-md-4 {
    width: 33.33333333%;
}
.profile-box, .profile-content-box {
    margin-bottom: 10px;
}
.ijobs_job_post_heading_wrapper {
    float: left;
}
.ijobs_hiring_heading_wrapper h2 {
    font-size: 16px;
    color: #000000;
    font-weight: 600;
    text-transform: uppercase;
    position: relative;
}
.ijobs_hiring_heading_wrapper h2:before {
    content: '';
    /* border: 1px solid #ff0000; */
    width: 8px;
    position: absolute;
    bottom: -15px;
    left: 0;
}
.shadow-box{
	box-shadow: 0px 0px 8px rgb(4 4 4 / 23%);
	margin-left: 1%;
    padding: 2%;
}
</style>

<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-10">


          @includeIf("errors.message")
          <h1>View Jobseeker</h1>
        </div>
      </div>
    </div><!-- /.container-fluid -->
  </section>


<!-- Filter Start -->
  <section class="content">

<!-- Filter End -->


    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-12">
            <div class="card">
              <!-- /.card-header -->
              <div class="card-body">
				<div class="inner-profile-view mt-4">
               <div class="div-profile-container">
                  <div class="inner-profile-data">
				     <div>
                        <h4>{{ucfirst($users[0]->name)}}</h4>
               <div class="user-details">
                   <ul>
                              <li>
                                 <i class="fa fa-user"></i> Gender: {{ucfirst($users[0]->gender)}}
                              </li>
                              <li>
                               <!--  <i class="fa fa-calendar"></i>DOB:  <span id="agetext" value="{!!date('d M Y', strtotime($users[0]->dob)) !!}"></span> -->
							   <i class="fa fa-calendar"></i> DOB: {!!date('d M Y', strtotime($users[0]->dob)) !!} 
                              </li>
                              <li>
                                 <i class="fa fa-map-marker"></i> Location: {{$stdata}}, {{$users[0]->country_name}}
                              </li>
                           </ul>
						    <ul>
                              <li>
                                 <i class="fa fa-phone"></i> Contact: {{$users[0]->phone}}
                              </li>
                              <li>
                                 <i class="fa fa-envelope"></i>  Email:  {{$users[0]->email}}
                              </li>
                           </ul>
                </div>
              </div>
            </div>
			 <div class="inner-profile-end">
                     <div>
                        <div class="profile-img">
                           <div>
                              <img  src="{{ asset('assets')}}/images/jobseekers/{{$users[0]->pic }}"  alt="">
                           </div>
                        </div>
						@if($users[0]->user_old_status == '0')
						 <form action="{{route('sendmail')}}" method="post">
							@csrf
							<div class="buttons-div">
								<input type="hidden" name="id" value="{{$users[0]->id}}">
								<input type="submit" class="btn btn-primary addbutton"  style="cursor:pointer;background:#10345e;margin-top: -4px;margin-left: -7px;" value="Send Email"><i class="mdi mdi-plus-circle-outline"></i>
							</div>
						</form>
						@endif
                     </div>
                  </div>
            <!-- /.card -->

          </div>
        </div>
		<div class="row">
		   <div class="col-md-4 shadow-box">
		  
      <div class="profile-content-box">
         <div class="cc_featured_product_main_wrapper profile-page pb-20 mb-10">
            <div class="ijobs_hiring_heading_wrapper ijobs_job_post_heading_wrapper">
               <h2>Education & Experience</h2>
            </div>
         </div>
         <div class="clearfix"></div>
         <div class="row">
            <div class="col-md-12">
               <div class="user-details">
                  <ul>
                     <li>
                        <i class="fa fa-book "></i><span style="margin-left: 7%;"> Highest Qualification:</span> <strong>{{$users[0]->ex_name}}</strong>
                     </li>
                     <li>
                        <i class="fa fa-briefcase"></i><span style="margin-left: 7%;">Total Years of Experience:</span><strong> {{$users[0]->exp_name}}</strong>
                     </li>
                  </ul>
               </div>
            </div>
         </div>
      </div>
   </div>
      <div class="col-md-4 shadow-box">
      <div class="profile-content-box">
         <div class="cc_featured_product_main_wrapper profile-page pb-20 mb-10">
            <div class="ijobs_hiring_heading_wrapper ijobs_job_post_heading_wrapper">
               <h2>Skillsets</h2>
            </div>
         </div>
         <div class="clearfix"></div>
         <div class="row">
            <div class="col-md-12">
               <div class="user-details">
                  <div class="clearfix"></div>
                  <div class="skillsets">
                     @foreach($skillset as $skill)
                     <div>
                        {{$skill}}
                     </div>
                     @endforeach
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
   </div>
   <!--   <div class="col-md-4">
      <div class="profile-content-box">
         <div class="cc_featured_product_main_wrapper profile-page pb-20 mb-10">
            <div class="ijobs_hiring_heading_wrapper ijobs_job_post_heading_wrapper">
               <h2>PROFESSIONAL Experience</h2>
            </div>
         </div>
         <div class="clearfix"></div>
         <div class="row">
            @foreach($company as $comp)
            <div class="col-md-12">
               <ul class="checklist mb-10">
                  <li>
                     <b>{{$comp->company_name}}.</b>
                     <div>
                        <b>From</b> {!!date('d M Y', strtotime($comp->start_date)) !!} <b>To</b> 
                        {!!date('d M Y', strtotime($comp->end_date)) !!} 
                     </div>
                  </li>
               </ul>
            </div>
            @endforeach
         </div>
      </div>
   </div> -->
   <div class="row">
   <div class="col-md-12">
      <div class="profile-content-box mt-2">
         <div class="cc_featured_product_main_wrapper profile-page pb-3">
            <div class="ijobs_hiring_heading_wrapper ijobs_job_post_heading_wrapper ">
               <h2>CV</h2>
            </div>
         </div>
         <div>
		 
            <a href="{{url('public/assets/cvs/'.$users[0]->cv)}}" class="embed"></a>
         </div>
      </div>
   </div>
</div>
      </div>
    </section>
</div>
<script src="{{ asset('assets/toastr/toastr.min.js')}}"></script>
<link rel="stylesheet" type="text/css" href="{{ asset('assets/toastr/toastr.min.css')}}" />
@if(Session::has('msg'))
<script>
   toastr.success(' Mail Sent', 'success Alert', {
       timeOut: 5000
   });
</script>
@endif
    <script>
   $(document).ready(function(){
    $("#country").change(function(){
       var country_id = $(this).val();
       $.ajax({
        url:"{{ route('getCountryStateList') }}",
        method:"POST",
        data:{_token:"{{ csrf_token() }}",id:country_id},
        success:function(response) {
            $('#state').html(response);
        }      
        });
    });
   });
   $(document).ready(function(){
(function(a){a.fn.gdocsViewer=function(b){var c={width:"100%",height:"1200"};if(b){a.extend(c,b)}return this.each(function(){var d=a(this).attr("href");var e=d.substring(d.lastIndexOf(".")+1);if(/^(tiff|pdf|ppt|pps|doc|docx)$/.test(e)){a(this).after(function(){var g=a(this).attr("id");var f=(typeof g!=="undefined"&&g!==false)?g+"-gdocsviewer":"";return'<div id="'+f+'" class="gdocsviewer"><iframe id="iframe-doc" src="https://docs.google.com/viewer?embedded=true&url='+encodeURIComponent(d)+'" width="'+c.width+'" height="'+c.height+'" style="border: none;"></iframe></div>'})}})}})(jQuery);
	//$('a.embed').gdocsViewer();
	$('a.embed').gdocsViewer();


var head = $("#iframe-doc").contents().find("head");
var css = '<style type="text/css">' +
          '.ndfHFb-c4YZDc-Wrql6b{background:white}; ' +
          '</style>';
$(head).append(css);
		});
    </script>
@endsection