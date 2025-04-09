@extends('front.layouts.master')
@section('content')
<style>
   .ijobs_filter-box1 {
   padding: 15px;
   border-radius: 8px;
   background-color: #2584b0;
   font-size: 120%;
   font-weight: bold;
   padding: 8px;
   color: #fff;
   float: left;
   width: 100%;
   box-shadow: 0px 0px 10px rgb(0 0 0 / 10%);
   }
   .indev{
   margin-left: 15%;
   }
   .alert-success{
   margin-top:3%;
   }
   .captcha{
   font-size: 25px;
   background: none;
   font-family: fantasy;
   letter-spacing: 8px;
   border: none;
   }
   .danger-status{
   margin-top: 3%;
   }
   .asss{
       margin-left: -2%;
       }
</style>
<div class="breadcrumb-bg">
   <div class="container">
      <div class=" breadcrumb-div mb-0  pl-0 pr-0">
         <div>
            <h4>Recruiter Registration</h4>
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
                  <form method="post" action="{{url('Save_recruiter')}}" enctype="multipart/form-data" id="recuform">
                     @csrf
                     <input type="hidden" name="password" value="{{ implode($pass);}}">
                     <input type="hidden" name="user_type" value="recruiter">
                     <div class="col-lg-12">
                        <div class="indev col-lg-8">
                           <div class="form-group">
                              <label class="col-form-label">Name <span class="form-required text-danger" title="This field is required.">*</span>
                              </label>
                              <input type="text" class="form-control" name="full_name"  value="{{old('full_name')}}" >
                              <span>Special characters are not allowed.</span>
                           </div>
                        </div>
                        <div class="indev col-lg-8">
                           <div class="form-group">
                              <label class="col-form-label">Organization <span class="form-required text-danger" title="This field is required.">*</span>
                              </label>
                              <input type="text" class="form-control" name="organization" value="{{old('organization')}}" id="organization">
                           </div>
                        </div>
                        <div class="indev col-lg-8" >
                           <div class="form-group">
                              <label for="" class="form-label">Country <span class="text-danger">*</span></label>
                              <select name="country_id" id="country" class="form-control">
                                 <option value="{{old('country_id')}}" >-Select Country-</option>
                                 @foreach($country as $countrydata)
                                 <option value="{!! $countrydata->id !!}"  @if( old('country_id')  == $countrydata->id) selected="selected" @endif>{!! $countrydata->name !!}</option>
                                 @endforeach
                              </select>
                           </div>
                        </div>
                        <div class="indev col-lg-8" >
                           <div class="form-group">
                              <label class="col-form-label">Email ID (Must be an official Email ID) <span class="form-required text-danger" title="This field is required.">*</span></label>
                              <input type="email" name="email" id="" class="form-control" value="{{old('email')}}">
                              <span>Please enter a valid email ID, this will be your user ID, and all communications will be sent to this email only.</span>
                           </div>
                        </div>
                        <div class="indev col-lg-8" >
                           <div class="form-group">
                              <label class="col-form-label">Whatsapp Number <span class="form-required text-danger" title="This field is required.">*</span>
                              </label>
                              <input type="text"  name="mobile_number"  maxlength="10" id="mobile_number" class="form-control"  value="{{old('mobile_number')}}" >
                           </div>
                        </div>
                        <div class="indev col-lg-8">
                      
                           <div class="form-group" >
                        
                              <div class="col-md-6 asss">
                                 <label class="col-form-label">Enter Captcha  <span class="text-danger">*</span></label>
                                 <input id="captcha" type="text"  class="form-control" placeholder="Enter Captcha" name="captcha"  >
                              </div>
                           </div>
                           
                           <div class="col-md-4 mt-3">
                              <div class="captcha" id="captcha_img">
                                 <span id="newcaptcha"><img  src="https://indevjobs.org/captchaImage" /></span>
                                 <button type="button" class="btn btn-danger" id="refreshcaptcha" >
                                 ↻
                                 </button>
                              </div>
                          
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
   // $(document).ready(function() {
   //   $('#captcha_img').on('mousedown', function(e) {
   //       e.preventDefault();
   //   });
   // });
</script>
<script>
   // const pasteBox = document.getElementById("captcha");
   // pasteBox.onpaste = e => {
   //   e.preventDefault();
   //   return false;
   // };
</script>
<script type="text/javascript">
   // $('#reload').click(function () {
   //     //alert("hii");
   // $.ajax({
   // type: 'GET',
   // url: '/reload-captcha',
   
   // success: function (data) {
   // $(".captcha span").html(data.captcha);
   // }
   // });
   // });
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

@endsection
