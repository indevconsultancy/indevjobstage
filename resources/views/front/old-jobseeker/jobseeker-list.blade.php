@extends('front.layouts.master')
@section('title')recuriter jobseeker list @endsection
@section('content')
<style>
   h3 {
   text-align: center;
   }
   .form-control{
	   appearance:auto !important;
   }
</style>
<div class="breadcrumb-bg">
   <div class="container">
      <div class=" breadcrumb-div mb-0  pl-0 pr-0">
         <div>
            <!-- <h4>List Jobseekers</h4>-->
         </div>
         <div>
            <div class="ijobs_tittle_breadcrumb_wrapper">
               <ul>
                  <li><a href="{{ url('recuriter_jobseeker_list') }}">Home</a> <i class="fa fa-angle-right"></i></li>
                  <li>List Jobseekers</li>
               </ul>
            </div>
         </div>
      </div>
   </div>
</div>
<div class="ijobs_first_sidebar_main_wrappere min-height-auto">
   <div class="container">
      <div class="row">
         <div class="col-md-12">
            <div class="ijobs_filter-box mt-0 mb-0">
               <div class="row">
                  <div class="col-md-12">
                     <form method="get">
                        <div class="form-group filter-inputs" id="filter-in">
                           <div>
                              <select class="form-control" name="country"  id="country">
                                 <option value="">Select Country</option>
                                 @foreach($country as $countrydata)
                                 <option value="{{ $countrydata->id }}" 
                                 @if($countrydata->id == request()->get('country'))
                                 selected 
                                 @endif
                                 >{{ $countrydata->name }}</option>
                                 @endforeach
                              </select>
                           </div>
                           <div>
                              <select class="form-control" name="city"  id="state">
                                 <option value="">Select City</option>
                                 @foreach($state as $statedata)
                                 <option value="{{ $statedata->id }}" 
                                 @if($statedata->id == request()->get('city'))
                                 selected 
                                 @endif
                                 >{{ $statedata->name }}</option>
                                 @endforeach
                              </select>
                           </div>
                           <div>
                              <select class="form-control" name="skills">
                                 <option value="">Select Skills</option>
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
                              <select class="form-control" name="experiance">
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
							<input type="text" class="form-control" value="{{request()->get('email')}}" name="email" id="email" placeholder="Search Email">
						</div>
                           <div>
                              <input type="submit" value="Search" class="btn btn-primary">                                                        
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
                        <!--<div class=" indev text-right" style="margin-right: 10px;margin-bottom: 5px;" >
                           <a href="{{url('bookmarklist')}}" class="btn btn-primary">Bookmark List</a>
                           
                           </div>--> 
                     </div>
                  </div>
               </diV>
               <form id="jobseeker-select" method="post">
                  <div class="row">
                     <div class="col-md-12">
                        <div class="jobs">
                           <div class="row">
                              @forelse ($users as $res)
                              @php
                              $ssid = $res->id;
                              $categories= DB::select( DB::raw(" SELECT name FROM `categories` WHERE id IN(SELECT category_id FROM `category_jobseekers` WHERE jobseeker_id='".$ssid."') ") );
                              $country_arr = array();
                              foreach($categories as $country){
                              $country_arr[] = $country->name;
                              }
                              $c_data = implode(',',$country_arr);
                              @endphp
                             
                              <div class="col-md-4">
                                 <div class="job-box">
                                    <div class="job-data">
                                       
                                       <div class="job-top">
                                          <div class="job-txt">
                                             <p><b>{{$res->name}}</b></p>
                                             <p>Age: <?php if($res->dob !=''){ ?> <span class="agecal" value="{{date('d M Y', strtotime($res->dob)) }}"></span></p>
                                             <?php } ?>
											 <p>Email: {{$res->email}}</p>
                                             <!--<p>Experience:{{$res->email}} </p> -->
                                             
                                          </div>
                                          @if($res->pic!='')
                                          <div class="job-img">
                                             <img src="{{ asset('assets')}}/images/jobseekers/{{$res->pic }}"/>
                                          </div>
                                          @endif
                                       </div>
                                       <h6 class="bold">Skillsets</h6>
                                       <p>{{ Str::limit($c_data, 120)}}</p>
                                    </div>
                                    
                                <div class="job-footer">
										<p><span  style="color: black;"></span> <span><a href="{{url('/old-jobseeker-edit/')."/".$res->slug}}"  style="color: black;">Edit </a></span></p>
                                    </div>
                                 </div>
                                 </label>  
                              </div>
                              @empty
                              <h3>Profile Not Found </h3>
                              @endforelse
                           </div>
                           <div class="row">
                              <div class="col-md-12">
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
@endsection