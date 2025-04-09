@extends('front.layouts.master')
@section('title')Recruiter jobseeker list @endsection
@section('content')
<style>
   h3 {
   text-align: center;
   }
   .form-control{
	   appearance:auto !important;
   }
      #pagination{
   
    border: 1px solid #00000029;
    color: #141212ed;
	margin-top:25px;
	    width: 4rem;
    height: 2rem;
    text-align: center;
}
</style>
<div>
<div class="breadcrumb-bg">
   <div class="container">
      <div class=" breadcrumb-div mb-0  pl-0 pr-0">
         <div>
            <!-- <h4>List Jobseekers</h4>-->
         </div>
         <div>
            <div class="ijobs_tittle_breadcrumb_wrapper">
               <ul>
                  <li><a href="{{ url('recruiter_jobseeker_list') }}">Home</a> <i class="fa fa-angle-right"></i></li>
                  <li> Jobseekers List</li>
               </ul>
            </div>
         </div>
      </div>
   </div>
</div>
<div class="ijobs_first_sidebar_main_wrappere min-height-auto">
   <div class="container">
      <div class="row mt-3">
         <div class="col-md-12">
            <div class="ijobs_filter-box ">
               <div class="row">
                  <div class="col-md-12">
                     <form method="get">
                     
                        <div class="form-group filter-inputs " id="filter-in">
                        
                           <div>
                              <select class="form-control" name="country"  id="country" onchange=FilterValidate(this.value)>
                                 <option value="">Select Country</option>
                                 @foreach($country as $countrydata)
                                 <option value="{{ $countrydata->id }}" 
                                 @if($countrydata->id == request()->get('country'))
                                 selected 
                                 @endif
                                 >{{ ucfirst($countrydata->name) }}</option>
                                 @endforeach
                              </select>
                           </div>
                           <div>
                              <select class="form-control" name="city"  id="state" onchange=FilterValidate(this.value)>
                                 <option value="">Select City</option>
                                 @foreach($state as $statedata)
                                 <option value="{{ $statedata->id }}" 
                                 @if($statedata->id == request()->get('city'))
                                 selected 
                                 @endif
                                 >{{ ucfirst($statedata->name) }}</option>
                                 @endforeach
                              </select>
                           </div>
                           <div>
                              <select class="form-control" name="skills" onchange=FilterValidate(this.value)>
                                 <option value="">Select Skill</option>
                                 @foreach($category as $categorydata)
                                 <option value="{{ $categorydata->id }}"
                                 @if($categorydata->id == request()->get('skills'))
                                 selected 
                                 @endif
                                 >{{ $categorydata->name }}</option>
                                 @endforeach
                              </select>
                           </div>
                           <div>
                              <select class="form-control" name="experiance" onchange=FilterValidate(this.value)>
                                 <option value="" selected="selected">Select Experience</option>
                                 @foreach($experiances as $experiance)
                                 <option value="{{ $experiance->id }}" 
                                 @if($experiance->id == request()->get('experiance'))
                                 selected 
                                 @endif
                                 >{{ $experiance->name }}</option>
                                 @endforeach   
                              </select>
                           </div>
                           <div>
                              <input type="submit" id="filter-submit" value="Search" disabled class="btn btn-primary">                                                        
                           </div>
                        </div>
                     </form>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>

<div class="ijobs_first_sidebar_main_wrapperr">

   <div class="container">
      @if(session('status'))
      <div class="success-status" id="hideDiv">
         <h4 class="alert alert-success">{{session('status')}}</h4>
      </div>
      @endif
      <div class="row">
         <div class="col-lg-12 col-md-12">
            <div class="ijobs_listing_left_sidebar_wrapper profile-page">
               <div class="col-lg-12">
                  <div class="row">
                     <div class="col-md-6">
                        <div class="cc_featured_product_main_wrapper profile-page pb-3 mb-3">
                           <div class="ijobs_hiring_heading_wrapper ijobs_job_post_heading_wrapper ">
		<h2><span class="text-primary">Profile Found </span>( {{ $users->total()}} )
                           </div>
                        </div>
                     </div>
                     <div class="col-md-6">
                     </div>
                  </div>
               </diV>
               <form id="jobseeker-select" method="post">
                  <div class="row">
                     <div class="col-md-12">
                        <div class="jobs">
                           <div class="row">
						   @php
						    $count = 0;
							@endphp
                              @forelse ($users as $res)
                              @php

                              $ssid = $res->id;
                              $categories= DB::select( DB::raw(" SELECT name FROM `categories` WHERE id IN(SELECT category_id FROM `category_jobseekers` WHERE jobseeker_id='".$ssid."') ") );
                              $country_arr = array();
                              foreach($categories as $country){
                              $country_arr[] = $country->name;
                              }
                              $c_data = implode(', ' ,$country_arr);
							  							  
                              
							 $count++;
							  @endphp
                              <div class="col-md-4">
                                 <div class="job-box">
                                    <div class="job-data">
                                       <a href="{{url('/recruiter-jobseeker-details/')."/".encrypt($res->slug)}}">
                                       <div class="job-top">
                                          <div class="job-txt">
                                             <p><b>{{$res->name}}</b></p>
                                             <p>Age: <?php if($res->dob !=''){ ?> <span class="agecal" value="{{date('d M Y', strtotime($res->dob)) }}"></span></p>
                                             <?php } ?>
                                             <p>Experience: {{$res->exp_name}}</p>
                                             @if($res->state_name!='')
                                             <p>Location: {{$res->state_name}}, {{$res->country_name}}</p>
                                             @else
                                             <p>Location: {{$res->country_name}}</p>
                                             @endif
                                          </div>
                                          @if($res->pic!='')
                                          <div class="job-img">
                                             <img src="{{ asset('assets')}}/images/jobseekers/{{$res->pic }}"/>
                                          </div>
                                          @endif
                                       </div>
                                       <h6 class="bold">Skillsets</h6>
                                       <p>{{ Str::limit($c_data, 120)}}</p>
                                       <div class="">
				  <p><span  style="color: black;">Last Updated On: </span><span>{{date('d M Y', strtotime($res->updated_at)) }}</span></p>
				</div>
                                    </div>
                                    </a>
                                 </div>
                                 </label>  
                              </div>		
									
                              @empty
                              <h3>Profile Not Found </h3>
                              @endforelse
                           </div>
                           <div class="row">
						   <div class="col-md-4">
						 <form>
							<select id="pagination">
							<option value="12" @if($items == 12) selected @endif >12</option>
							<option value="24" @if($items == 24) selected @endif >24</option>
							<option value="48" @if($items == 48) selected @endif >48</option>
							<option value="96" @if($items == 96) selected @endif >96</option>
							</select>
						 </form>  
						 </div>
                              <div class="col-md-8">
                                 {{ $users->appends(request()->except('page'))->links() }}
                              </div>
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
<!-- Modal -->
<div class="modal fade" id="myModal" role="dialog">
   <div class="modal-dialog">
      <!-- Modal content-->
      <div class="modal-content">
         <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal">&times;</button>
         </div>
         <div class="modal-body">
            <form method="post" action="{{url('skillsave')}}" enctype="multipart/form-data">
               @csrf
               <div class="row">
                  <div class="col-lg-12">
                     <div class="form-group">
                        <input type="hidden" name="jobseekers_id" id="jobseekers_id">
                        <input type="hidden" name="recruiter_id" value="{{ Auth::user()->id }}">
                        <label>Skill </label>
                        <select id="jobseekerId" class="form-control" name="skill_id">
                        </select>
                     </div>
                  </div>
               </div>
               <div class="row">
                  <div class="col-lg-12">
                     <div class="form-group">
                        <label>Custom Skill</label>
                        <input type="text" class="form-control" name="custom_skill">
                     </div>
                  </div>
               </div>
               <div class="row">
                  <div class="col-lg-12">
                     <div class="form-check">
                        <label>Description</label>
                        <textarea class="form-control" name="description"></textarea>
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
</div>
</div>
<div id="mainid"></div>
<script src="{{ asset('assets/toastr/toastr.min.js')}}"></script>
<link rel="stylesheet" type="text/css" href="{{ asset('assets/toastr/toastr.min.css')}}" />
@if(Session::has('status'))
<script>
   toastr.error('Data is successfully updated', ' Alert', {
       timeOut: 5000
   });
</script>
@endif



<script>
   function openModal(val){
          $("#jobseekers_id").attr("value",val);
        $.ajax({
             url:"{{ url('getSkill') }}",
             method:"POST",
             data:{_token:"{{ csrf_token() }}",jobseeker_id:val},
             success:function(response) {
                 $('#jobseekerId').html(response);
         }      
         });
    }
   $(function() {
   setTimeout(function() { $("#hideDiv").fadeOut(1500); }, 2000)
   })
</script>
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
</script>
 <script>
     document.getElementById('pagination').onchange = function() { 
         window.location = "{!! $users->url(1) !!}&items=" + this.value; 
     };  </script>
     
    <script>
    function FilterValidate(rr) {
        const myButton = document.getElementById('filter-submit');
        if (rr != '') {
            // Remove the disabled attribute
            myButton.removeAttribute('disabled');
        }else{
            
             myButton.setAttribute('disabled', true);
        }
    }
</script>


@endsection
