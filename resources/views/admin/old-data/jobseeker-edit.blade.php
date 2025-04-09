@extends('layouts.admin')
@section('content')
<div class="content-wrapper">
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery.sumoselect/3.1.6/sumoselect.min.css">
  <link rel="stylesheet" href="css/magnific-popup.css" />
  <link rel="stylesheet" type="text/css" href="https://jeremyfagis.github.io/dropify/dist/css/dropify.min.css">
  <link rel="stylesheet" type="text/css" href="https://stage.indevjobs.org/public/assets/css/jquery-ui.css" />
 <style>
  .SumoSelect {
    width: 100%;
}
a.download {
    color: #007bff;
    text-decoration: none;
    background-color: transparent;
    -webkit-text-decoration-skip: objects;
    /* text-align: right; */
    margin-left: 74%;
}
 </style>
  <title>Edit Jobseekers</title>
<body>
  <div class="container">
    <h3 class="text-center bg-light">Edit Jobseeker</h3>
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
	 <section class="content">
    <form method="post" enctype="multipart/form-data" action="{{ route('jobseeker.update', $users[0]->id) }}">
	@csrf
	 {{ method_field('PUT') }}
      <div class="form-row">
        <div class="col-md-6 mb-3">
          <label for="validationTooltip01">Name</label>
          <input type="text" class="form-control" id="validationTooltip01" value="{{$users[0]->name}}" placeholder="Enter name" name="full_name" required>
          
        </div>
        <div class="col-md-6 mb-3">
          <label for="validationTooltipUsername">Email</label>
          <div class="input-group">
            <input type="email" class="form-control"  name="email"  value="{{$users[0]->email}}" placeholder="Email id" aria-describedby="validationTooltipUsernamePrepend" disabled>
           
          </div>
        </div>
      </div>
      <div class="form-row">
        <div class="col-md-6 mb-3">
          <label for="">D O B</label>
          <input type="text" class="form-control datepicker" autofill="off" id="" value="{!!date('d-m-Y', strtotime($users[0]->dob))!!}" name="dob" placeholder="DOB" required>
         
        </div>
        <div class="col-md-6 mb-3">
          <label for="">Phone No.</label>
          <div class="input-group">
            <input type="number" class="form-control" id=""  value="{{$users[0]->phone}}" name="mobile_number" placeholder="Mobile no" aria-describedby="validationTooltipUsernamePrepend" >
          </div>
        </div>
      </div>
      <div class="form-row">
        <div class="col-md-6 mb-3">
          <label for="validationTooltip03">Qualification </label>
			 <select name="qualification_id" id="qualification_id" class="form-control" required>
		<option value="">- Select Qualification -</option>
		 @foreach($Qualification as $qname)
                     <option value="{{$qname->id}}" @if($qname->id==$users[0]->qualification_id) selected @endif>{{$qname->name}}</option>
                     @endforeach
	</select>
          
        </div>
        <div class="col-md-6 mb-3">
	<label class="col-form-label">Gender<span class="form-required text-danger" title="This field is required.">*</span></label>	
		<select class="form-control" name="gender" required>
		<option value="">- Select Gender -</option> 
		<option value="male"@if($users[0]->gender=='male') selected @endif>Male</option>
			   <option value="female"@if($users[0]->gender=='female') selected @endif>Female</option>
			   <option value="other"@if($users[0]->gender=='other') selected @endif>Other</option>
		</select>
        </div>
      </div>
      <div class="form-row">
        <div class="col-md-6 mb-3">
          <label for="validationTooltip01">Country</label>
          <select class="form-control" name="country_id"  id="country" required>
		  <option value="">Select Country</option>
		  @foreach($country as $country_name)
                     <option value="{{$country_name->id}}" @if($country_name->id==$users[0]->country_id) selected @endif>{{$country_name->name}}</option>
                     @endforeach
		</select>
         
        </div>
		  <?php
                  $stf = $users[0]->state_id;
                  $extractval=explode(",",$stf);
                   ?>
        <div class="col-md-6 mb-3">
          <label for="validationTooltipUsername">State</label>
          <div class="input-group">
          <select class="form-control" name="state_id"  id="state">
			 <option value="">Select City</option>
			  @foreach($states as $sname)
                           <option <?=in_array($sname->id,$extractval)?'selected':''?> value="{{$sname->id}}">{{$sname->name}}</option>
                           @endforeach
		  </select>
          </div>
        </div>
      </div>
      <div class="form-row">
        <div class="col-md-6 mb-3">
		    <label class="col-form-label">Skillsets<?php $xyz=""; $abc = old('allskill_sets'); $xyz = explode(",",$abc); ?><span class="form-required text-danger" title="This field is required.">*</span></label>
		<input type="hidden" name="allskill_sets"  id="allskill_sets" />
          <select multiple="multiple" name="skill_sets[]" id="skill_sets" class=" form-control login-mt-select" data-live-search="true" required>
		     @foreach($category as $skill)
                  <option value="{{$skill->id}}"  
                  @foreach($skills as $row)
                  @if($row->category_id==$skill->id)
                  selected
                  @endif
                  @endforeach
                  >{{$skill->name}}</option>
                  @endforeach
                  </select>
	</select>
        </div>
        <div class="col-md-6 mb-3">
          <label for="validationTooltipUsername">Experience</label>
          <div class="input-group">
					  <select class="form-control" name="experance_id" id="experance_id" required>
				<option value="" disabled selected>- Select Experience -</option>
			  @foreach ($experience as $exp)
                        <option value="{{$exp->id}}" @if($exp->id == $users[0]->experance_id) selected @endif >{{$exp->name}}</option>
                        @endforeach
			</select>
            
          </div>
        </div>
      </div>
     <!--  <div class="form-row">
        <div class="col-md-12 mb-2">
          <label for="validationTooltip01">Address</label>
        <input type="text" class="form-control p-2" name="address" value="" placeholder="Address" >
          
        </div>
      </div>
     <div class="form-row">
        <div class="col-md-12 mb-2">
          <label>Skill Sets</label>
          <select multiple="multiple" name="skill_sets[]" class="selectBox form-control " data-live-search="true" required>
       
        </select>
        </div>
      </div> -->
	 <div class="form-row">
	  <label for="validationTooltipUsername" >Looking For</label>
			<div class="col-md-12 mb-2">
			<?php
			$jobType=array();
			foreach($job_types as $key=>$job_type){
				$jobType[]= $job_type->job_type;
			}
			?>
		
			<input type="checkbox"  name="fulltime[]" id="fulltime" value="full-time" <?php if (in_array("full-time", $jobType)) { echo "checked"; } ?> > Full-Time 
			<input type="checkbox" name="fulltime[]" id="cunsaltant" value="cunsultant" <?php if (in_array("cunsultant", $jobType)) { echo "checked"; } ?> style="margin-left: 147px;" >  Consulting Assisnment 
			<input type="checkbox"  name="fulltime[]" id="internship" value="internship" <?php if (in_array("internship", $jobType)) { echo "checked"; } ?> style=" margin-left: 167px;"  >  Internship
			</div>
		  </div> 
        <div class="form-row">
        <div class="col-md-6 mb-3">
          <label for="validationTooltip01">Photo</label>
          <div class="input-group">
          <input type="file" class="dropify"  value="/public/assets/cvs/{{$users[0]->pic}}" accept="image/png, image/jpeg" data-default-file=""  name="pic" >
        </div>
        </div>
        <div class="col-md-6 mb-3">
          <label for="validationTooltipUsername">CV</label>
          <div class="input-group">
          <input type="file"  value="/public/assets/cvs/{{$users[0]->cv}}" class="dropify" name="cv" data-default-file="" accept=".doc,.docx,.xml,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document">
          </div>
        </div>
	<button class="btn btn-primary mb-3 float-right" name="submit" type="submit" style="margin-left: 963px;">Submit form</button>	
      </div>
      
    </form>
  </section>
 </div>
  <!-- Optional JavaScript -->
  <!-- jQuery first, then Popper.js, then Bootstrap JS -->
  <script src="https://stage.indevjobs.org/public/assets/js/jquery-ui-1.12.1.js"></script>
  <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.2/jquery.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
  <script type="text/javascript" src="https://jeremyfagis.github.io/dropify/dist/js/dropify.min.js"></script>
  <script src="https://stage.indevjobs.org/public/assets/js/jquery-ui-1.12.1.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.sumoselect/3.1.6/jquery.sumoselect.min.js"></script>
  <script src="{{ asset('assets/toastr/toastr.min.js')}}"></script>
<link rel="stylesheet" type="text/css" href="{{ asset('assets/toastr/toastr.min.css')}}" />
@if(Session::has('msg'))
<script>
   toastr.danger('Mail already exist', 'danger Alert', {
       timeOut: 5000
   });
</script>
@endif
<script>
	$('.mt-select, .login-mt-select').SumoSelect({
			selectAll: true,
		});
  // Example starter JavaScript for disabling form submissions if there are invalid fields
  (function() {
    'use strict';
    window.addEventListener('load', function() {
      // Fetch all the forms we want to apply custom Bootstrap validation styles to
      var forms = document.getElementsByClassName('needs-validation');
      // Loop over them and prevent submission
      var validation = Array.prototype.filter.call(forms, function(form) {
        form.addEventListener('submit', function(event) {
          if (form.checkValidity() === false) {
            event.preventDefault();
            event.stopPropagation();
          }
          form.classList.add('was-validated');
        }, false);
      });
    }, false);
  })();
  
  $( function() {
      /*$( ".datepicker" ).datepicker({
		  selectMonth:true,
		  changeMonth: true,
		  changeYear: true
		  
	  });*/
	  var yearend = new Date().getFullYear();
	  //alert(yearend);
	  var yearstart = yearend - 18;
	  //alert(yearstart);
	  
	  var newstart = yearstart - 80;
	  $('.datepicker').datepicker({
        changeMonth: true,
        changeYear: true,
        //maxDate: new Date(),
        //dateFormat: 'dd/mm/yy',
        dateFormat: 'yy/mm/dd',
		//startDate: '-10y',
		yearRange: newstart+":"+yearstart,
		maxDate: '-18y',
		//yearRange: "-18y:" + new Date().getFullYear(),
        //endDate: '-18y',
        autoclose: true,
		//maxDate:'+1m +10d',
		//minDate: -10,
		//yearRange: new Date().getFullYear() + ':-18',
		//  yearRange: "-50:-16"
		 // yearRange: 'new Date():-18',
        //maxDate: '-18y'
    });
    });   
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
<script src="js/jquery.magnific-popup.min"></script>

<script>$('.dropify').dropify();

</script>

</body>
</html>
@endsection