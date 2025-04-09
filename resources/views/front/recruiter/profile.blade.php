@extends('front.layouts.master')
@section('title')Profile | indevjobs.org @endsection
@section('content')

<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/r_profile.css')}}" />
<div class="breadcrumb-bg">
   <div class="container">
      <div class="breadcrumb-div mb-0  pl-0 pr-0 mt-3">
         <ul>
            <li><i class="fa fa-angle-left" style="color:white;">&nbsp;&nbsp;&nbsp;</i><a href="{{ URL::previous() }}" style="color:white;"> Jobseekers List</a></li>
         </ul>
         <div>
            <div class="ijobs_tittle_breadcrumb_wrapper">
               <ul>
                  <li><a href="{{ url('/recruiter_jobseeker_list') }}">Home</a> <i class="fa fa-angle-right"></i></li>
                  <li><a href="{{ URL::previous() }}">Jobseekers List</a> <i class="fa fa-angle-right"></i></li>
                  <li>Jobseekers Details</li>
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
            <div class="inner-profile-view mt-4">
               <div class="div-profile-container">
                  <div class="inner-profile-data">
                     <div>
                        <h4>{{ucfirst($users[0]->name)}}</h4>
                        <input type="hidden" id="ages" value="{!!date('d M Y', strtotime($users[0]->dob)) !!}">
                        <div class="user-details">
                           <ul>
                              <li>
                                 <i class="fa fa-user"></i> Gender: {{ucfirst($users[0]->gender)}}
                              </li>
                              <li>
                                 <i class="fa fa-calendar"></i>Age:  <span id="agetext" value="{!!date('d M Y', strtotime($users[0]->dob)) !!}"></span> Years
                              </li>
                              <li>
                                 <i class="fa fa-map-marker"></i> Location: {{$stdata}}, {{$users[0]->country_name}}
                              </li>
                           </ul>
                           <ul>
                              <li>
                                 <i class="fa fa-whatsapp"></i> Contact: {{$users[0]->phone}}
                              </li>
                              <li>
                                 <i class="fa fa-envelope"></i>Email:  {{$users[0]->email}}
                              </li>
                           </ul>
                        </div>
                        <div class="buttons-div">
                        </div>
                     </div>
                  </div>
                  @php
                  $ssid = $users[0]->id;
                  $categories= DB::select( DB::raw(" SELECT name FROM `categories` WHERE id IN(SELECT category_id FROM `category_jobseekers` WHERE jobseeker_id='".$ssid."') ") );
                  $country_arr = array();
                  foreach($categories as $country){
                  $country_arr[] = $country->name;
                  }
                  $c_data = implode(', ',$country_arr);
                  @endphp
                  <div class="inner-profile-end">
                     <div>
                        <div class="profile-img">
                           <div>
                              <img  src="{{ asset('assets')}}/images/jobseekers/{{$users[0]->pic }}"  alt="">
                           </div>
                        </div>
						<a class="btn btn-primary addbutton"   data-toggle="modal" data-target="#myModal" onclick="openModal(<?=$ssid ?>)" style="cursor:pointer; background:#10345e;margin-left: -40px;">Bookmark <i class="mdi mdi-plus-circle-outline"></i></a>
						<a class="btn btn-primary addbutton"   data-toggle="modal" data-target="#myModal1" onclick="openModal(<?=$ssid ?>)" style="cursor:pointer;background:#10345e;margin-top: -35px;margin-left: 140px;">View <i class="mdi mdi-plus-circle-outline"></i></a>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
<div class="container">
<div class="row">
<div class="col-lg-12 col-md-12">
<div class="ijobs_first_sidebar_main_wrapper  mt-0">
<div class="row">
   <div class="col-md-4">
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
                        <i class="fa fa-book"></i> Highest Qualification: <strong>{{$users[0]->ex_name}}</strong>
                     </li>
                     <li>
                        <i class="fa fa-briefcase"></i>Total Years of Experience:<strong> {{$users[0]->exp_name}}</strong>
                     </li>
                  </ul>
               </div>
            </div>
         </div>
      </div>
   </div>
   <div class="col-md-4">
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
   <div class="col-md-4">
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
   </div>
</div>
<div class="row">
   <div class="col-md-12">
      <div class="profile-content-box">
         <div class="cc_featured_product_main_wrapper profile-page pb-3">
            <div class="ijobs_hiring_heading_wrapper ijobs_job_post_heading_wrapper ">
               <h2>CV</h2>
            </div>
         </div>
         <div>
            <a href="{{url('public/assets/cvs/'.$users[0]->cv)}}" class="embed"></a> 
            <!--<a href="//docs.google.com/gview?url={{url('public/assets/cvs/'.$users[0]->cv)}}&embedded=true" class="word"></a> -->
         </div>
      </div>
   </div>
</div>
<div class="modal fade" id="myModal1" role="dialog">
   <div class="modal-dialog modal-lg">
      <!-- Modal content-->
      <div class="modal-content">
         <div class="modal-header">
		 <h4 class="modal-title" style="margin-right: 80%;">Your Bookmark</h4> 
            <button type="button" class="close" data-dismiss="modal">&times;</button>
         </div>
         <div class="modal-body">
               @csrf
               <div class="row">
                  <div class="col-lg-12">
                     <div class="form-group mt-3">
                      <table class="table-bordered payment-table table_book mb-5">
                     <thead >
                        <tr>
                           <th>Date</th>
                           <th>Post/ Bookmark</th>
                        </tr>
                     </thead>
                     <tbody id="hideshow">
                       @foreach($bookmark as $bookmarked)
                        <tr>
                           <td>{{date("d M Y",strtotime($bookmarked->last_date))}}</td>
                           <td>{{$bookmarked->bookmark_title}}</td>
                        </tr>
						@endforeach
                     </tbody>
                  </table>
                     </div>
                  </div>
               </div>
				<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
				</div>
         </div>
      </div>
   </div>
</div>
<div class="modal fade" id="myModal" role="dialog">
   <div class="modal-dialog modal-lg">
      <!-- Modal content-->
      <div class="modal-content">
         <div class="modal-header">
            <button type="button" class="close mclose" data-dismiss="modal" >&times;</button>
         </div>
         <div class="modal-body">
            <form method="post" action="{{url('skillsave')}}" enctype="multipart/form-data">
               @csrf
               <label><input type="radio"id="published_job" value="job" name="job" checked> Published Job</label>&nbsp;&nbsp;&nbsp;&nbsp;
               <label><input type="radio" id="custom_skilled" value="custom" name="job">  Custom Job</label>
               <div class="row">
                  <div class="col-lg-12">
                     <div class="form-group mt-3">
                        <input type="hidden" name="jobseekers_id" value="{{$users[0]->id}}" id="jobseekers_id">
                        <input type="hidden" name="recruiter_id" value="{{ Auth::user()->id }}">
                        <select id="jobseekerId" class="form-control" name="skill_id" required placeholder="Select Published Job"></select>
                     </div>
                  </div>
               </div>
               <div class="row">
                  <div class="col-lg-10">
                     <div class="form-group">
                        <select id="custom_id" class="form-control" name="custom_skill" placeholder="Select Published Job"></select>
                     </div>
                  </div>
                  <div class="col-lg-2">
                     <a class="btn btn-primary addbutton" id="modal_add_id"  data-toggle="modal" data-target="#addNew" onclick="openModal(<?=$ssid ?>)" style="cursor:pointer; background:#10345e">Add New<i class="mdi mdi-plus-circle-outline"></i></a>
                  </div>
               </div>
         </div>
         <div class="modal-footer">
         <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
         <button type="submit" id ="submit_form" class="btn btn-primary btn-flat">Submit</button>
         </div>
      </div>
      </form>
   </div>
</div>
<div class="modal fade" id="addNew" role="dialog">
   <div class="modal-dialog">
      <!-- Modal content-->
      <div class="modal-content">
         <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" style="margin-left: 442px;">&times;</button>
         </div>
         <div class="modal-body">
            <form method="post" action="{{url('skillsave')}}" enctype="multipart/form-data">
               @csrf
               <input type="hidden" name="jobseekers_id" value="{{$users[0]->id}}" id="jobseekers_id">
               <input type="hidden" name="recruiter_id" value="{{ Auth::user()->id }}">
               <input type="hidden" id="custom_skilled" value="custom" name="job">
               <div class="row">
                  <div class="col-lg-12">
                     <div class="form-group">
                        <input type="text" class="form-control mt-2" id='customField' name="custom_skill" placeholder="Add New Custom Job">		
                     </div>
                  </div>
               </div>
         </div>
         <div class="modal-footer">
         <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
         <button type="submit" class="btn btn-primary btn-flat">Submit</button>
         </div>
      </div>
      </form>
   </div>
</div>
<script src="{{ asset('assets/toastr/toastr.min.js')}}"></script>
<link rel="stylesheet" type="text/css" href="{{ asset('assets/toastr/toastr.min.css')}}" />
@if(Session::has('status'))
<script>
   toastr.error('Already Bookmark', ' Alert', {
       timeOut: 5000
   });
</script>
@endif
@if(Session::has('msg'))
<script>
   toastr.success('Bookmark Successfully', 'Success Alert', {
       timeOut: 5000
   });
</script>
@endif
<script>

   function openModal(val){
          $("#jobseekers_id").attr("value",val);
		$.ajax({
             url:"{{ url('getjobtitle') }}",
             method:"POST",
             data:{_token:"{{ csrf_token() }}",jobseeker_id:val},
             success:function(response) {
                 $('#jobseekerId').html(response);
         }      
         });
   $.ajax({
             url:"{{ url('getCustom') }}",
             method:"POST",
             data:{_token:"{{ csrf_token() }}",jobseeker_id:val},
             success:function(response) {
                 $('#custom_id').html(response);
         }      
         });
    }
   $(function() {
   setTimeout(function() { $("#hideDiv").fadeOut(1500); }, 2000)
   })

   $("#customField").hide();
   $("#custom_id").hide();
   $("#modal_add_id").hide();
   $(function() {
        $('#custom_skilled').click(function(){
            if($(this).is(':checked')){
                $('#customField').show().prop('required',true);
                $('#custom_id').show();
                $('#modal_add_id').show();
				$('#jobseekerId').hide();
            $("#jobseekerId option:selected").prop("selected", false);
				$('#jobseekerId').prop('required',false);
				$('#custom_id').prop('required',true);
				
            }
        })
    });
   $(function() {
        $('#published_job').click(function(){
            if($(this).is(':checked')){
               $('#customField').hide();
               $('#custom_id').hide();
               $("#custom_id option:selected").prop("selected", false);
               $('#modal_add_id').hide();
               $('#jobseekerId').show();
            }
        })
    });
</script>
@endsection
