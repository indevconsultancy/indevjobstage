@extends('front.layouts.master')
@section('title')Scholarship International Development Study @endsection
@section('content')

<div class="breadcrumb-bg">
  <div class="container">
          @if(session('status'))
        <h4 class="alert alert-success">{{session('status')}}</h4>
        @endif
    <div class=" breadcrumb-div mb-0">
      <div>
        <h4>International Scholarships for Students</h4>
      </div>
      <div>
        <div class="ijobs_tittle_breadcrumb_wrapper">
          <ul>
            <li><a href="">Home</a> <i class="fa fa-angle-right"></i></li>
            <li>Scholarship Details</li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="ijobs_first_sidebar_main_wrapper">
  <div class="container mt-3">
    <div class="row">
      <div class="col-md-12">
        <div class="ijobs_filter-box mt-0">
          <div class="row">
	
             <div class="col-md-12">
                <div class="form-group filter-inputs">
				 <div>
                    <select class="form-control" name="country" id="country_id">
                      <option value="" selected="selected">Select Program Country</option>
                     @foreach ($total_coun as $count)
					<option value="{{$count['country_id']}}" 
						@if($count['country_id'] == request()->get('country'))        
						selected 
						@endif >{{$count['name']}}</option>
					@endforeach
                    </select>
                  </div>
                  <div>
                      <input type="hidden" id="hiddencountry">
                    <select class="form-control" name="course" id="course">
                      <option value="">Select Course Type</option>
                        @foreach ($cours as $cour)
					<option value="{{$cour->qualification_id}}" 
						@if($cour->qualification_id == request()->get('course'))          
						selected 
						@endif >{{$cour->qualification_name}}</option>
					@endforeach
                    </select>
                  </div>
                  <div>
					<input type="text" class="form-control" value="<?=@$_GET['scholarship']; ?>"         placeholder="Free Text Search" name="scholarship" id="scholarship_id">
                  </div>          
                </div>
            </div>
		
          </div>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-md-9">
        <div class="ijobs_listing_left_sidebar_wrapper">
          <div class="table-responsive" style="max-height:781px;overflow-y:auto; display:block;">
            <table class="table-bordered payment-table mb-15" style="width: 100%;">
              <thead>
                <tr>
                  <th>Name of the Scholarship</th>
                  <th>Program(s)</th>
                  <th style="min-width: 200px;">Program Country(ies)</th>
                 <th>Details</th>
                </tr>
              </thead>
              <tbody id="hideshow">
			   @foreach ($users as $res)
         {{-- {{dd($res->scholarship_id)}}; --}}
			  @php
			 
			  $ssid = $res->scholarship_id;
			  
			  $countries= DB::select( DB::raw(" SELECT name FROM `countries` WHERE id IN(SELECT country_id FROM `scholarship_countries` WHERE scholarship_id='".$ssid."') ") );
			  
			  //

        $country_arr = array();
        foreach($countries as $country){
			$country_arr[] = $country->name;
		}
        $c_data = implode(', ',$country_arr);
			  @endphp
			  
			    @php
			  $course= \DB::table('scholarship_qualifications')	  
        ->select('scholarship_qualifications.qualification_id')
			  ->where('scholarship_id','=',$res->scholarship_id)
			  ->get();

        $course_arr = array();
        foreach ($course as $values) {
          $data = \DB::table('courses')
          ->select('qualification_name')
          ->where('qualification_id',"=",$values->qualification_id)
          ->first();
		  if($data!=null){
			$course_arr[] = $data->qualification_name;
		  }
         //dd('$data->qualification_name');
        
        }
        $co_data = implode(', ' ,$course_arr);
			  @endphp
                <tr>
                  <td>{{$res->scholarship_name}}</td>
                  <td>{{$co_data}}</td>
                 
                  <td>{{$c_data}}   </td>	
				  <td><a class="btn btn-secondary" href="{{ url('/scholarship/')."/".$res->slug}}" >View Details</a></td>
                </tr>
				  @endforeach         
              </tbody>
			  <tbody id="tabledata"></tbody>
            </table>
          </div>
        </div>
      </div>
      <div class="col-md-3">
	    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding: 0;">
                    <div class="ijobs_add_resume_wrapper mb-20 pt-30 pb-30 ">
                        <div class="ijobs_add_resume_img_overlay"></div>
                        <div class="ijobs_add_resume_cont">
                            <h4 class="text-white mb-40 lh-25">Do you want to know about any scholarship not listed here? </h4>
                            
                                <h5 class="text-white"><a href="mailto:editor@indevjobs.org" class="text-white">Write to us at:<br><br>editor@indevjobs.org</a></h5>
                            
                        </div>
                    </div>
                </div>
			</div>
		<div class="col-md-3">
         <div class="side-bar pt-0 pb-0" style="background: transparent; box-shadow: none;">
              <div class="row">
                  <div class="ads">
                  @include('ads.unit3')
                  </div>
              </div>
          </div>
    
      </div>
    </div>
  </div>
  </div>
    <script>
    $(document).ready(function(){
     $("#country_id").change(function(){
         $('#hideshow').hide();
        var country_id = $(this).val();
        var course = $(course).val();
		
        $.ajax({
         url:'/countryajax',
         method:"POST",
         data:{_token:"{{ csrf_token() }}",country_id:country_id,course:course},
         success:function(response) {
           //alert(response);
             $('#tabledata').html(response);
             $('#hiddencountry').val(response);
         }      
         });
     });
   });
   </script>
   <script>
    $(document).ready(function(){
        
     $("#course").change(function(){
         $('#hideshow').hide();
         var course = $(this).val();
         var hidncountry_id = $(hiddencountry).val();
         
        $.ajax({
         url:'/countryajax',
         method:"POST",
         data:{_token:"{{ csrf_token() }}",country_id:hidncountry_id,course:course},
         success:function(response) {
          // alert(response);
           $('#tabledata').html(response);
         }      
         });
     });
   });
   </script>
   <script>
    $(document).ready(function(){
     $("#scholarship_id").keyup(function(){
         $('#hideshow').hide();
         var scholarship_id = $(this).val();
        
        $.ajax({
         url:'/countryajax',
         method:"POST",
         data:{_token:"{{ csrf_token() }}",scholarship_id:scholarship_id},
         success:function(response) {
           //alert(response);
             $('#tabledata').html(response);
         }      
         });
     });
   });
   </script>
@endsection