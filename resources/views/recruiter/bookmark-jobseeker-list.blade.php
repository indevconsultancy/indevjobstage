@extends('front.layouts.master')
@section('title')admin jobseeker list @endsection
@section('content')
<style>
   h3 {
   text-align: center;
   }
   .job-sg {
   width: auto;
   float: none;
   display: inline-block;
   max-width: 500px;
   }
</style>
<div class="breadcrumb-bg">
   <div class="container">
     <div class="breadcrumb-div mb-0  pl-0 pr-0">
         <ul>
            <li><i class="fa fa-angle-left" style="color:white;">&nbsp;&nbsp;&nbsp;</i><a href="{{ URL::previous() }}" style="color:white;"> Bookmark List</a></li>
         </ul>
         <div>
         <div>
            <div class="ijobs_tittle_breadcrumb_wrapper">
               <ul>
                  <li><a href="{{ URL::previous() }}">Home</a> <i class="fa fa-angle-right"></i></li>
                  <li>Jobseekers List</li>
               </ul>
            </div>
         </div>
      </div>
   </div>
</div>
<div class="ijobs_first_sidebar_main_wrapper">
   <div class="container">
      <div class="row">
         <div class="col-lg-12 col-md-12 mt-2">
            <div class="ijobs_listing_left_sidebar_wrapper profile-page">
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
                              $c_data = implode(', ',$country_arr);
                              @endphp
                              <div class="col-md-4">
                                 <div class="job-box">
                                    <div class="job-data">
                                       <a href="{{url('/bookmark-jobseeker-details/')."/".encrypt($res->slug)}}">
                                       <div class="job-top">
                                          <div class="job-txt">
                                             <p style=" color: black;">{{$res->name}}</p>
                                             <p>Age: <?php if($res->dob !=''){ ?> <span class="agecal" value="{{date('d M Y', strtotime($res->dob)) }}"></span></p>
                                             <?php } ?>
                                             <p>Experience: {{$res->exp_name}}</p>
                                              @if($res->state_name !='')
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
                                    </div>
                                    </a>
                                   
                                    
                                   
				<div class="job-footer">
                                       <p><span  style="color: black;">Last Updated On:</span><span>{{date('d M Y', strtotime($res->updated_at)) }}</span></p>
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
   
    }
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
