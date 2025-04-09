@extends('front.layouts.master')
@section('title')recuriter jobseeker list @endsection
@section('content')
<html lang="en">
   <head>
      <!-- Required meta tags -->
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
      <!-- Bootstrap CSS -->
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery.sumoselect/3.1.6/sumoselect.min.css">
      <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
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
   </head>
   <body>
      <div class="container">
         <h3 class="text-center bg-light">Edit Jobseekers</h3>
         <!--<form class="needs-validation" method="POST"  enctype="multipart/form-data"> -->
         <form method="post" action="/update-old-jobseeker/{{$users[0]->id}}" enctype="multipart/form-data">
 @csrf
            <div class="form-row">
               <div class="col-md-6 mb-3">
                  <label for="validationTooltip01">Name</label>
                  <input type="text" class="form-control" id="validationTooltip01" value="{{$users[0]->name}}" placeholder="Enter name" name="full_name" required>
               </div>
               <div class="col-md-6 mb-3">
                  <label for="validationTooltipUsername">Email</label>
                  <div class="input-group">
                     <input type="email" class="form-control"  value="{{$users[0]->email}}" name="email" disabled placeholder="Email id" aria-describedby="validationTooltipUsernamePrepend">
                  </div>
               </div>
            </div>
            <div class="form-row">
               <div class="col-md-6 mb-3">
                  <label for="">D O B</label>
                  <input type="text" autocomplete="off" value="{!!date('d-m-Y', strtotime($users[0]->dob))!!}"  placeholder="Date of birth" name="dob" class="form-control datepicker input-sm" onkeydown="return false" >
               </div>
               <div class="col-md-6 mb-3">
                  <label for="">Phone No.</label>
                  <div class="input-group">
                     <input type="number" class="form-control" id="" value="{{$users[0]->phone}}" name="phone" placeholder="Mobile no" aria-describedby="validationTooltipUsernamePrepend" >
                  </div>
               </div>
            </div>
            <div class="form-row">
               <div class="col-md-6 mb-3">
                  <label for="validationTooltip03">Qualification </label>
                  <select name="qualification" class="form-control" id="">
                     <option value="">- Select Qualification -</option>
                     @foreach($Qualification as $qname)
                     <option value="{{$qname->id}}" @if($qname->id==$users[0]->qualification_id) selected @endif>{{$qname->name}}</option>
                     @endforeach
                  </select>
               </div>
               <div class="col-md-6 mb-3">
                  <label for="validationTooltip04">Gender</label> <br>
                  <div class="custom-control custom-radio custom-control-inline">
                     <input type="radio" id="customRadioInline1" name="gender" value="male"<?php
                        if($users[0]->gender=='male'){
                           echo "checked";
                        } ?> class="custom-control-input">
                     <label class="custom-control-label" for="customRadioInline1">Male</label>
                  </div>
                  <div class="custom-control custom-radio custom-control-inline">
                     <input type="radio" id="customRadioInline2" name="gender" value="female"<?php
                        if($users[0]->gender=='female'){
                           echo "checked";
                        } ?> class="custom-control-input">
                     <label class="custom-control-label" for="customRadioInline2" >Female</label>
                  </div>
                  <div class="custom-control custom-radio custom-control-inline">
                     <input type="radio" id="customRadioInline3" name="gender" value="Other" class="custom-control-input">
                     <label class="custom-control-label" for="customRadioInline3">Other</label>
                  </div>
               </div>
            </div>
            <div class="form-row">
               <div class="col-md-6 mb-3">
                  <label for="validationTooltip01">Country</label>
                  <select name="country" class="form-control" id="country_id">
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
                     <select name="state" class="form-control" id="state_id">
                        <option value="">Select State</option>
                        @foreach($states as $sname)
                        <option <?=in_array($sname->id,$extractval)?'selected':''?> value="{{$sname->id}}">{{$sname->name}}</option>
                        @endforeach
                     </select>
                  </div>
               </div>
               <div class="col-md-6 mb-3">
                  <label for="validationTooltipUsername">Experience</label>
                  <div class="input-group">
                     <select name="experience" class="form-control" id="">
                        <option value="">Select Experience</option>
                        @foreach ($experience as $exp)
                        <option value="{{$exp->id}}" @if($exp->id == $users[0]->experance_id) selected @endif >{{$exp->name}}</option>
                        @endforeach
                     </select>
                  </div>
               </div>
            </div>
            <div class="form-row">
               <div class="col-md-6 mb-3">
                  <label>Skill Sets</label>
                  <select multiple="multiple" name="skill_sets[]" class="selectBox form-control " data-live-search="true" >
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
               </div>
            </div>
            <div class="form-row">
               <div class="col-md-6 mb-3">
                  <label for="validationTooltip01">Photo</label>
                  <div class="input-group">
                     <input type="file" class="dropify"   accept="image/png, image/jpeg" data-default-file="../public/assets/cvs/{{$users[0]->cv}}"  name="photo" >
                  </div>
               </div>
               <div class="col-md-6 mb-3">
                  <label for="validationTooltipUsername">CV</label>
                  <a download  target="_blank" class="download" href="../public/assets/cvs/" title="Donload Cv"> download cv </a> 
                  <div class="input-group">
                     <input type="file" class="dropify" name="cv" data-default-file="../public/assets/cvs/" accept=".doc,.docx,.xml,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document">
                  </div>
               </div>
            </div>
            <div class="col-md-12  text-right" >
               <div class="form-group has-feedback">
                  <button type="submit" name="Register" class="btn btn-primary btn-flat ">Update</button>
               </div>
            </div>
            <!--  <button class="btn btn-primary mb-3" name="submit" type="submit">Submit form</button> -->
         </form>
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
      <script>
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
      <script src="js/jquery.magnific-popup.min"></script>
      <script type="text/javascript">
         $(document).ready(function() {
          
           function loadData(type, category_id) {
             $.ajax({
               url: "filter.php",
               type: "POST",
               data: {
                 type: type,
                 id: category_id
               },
               success: function(data) {
                 if (type == "stateData") {
                   $("#state_id").html(data);
         
                 } else {
                   $("#country_id1").append(data);
                 }
               }
             });
           }
           loadData();
           $("#country_id").on("change", function() {
             var state = $("#country_id").val();
             loadData("stateData", state);
           })
         });
      </script>
      <script>$('.dropify').dropify();</script>
      <script>
         $(document).ready(function () {
         $('.selectBox').SumoSelect({
           placeholder: "Select skill sets",
               maximumSelectionLength: 6,
               closeOnSelect: false,
               Width:900,
         });
         });
      </script>
	  <script>
    $(document).ready(function(){
     $("#country_id").change(function(){
        var country_id = $(this).val();
        $.ajax({
         url:"{{ route('getCountryStateList') }}",
         method:"POST",
         data:{_token:"{{ csrf_token() }}",id:country_id},
         success:function(response) {
           console.log(response);
             $('#state').html(response);
			 $('#state').multiselect('rebuild');
         }      
         });
     });
   });
   </script>
   </body>
   @endsection