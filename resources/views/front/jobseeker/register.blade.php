@extends('front.layouts.master')
@section('content')
<style>
   #newcaptcha img{
   height: 40px;
   border-radius: 5px;
   }
</style>
<div class="breadcrumb-bg">
   <div class="container">
      <div class=" breadcrumb-div mb-0  pl-0 pr-0">
         <div>
            <h4>Jobseeker Registration</h4>
         </div>
         <div>
         </div>
      </div>
   </div>
</div>
<div class="ijobs_first_sidebar_main_wrapper">
   <div class="container mt-3">
      <div class="row">
         <div class="col-md-12">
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
            <div class="danger-status">
               <h4 class="alert alert-danger">{{session('status')}}</h4>
            </div>
            @endif
            <div class="ijobs_filter-box">
               <div class="text-left">
                  <form method="post" action="{{route('seeker-store')}}" enctype="multipart/form-data" id="regform">
                     @csrf
                     <input type="hidden" name="password" value="{{ implode($pass);}}">
                     <input type="hidden" name="user_type" value="jobseeker">
                     <div class="col-lg-12">
                        <div class="indev col-lg-8" style="margin-left: 15%;">
                           <div class="form-group">
                              <label class="col-form-label">Full Name<span class="form-required text-danger" title="This field is required.">*</span>
                              </label>
                              <input type="text" class="form-control" name="full_name" @if(session('name')) value="{{session('name')}}" @endif  value="{{old('full_name')}}" >
                              <span>Special characters are not allowed.</span>
                           </div>
                        </div>
                        <div class="indev col-lg-8" style="margin-left: 15%;">
                           <div class="form-group">
                              <label class="col-form-label">Mobile Number<span class="form-required text-danger" title="This field is required.">*</label>
                              <input type="text" name="mobile_number"  id="mobile_number" class="form-control"  value="{{old('mobile_number')}}" >
                           </div>
                        </div>
                        <div class="indev col-lg-8" style="margin-left: 15%;">
                           <div class="form-group">
                              <label for="" class="form-label">Country<span class="text-danger">*</span></label>
                              <select name="country_id" id="country" class="form-control">
                                 <option value="" >- Select Country -</option>
                                 @foreach($country as $countrydata)
                                 <option value="{!! $countrydata->id !!}"  @if( old('country_id')  == $countrydata->id) selected="selected" @endif>{!! $countrydata->name !!}</option>
                                 @endforeach
                              </select>
                           </div>
                        </div>
                        <div class="indev col-lg-8" style="margin-left: 15%;">
                           <div class="form-group">
                              <label for="" class="form-label">State/Province/City<span class="text-danger">*</span></label>
                              <input type="hidden" name="ssstate"  id="ssstate" class="form-control"  value="{{old('ssstate')}}" >
                              <select name="state_id" id="state" class="form-control" data-live-search="true">
                                 <option value="">- Select City -</option>
                                 @foreach ($state as $statedata)
                                 <option value="{!! $statedata->id !!}" @if( old('state_id')  == $statedata->id) selected="selected" @endif>{!! $statedata->name !!}</option>
                                 @endforeach
                              </select>
                              {{-- <span>Hold ctrl Key to select multiple skill set</span> --}}
                           </div>
                        </div>
                        <div class="indev col-lg-8" style="margin-left: 15%;">
                           <div class="form-group">
                              <label class="col-form-label">Email ID<span class="form-required text-danger" title="This field is required.">*</span></label>
                              <input type="email" name="email" id="" @if(session('name')) value="{{session('email')}}" @endif class="form-control" value="{{old('email')}}">
                              <span>Please enter a valid email ID, this will be your user ID, and all communications will be sent to this email only.</span>
                           </div>
                        </div>
                        <div class="indev col-lg-8" style="margin-left: 15%;">
                           <div class="form-group row" >
                              <div class="col-md-6">
                                 <div class="form-inline">
                                    <label for="captcha" class="col-form-label text-md-right">Enter Captcha</label>
                                    <input id="captcha" type="text"  class="form-control" placeholder="Enter Captcha" name="captcha"  >
                                 </div>
                              </div>
                              <div class="col-md-6 mt-4">
                                 <div class="captcha" id="captcha_img">
                                    <span id="newcaptcha"><img  src="https://indevjobs.org/captchaImage" /></span>
                                    <button type="button" class="btn btn-danger" id="refreshcaptcha" >
                                    ↻
                                    </button>
                                 </div>
                                 <!--
                                    <div class="captcha" id="captcha_img">
                                    	<span>{!! captcha_img() !!}</span>
                                    	<button type="button" class="btn btn-danger reload" id="reload" >
                                    	 ↻
                                    	</button>
                                    </div>
                                    -->
                              </div>
                           </div>
                        </div>
                        <div class="indev col-md-8 text-right" >
                           <hr>
                        </div>
                        <div class="indev col-md-8 text-right" >
                           <div class="form-group has-feedback">
                              <button type="submit" name="Register" class="btn btn-primary btn-flat">Register My Profile</button>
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
<script src="{{ asset('assets/js/jquery.validate.min.js')}}"></script>
<script>
   $("#mobile_number").on("keypress keyup blur",function (event) {    
      $(this).val($(this).val().replace(/[^\d].+/, ""));
       if ((event.which < 48 || event.which > 57)) {
           event.preventDefault();
       }
   });
</script>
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
<script type="text/javascript">
   $('#reload').click(function () {
   	//alert("hii");
   $.ajax({
   type: 'GET',
   url: '/reload-captcha',
   
   success: function (data) {
   $(".captcha span").html(data.captcha);
   }
   });
   });
</script>
<script>
   $(document).ready(function(){
   
   var country_id = $("#country").val();
   var ssstate = $("#ssstate").val();
   if(country_id!=""){
   $.ajax({
    url:"{{ route('getCountryStateList') }}",
    method:"POST",
    data:{_token:"{{ csrf_token() }}",id:country_id,ssstate:ssstate},
    success:function(response) {
   	 $('#state').html(response);
    }      
   });
   }
   
   $("#state").on("change",function(){
   $("#ssstate").val($("#state").val());
   })
   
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
