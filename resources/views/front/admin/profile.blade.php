@extends('front.layouts.master')
@section('title')Profile | stage.indevjobs.org @endsection
@section('content')
<style>
   .inner-profile-view .div-profile-container .inner-profile-end > div {
   display: flex;
   flex-direction: column;
   width: 100%;
   align-items: center;
   /* background: rgb(255 255 255); */
   border-radius: 5px;
   justify-content: center;
   padding: 15px 20px;
   box-shadow: 0px 0px 8px rgb(4 4 4 / 23%);
   }
   .ijobs_footer_main_wrapper {
   padding-top: 13px;
   }
   .inner-profile-view {
   background: #fffffffc;
   }
   #toolbar{
   display:none !important;
   }
   h3 {
   text-align: center;
   }
   .ijobs_listing_left_sidebar_wrapper_new {
   width: 100%;
   background: #ffffff;
   border: 1px solid #e9e9e9;
   padding: 20px 25px 20px 25px;
   margin-bottom: -40px;
   margin-left: 35px;
   }
   .ijobs_listing_left_sidebar_wrapper_book{
   max-height:535px;
   overflow-y:auto; 
   display:block;
   }
   .table_book{
   width: 100%;
   }
   .inner-profile-view .div-profile-container .inner-profile-data .user-details ul li{
   color:#404040;
   position: relative;
   margin-bottom: 10px;
   }
   .inner-profile-view .div-profile-container .inner-profile-data h4 {
   font-size: 20px;
   color: #404040;
   font-weight: 700;
   }
</style>
<div class="breadcrumb-bg">
   <div class="container">
      <div class="breadcrumb-div mb-0  pl-0 pr-0">
         <ul>
            <li><i class="fa fa-angle-left" style="color:white;">&nbsp;&nbsp;&nbsp;</i><a href="{{ URL::previous() }}" style="color:white;">List Jobseekers</a></li>
         </ul>
         <div>
            <div class="ijobs_tittle_breadcrumb_wrapper">
               <ul>
                  <li><a href="{{ url('/recuriter_jobseeker_list') }}">Home</a> <i class="fa fa-angle-right"></i></li>
                  <li><a href="{{ URL::previous() }}">List Jobseekers</a> <i class="fa fa-angle-right"></i></li>
                  <li>Details Jobseekers</li>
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
                        <!--<p>Date of Birth (Age): {!!date('d M Y', strtotime($users[0]->dob)) !!} (<span id="agetext" value="{!!date('d M Y', strtotime($users[0]->dob)) !!}"></span> Years)</p>-->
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
                    <!--    @php 
                        $recuriter_id =Auth::user()->id;
                        $bookmark_status = DB::select( DB::raw("select count(id) as id from recruiter_seleteds where jobsecker_id='".$ssid."' and recruiter_id='".$recuriter_id."'"));
                        $numr=$bookmark_status[0]->id;
                        @endphp
                        @if($numr > '0')
                        <a class="btn btn-primary addbutton" style="cursor:pointer; background:#10345e">Bookmarked <i class="mdi mdi-plus-circle-outline"></i></a>
                        @else 
                        <a class="btn btn-primary addbutton"   data-toggle="modal" data-target="#myModal" onclick="openModal(<?=$ssid ?>)" style="cursor:pointer; background:#10345e">Bookmark <i class="mdi mdi-plus-circle-outline"></i></a>
                        @endif -->
						<a class="btn btn-primary addbutton"   data-toggle="modal" data-target="#myModal" onclick="openModal(<?=$ssid ?>)" style="cursor:pointer; background:#10345e">Bookmark <i class="mdi mdi-plus-circle-outline"></i></a>
						<a class="btn btn-primary addbutton"   data-toggle="modal" data-target="#myModal1" onclick="openModal(<?=$ssid ?>)" style="cursor:pointer; background:#10345e">View <i class="mdi mdi-plus-circle-outline"></i></a>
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
         </div>
      </div>
   </div>
</div>
<div class="modal fade" id="myModal1" role="dialog">
   <div class="modal-dialog modal-lg">
      <!-- Modal content-->
      <div class="modal-content">
         <div class="modal-header">
		 <h4 class="modal-title">Bookmark For</h4> 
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
                           <th>Post/Bookmark</th>
                           <th>Number of count</th>
                        </tr>
                     </thead>
                     <tbody id="hideshow">
                       
                        <tr>
                           <td>1</td>
                           <td>hgf</td>
                           <td>hbhbhjb</td>
                        </tr>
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
            <button type="button" class="close" data-dismiss="modal">&times;</button>
            <!-- <h4 class="modal-title">Modal Header</h4> -->
         </div>
         <div class="modal-body">
            <form method="post" action="{{url('skillsave')}}" enctype="multipart/form-data">
               @csrf
               <label><input type="radio"id="published_job" value="job" name="job" checked> Published Job</label>&nbsp;&nbsp;&nbsp;&nbsp;
               <label><input type="radio" id="custom_skilled" value="custom" name="job">  Custom</label>
               <div class="row">
                  <div class="col-lg-12">
                     <div class="form-group mt-3">
                        <input type="hidden" name="jobseekers_id" value="{{$users[0]->id}}" id="jobseekers_id">
                        <input type="hidden" name="recruiter_id" value="{{ Auth::user()->id }}">
                        <!--<label>Select Published Job </label>-->
                        <select id="jobseekerId" class="form-control" name="skill_id" placeholder="Select Published Job"></select>
                     </div>
                  </div>
               </div>
               <div class="row">
                  <div class="col-lg-10">
                     <div class="form-group">
                        <!--<label>Custom Skill</label>-->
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
         <button type="submit" class="btn btn-primary btn-flat">Submit</button>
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
            <button type="button" class="close" data-dismiss="modal">&times;</button>
            <!-- <h4 class="modal-title">Modal Header</h4> -->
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
                        <!--<label>Custom Skill</label>-->
                        <input type="text" class="form-control mt-2" id='customField' name="custom_skill" placeholder="Add New Custom">		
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
   toastr.success(' Bookmark Sucessfully', 'success Alert', {
       timeOut: 5000
   });
</script>
@endif
<script>
   function openModal(val){
          //alert(val);
   
          $("#jobseekers_id").attr("value",val);
   
        $.ajax({
             url:"{{ url('getSkill') }}",
             method:"POST",
             data:{_token:"{{ csrf_token() }}",jobseeker_id:val},
             success:function(response) {
                  //  alert(response);
                  //console.log(response);
                 $('#jobseekerId').html(response);
         }      
         });
   
   $.ajax({
             url:"{{ url('getCustom') }}",
             method:"POST",
             data:{_token:"{{ csrf_token() }}",jobseeker_id:val},
             success:function(response) {
                    // alert(response);
                  //console.log(response);
                 $('#custom_id').html(response);
         }      
         });
   
    }
   
   $(function() {
   setTimeout(function() { $("#hideDiv").fadeOut(1500); }, 2000)
   })
   // $('.iframe-view').css('display', 'none !important;');
   //$('.iframe-view').find('#toolbar').css('display', 'none !important;');
   
   $("#customField").hide();
   $("#custom_id").hide();
   $("#modal_add_id").hide();
   $(function() {
        $('#custom_skilled').click(function(){
            if($(this).is(':checked')){
                $('#customField').show();
                $('#custom_id').show();
                $('#modal_add_id').show();
   	 $('#jobseekerId').hide();
            }
        })
    });
   
   $(function() {
        $('#published_job').click(function(){
            if($(this).is(':checked')){
                $('#customField').hide();
                $('#custom_id').hide();
                $('#modal_add_id').hide();
   	 $('#jobseekerId').show();
            }
        })
    });
</script>
@endsection