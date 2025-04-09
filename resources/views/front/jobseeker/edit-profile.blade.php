@extends('front.layouts.master')
@section('title')
Update-{{ucfirst($users[0]->name)}}
@endsection
@section('content')
<style>

</style>
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/edit_profile.css')}}" />
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/edit_jobseeker.css')}}" />
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/profile.css')}}" />
<div class="breadcrumb-bg">
   <div class="container">
      <div class=" breadcrumb-div mb-0  pl-0 pr-0">
         <div>
            <h4>Edit Profile</h4>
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

 <div class="inner-profile-view">
         <div class="div-profile-container">
            <div class="inner-profile-data">
               <div>
                  <h4>{{ucfirst($users[0]->name)}}</h4>
                  <p>Date of Birth (Age): {!!date('d M Y', strtotime($users[0]->dob)) !!} (<span id="agetext" value="{!!date('d M Y', strtotime($users[0]->dob)) !!}"></span> Years)</p>
                  <input type="hidden" id="ages" value="{!!date('d M Y', strtotime($users[0]->dob)) !!}">
                  <div class="user-details">
						<ul>
							<li>
								<i class="fa fa-user"></i> Gender: {{ucfirst($users[0]->gender)}}
							</li>
							<li>
								<i class="fa fa-globe"></i>Country:  {{$users[0]->country_name}}
							</li>
							<li>
								<i class="fa fa-map-marker"></i> State: {{$users[0]->state_name}}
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
               </div>
            </div>
            <div class="inner-profile-end">
               <div>
                  <div class="profile-img">
                     <div>
                        <img  src="{{ asset('assets')}}/images/jobseekers/{{$users[0]->pic }}"  alt="">
                        <a href=" " class="btn btn-primary">Edit Profile</a>
                     </div>
                  </div>
                  <a href="#" data-toggle="modal" data-target="#myModal" class="btn btn-primary">Change Photo</a>
               </div>
            </div>
         </div>
      </div>


<div class="ijobs_filter-box center-form">
   <div class="text-left">
     
      <!-- Modal start-->
      <div class="modal fade" id="myModal" role="dialog">
         <div class="modal-dialog">
            <form method="post" action="/imagesave/{{$users[0]->id}}" enctype="multipart/form-data" id="formid">
               @csrf
               <input type="hidden" name="hd" value="{{Request::get('id')}}">
               <div class="modal-content">
                  <div class="modal-header">
                     <button type="button" class="close" data-dismiss="modal">&times;</button>
                     <h4 class="modal-title">Profile Photo Upload</h4>
                  </div>
                  <div class="profile-img">
                     <div>
                        <img  src="{{ asset('assets')}}/images/jobseekers/{{$users[0]->pic }}"  alt=""  style="height: 172px;margin-left: 195px;">
                     </div>
                  </div>
                  <div class="file">
                     <input type="file" id="fileLoader" name="pic" value="{{$users[0]->pic }}" title="Load File" accept="image/png, image/gif, image/jpeg"/>
                     <input type="button" value="Change Photo" class="btn btn-block dummyUpload " onclick="openfileDialog();">
                     @error('pic')
                     <div class="invalid-feedback">{{$errors->first('pic')}} </div>
                     @enderror 
                  </div>
                  <div class="modal-footer">
                     <button type="submit" class="btn btn-primary">Submit</button>
                     <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                  </div>
               </div>
            </form>
         </div>
      </div>
      <!-- Trigger the modal with a button 
         <button type="button" class="btn btn-info btn-lg" data-toggle="modal" data-target="#myModal">Open Modal</button>-->
      <!-- Modal -->
      <div class="ijobs_filter-box">
         <div class="text-left">
            <form method="post" action="/update-profile/{{$users[0]->id}}" enctype="multipart/form-data" id="regform">
               @csrf
               <div class="col-lg-12">
			 
                  <div class="col-lg-6" >
				  
                     <div class="form-group">
					   <div class="row">
					   <div class="col-md-4">
                        <label>Full Name</span>
                        </label>
						</div>
						 <div class="col-md-8">
                        <input type="text" class="form-control" value="{{$users[0]->name}}"  name="full_name">
                     </div>
					 </div>
					 </div>
                  </div>
                  <div class="col-lg-6">
                     <div class="form-group">
					   <div class="row">
					   <div class="col-md-4">
                        <label class="col-form-label">Email ID</label>
						</div>
						 <div class="col-md-8">
                        <input type="email" name="email" disabled value="{{$users[0]->email}}" class="form-control">
                     </div>
					 </div>
                  </div>
				  </div>
                  <div class="col-lg-6">
                     <div class="form-group">
					  <div class="row">
					   <div class="col-md-4">
                        <label class="col-form-label">Date of Birth</label>
						</div>
						 <div class="col-md-8">
                        <input type="text" autocomplete="off" value="{!!date('d-m-Y', strtotime($users[0]->dob))!!}"  placeholder="Date of birth" name="dob" class="form-control datepicker input-sm" onkeydown="return false" >
                     </div>
					 </div>
					 </div>
                  </div>
                  <div class="col-lg-6">
                     <div class="form-group">
					 <div class="row">
					   <div class="col-md-4">
                        <label class="col-form-label">Mobile Number</label>
						</div>
						 <div class="col-md-8">
                        <input type="number" name="mobile_number" value="{{$users[0]->phone}}" id="phone" class="form-control">
                     </div>
                  </div>
				  </div>
				  </div>
                  <div class="col-lg-6">
                     <div class="form-group">
					 <div class="row">
					   <div class="col-md-4">
                        <label class="form-label">Qualification <span class="text-danger"></span></label>
						</div>
						 <div class="col-md-8">
                        <select name="qualification_id" id="qualification_id" class="form-control">
                           <option value="">- Select Qualification -</option>
                           @foreach($Qualification as $qname)
                           <option value="{{$qname->id}}" @if($qname->id==$users[0]->qualification_id) selected @endif>{{$qname->name}}</option>
                           @endforeach
                        </select>
                     </div>
                  </div>
				  </div>
				  </div>
                  <input type="hidden" name="hd" value="{{Request::get('id')}}">
                  <div class="col-lg-6">
                     <div class="form-group">
					 <div class="row">
					   <div class="col-md-4">
                        <label class="col-form-label">Gender</label>
						</div>
						 <div class="col-md-8">
                        <select class="form-control" name="gender">
                           <option value="" >- Select Gender -</option>
                           <option value="male"@if($users[0]->gender=='male') selected @endif>Male</option>
                           <option value="female"@if($users[0]->gender=='female') selected @endif>Female</option>
                           <option value="other"@if($users[0]->gender=='other') selected @endif>Other</option>
                        </select>
                     </div>
                  </div>
				  </div>
				  </div>
                  <!-- <div class="col-lg-8" style="margin-left: 15%;"> -->
                  <div class="col-lg-6">
                     <div class="form-group">
					 <div class="row">
					   <div class="col-md-4">
                        <label class="form-label">Country</label>
						</div>
						 <div class="col-md-8">
                        <select name="country_id" id="country" class="form-control">
                           <option value="">- Select Country -</option>
                           @foreach($country as $country_name)
                           <option value="{{$country_name->id}}" @if($country_name->id==$users[0]->country_id) selected @endif>{{$country_name->name}}</option>
                           @endforeach
                        </select>
                     </div>
                  </div>
				  </div>
				  </div>
                  <?php
                     $stf = $users[0]->state_id;
                     $extractval=explode(",",$stf);
                      ?>
                  <div class="col-lg-6">
                     <div class="form-group">
					  <div class="row">
					   <div class="col-md-4">
                        <label class="form-label">State/Province/City</label>
						</div>
						 <div class="col-md-8">
                        <select  name="state_id" id="state" class=" form-control" data-live-search="true">
                           <option value="">- Select City -</option>
                           @foreach($state as $sname)
                           <option <?=in_array($sname->id,$extractval)?'selected':''?> value="{{$sname->id}}">{{$sname->name}}</option>
                           @endforeach
                        </select>
                        {{-- <span>Hold ctrl Key to select multiple state</span> --}}
                     </div>
                  </div>
				  </div>
				  </div>
                  <div class="col-lg-6">
                     <div class="form-group">
					  <div class="row">
					   <div class="col-md-4">
                        <label class="col-form-label">Years of Experience</label>
						</div>
						 <div class="col-md-8">
                        <select class="form-control" name="experance_id" id="experance_id">
                           <option value="" selected>- Select Experience -</option>
                           @foreach ($experience as $exp)
                           <option value="{{$exp->id}}" @if($exp->id == $users[0]->experance_id) selected @endif >{{$exp->name}}</option>
                           @endforeach
                        </select>
                     </div>
                  </div>
				  </div>
				  </div>
                  <div class="col-lg-6">
                     <div class="form-group">
					  <div class="row">
					   <div class="col-md-4">
                        <label class="col-form-label">Skillsets</label>
						</div>
						 <div class="col-md-8">
                        <select multiple="multiple" name="skill_sets[]" id="skill_sets" class="multiple-select-select2 form-control " data-live-search="true" required>
                           <option value="">Select Skill</option>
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
                        {{-- <span>Hold ctrl Key to select multiple skill set</span> --}}
                     </div>
                  </div>
				  </div>
				  </div>
				  <div class="col-lg-6">
				   <div class="form-group">
				  	 <div class="row">
					 <?php
			$jobType=array();
			foreach($job_types as $key=>$job_type){
				$jobType[]= $job_type->job_type;
			}
			?>
							 <label class="col-form-label mb-2">Looking For:</label>
							<div class="col-lg-12">
								<input type="checkbox"  class="mt-2"name="fulltime[]" id="fulltime" value="full-time" <?php if (in_array("full-time", $jobType)) { echo "checked"; } ?> > Full-Time 
								<input type="checkbox"  name="fulltime[]" id="cunsaltant" value="cunsultant" style="  margin-left: 14px;" <?php if (in_array("cunsultant", $jobType)) { echo "checked"; } ?> > Consulting Assessment 
								<input type="checkbox"  name="fulltime[]" id="internship" value="internship" <?php if (in_array("internship", $jobType)) { echo "checked"; } ?> style=" margin-left: 14px;"> Internship
							</div>
							</div>
							</div>
							</div>
                  <div class="col-lg-12" >
                     <label class="col-form-label">Previous Organization</label>
                     <div class="working-div">
                        <div class="row">
                           <div class="col-lg-4" >
                              <div class="form-group mb-0">
                                 <label class="col-form-label">Organization Name
                                 </label>
                              </div>
                           </div>
                           <div class="col-lg-3" >
                              <div class="form-group mb-0">
                                 <label class="col-form-label" style="margin-left: 8px;">Start Date
                                 </label>
                              </div>
                           </div>
                           <div class="col-lg-3" > 
                              <div class="form-group mb-0">
                                 <label class="col-form-label" style="margin-left: -4px;">End Date
                                 </label>
                              </div>
                           </div>
                           @if($wordCount > 0)
							    <div class="col-lg-12">
                            <div class="working-div">  
                           <?php
							      $i='1';
                           ?>
                           @foreach($company as $comp) 
                           @if($comp->start_date!='1970-01-01' && $comp->end_date!='1970-01-01' && $comp->company_name!='')
							  <div class="row">
                                 <div class="col-lg-4" >
                                    <div class="form-group">
                                       <input type="text" id="fee_skip1" onkeyup="myFunction(1)" class="form-control" value="{{$comp->company_name}}" name="company_name[]" required>
                                    </div>
                                 </div>
                                 <div class="col-lg-3" >
                                    <div class="form-group">
                                       <input type="text" id="dt1" class="form-control" value="{!!date('d-m-Y', strtotime($comp->start_date))!!}" name="start_date[]" readonly>
                                    </div>
                                 </div>
                                 <div class="col-lg-3" >
                                    <div class="form-group">
                                       <input type="text" id="mt1" value="{!!date('d-m-Y', strtotime($comp->end_date))!!}" class="form-control" name="end_date[]" readonly>
                                    </div>
                                 </div>
                                 <div class="col-sm-2">
                                    <div onclick="createDivMatch1()" class="add-buttn"><b>+</b></div>
                                    @if($i>1)
                                    <div class="remv1 add-buttn cancel" onclick="removeDiv1(this)">x</div>
                                    @endif
                                 </div>
                              </div>
                              @endif
                              <?php
							      $i++;
                           ?>
                           @endforeach
						   <div id="add_column1" class="adding-inputs mt-2"></div>
						   </div>
							  </div>
                           @else 
								   <div class="col-lg-12" >
									  <div class="working-div">
										 <div class="row">
											<div class="col-lg-4" >
											   <div class="form-group mb-0">
												  <input type="text" id="fee_skip1" onkeyup="myFunction(1)" class="form-control" name="company_name[]">
											   </div>
											</div>
											<div class="col-lg-3" >
											   <div class="form-group mb-0">
												  <input type="text" id="dt1" class="form-control" placeholder="Start Date" name="start_date[]" readonly > 
											   </div>
											</div>
											<div class="col-lg-3" >
											   <div class="form-group mb-0">
												  <input type="text" id="mt1" class="form-control" placeholder="End Date" name="end_date[]" readonly>
											   </div>
											</div>
											<div class="col-sm-2">
											   <div onclick="createDivMatch1()" class="add-buttn"><b>+</b></div>
											</div>
										 </div>
										 </div>
								   </div>
                                 <div id="add_column1" class="adding-inputs mt-20"></div>
                                 @endif 
                     <div class="col-lg-12" >
                        <label class="col-form-label">Resume</label>
                        <div class="working-div">
                           <div class="row">
                           </div>
                           <div class="right download"><a href="../public/assets/cvs/{{$users[0]->cv}}" target="_blank"><i class="fa fa-download" title="Click here to download your resume" ><h5 style="margin-left:-13px;">view cv</h5></i></a>
						   <p></p>
                           </div>
                           <div class="file">
                              <input type="file" id="cvLoader" name="cv" title="Load File" accept=".pdf,.doc,.docx" value="{{$users[0]->cv}}"/>
                              <!--<input type="file"data-allowed-file-extensions="pdf doc docx" id="cvLoader" class="dropify-cv" data-max-file-size="300K" size="300"  data-default-file="../public/assets/cvs/{{$users[0]->cv}}"  name="cv"> -->
                           </div>
                           <input type="button" value="Update CV" class="btn btn-block cvUpload " onclick="opencvDialog();">
                           <!--<a href="../public/assets/cvs/{{$users[0]->cv}}" target="_blank"> <input type="button" value="Update CV" class="btn btn-block cvUpload" onclick="opencvDialog();"></a> -->
                        </div>
                     </div>
					<!--   <div class="col-lg-12">
                   <div class="form-group">
					   <div class="row">
					    <div class="col-lg-1 mt-3">
						@if($users[0]->status == '0')
                      <input type="checkbox" id="active" onclick="return confirm('Are you sure to Active Your Profile')" name="active" value="1" checked>
						@else
							<input type="checkbox" onclick="return confirm('Are you sure to InActive Your Profile')" id="active" name="active" value="0">
						
						@endif
                     </div>  
					   <div class="col-md-10"> 
                        <label class="col-form-label">At this point in time, I am not looking for a job so I would like my profile not to be displayed to the recruiter.</label>
						</div>
						
					 </div>
                  </div>
				  </div> -->
                     <div class="col-md-12  text-right" >
                        <div class="form-group has-feedback">
                           <button type="submit" name="Register" class="btn btn-primary btn-flat ">Update</button>
                        </div>
                     </div>
            </form>
            </div>
            </div>
         </div>
      </div>
   </div>
</div>
<script src="{{ asset('assets/toastr/toastr.min.js')}}"></script>
<link rel="stylesheet" type="text/css" href="{{ asset('assets/toastr/toastr.min.css')}}" />
@if(Session::has('status'))
<script>
   toastr.success('Image Updated Successfully.', 'Success Alert', {
       timeOut: 5000
   });
</script>
@endif
<script>
   function opencvDialog() {
   	// alert("hii");
       $("#cvLoader").click();
   }
</script>
<script>
   function openfileDialog() {
   	// alert("hii");
       $("#fileLoader").click();
   }
</script>
<script>

	var i = 55;
	var date_dt = new Array();
	var date_mt = new Array();
	date_dt = ['dt1'];
	date_mt = ['mt1'];
   function createDivMatch1() {
   i++;
   $( ".stdtcls", ".endtcls").datepicker("destroy");
   var adddiv = '<div class="row"><div class="col-md-4"><div class="form-group"><input type="text" id="fee_skip'+i+'" onkeyup="myFunction('+i+')" class="form-control setRequired" name="company_name[]"></div></div><div class="col-md-3"><div class="form-group"><input type="text" id="dt'+i+'" data-id="dt'+i+'" class="form-control stdtcls" placeholder="Start Date" name="start_date[]" required readonly></div></div><div class="col-md-3"><div class="form-group"><input type="text" id="mdt'+i+'" data-id="mdt'+i+'" class="form-control endtcls" placeholder="End Date" name="end_date[]" required readonly></div></div><div class="col-md-2"><div onclick="createDivMatch1()" class="add-buttn"><b>+</b></div> <div class="remv1 add-buttn cancel" onclick="removeDiv1(this)">x</div></div>';
   
   $("#add_column1").append(adddiv);
   date_dt.push('dt'+i+'');
   date_mt.push('mt'+i+'');
	var dt ='#dt'+i;
	var mt ='#mdt'+i;
	//alert(date_dt);
	
	//$( "#dt2", "#mt2" ).datepicker("rebuild");
	  // $(`dt`).datepicker("refresh"); 
	   
		$(".stdtcls").datepicker({
			dateFormat: "dd-M-yy",
			maxDate: 0,
			changeMonth: true,
			changeYear: true,
			onSelect: function (date) {
				var date2 = $(this).datepicker('getDate');
				date2.setDate(date2.getDate() + 1);
				// $(this).closest('.endtcls').datepicker('setDate', date2);
				//sets minDate to dt1 date + 1
				//$(this).closest('.endtcls').datepicker('option', 'minDate', date2);
				$(mt).datepicker('setDate', date2);
				$(mt).datepicker('option', 'minDate', date2);
			}
		});
		$('.endtcls').datepicker({
			dateFormat: "dd-M-yy",
			maxDate: 0,
			changeMonth: true,
			changeYear: true,
			onClose: function () {
				var dt1 = $(this).closest('.stdtcls').datepicker('getDate');
				console.log(dt1);
				var mt1 = $(this).datepicker('getDate');
				if (mt1 <= dt1) {
					var minDate = $(this).datepicker('option', 'minDate');
					$(this).datepicker('setDate', minDate);
				}
			}
		});

	   
   }
	//console.log(date_dt);
   function removeDiv1(sss)
   {
   	$(sss).parent().parent().remove();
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
           console.log(response);
             $('#state').html(response);
			 $('#state').multiselect('rebuild');
         }      
         });
     });
   });
   
      

   </script>

<script>
function myFunction(v) {
	var fee_skip ='#fee_skip'+v;
	var sdt ='#dt'+v;
	var smt ='#mt'+v;
	if($(fee_skip).val().length > 0) {
        $(sdt).attr('required', true);
        $(sdt).attr('value', '');
        $(smt).attr('required', true);
        $(dt1).attr('required', true);
        
    } else {
        $(sdt).removeAttr('required'); 
        $(smt).removeAttr('required'); 
    }
	
}
</script>
<script>
$(document).ready(function(){
    $(".stdtcls").on("click", function(){
        let stdt= $(this).data("id");
	    let endt= "m"+stdt;
        $("#"+stdt).datepicker({
            dateFormat: "dd-M-yy",
            maxDate: 0,
            onSelect: function (date) {
                var date2 = $("#"+stdt).datepicker('getDate');
                date2.setDate(date2.getDate() + 1);
                $('#'+endt).datepicker('setDate', date2);
                //sets minDate to dt1 date + 1
                $('#'+endt).datepicker('option', 'minDate', date2);
            }
        });
        $('#'+endt).datepicker({
            dateFormat: "dd-M-yy",
            maxDate: 0,
            onClose: function () {
                var dt1 = $("#"+stdt).datepicker('getDate');
                console.log(dt1);
                var mt1 = $('#'+endt).datepicker('getDate');
                if (mt1 <= dt1) {
                    var minDate = $('#'+endt).datepicker('option', 'minDate');
                    $('#'+endt).datepicker('setDate', minDate);
                }
            }
        });
    });
	});
	
	
	
</script>

<script>
$(document).ready(function () {
    $.each(date_dt, function(index,value){
	   var iddd = "#"+value;
	   console.log(iddd);
	});
	
        $("#dt1").datepicker({
            dateFormat: "dd-M-yy",
            maxDate: 0,
			changeMonth: true,
			changeYear: true,
            onSelect: function (date) {
                var date2 = $('#dt1').datepicker('getDate');
                date2.setDate(date2.getDate() + 1);
                $('#mt1').datepicker('setDate', date2);
                //sets minDate to dt1 date + 1
                $('#mt1').datepicker('option', 'minDate', date2);
            }
        });
        $('#mt1').datepicker({
            dateFormat: "dd-M-yy",
            maxDate: 0,
			changeMonth: true,
			changeYear: true,
            onClose: function () {
                var dt1 = $('#dt1').datepicker('getDate');
                console.log(dt1);
                var mt1 = $('#mt1').datepicker('getDate');
                if (mt1 <= dt1) {
                    var minDate = $('#mt1').datepicker('option', 'minDate');
                    $('#mt1').datepicker('setDate', minDate);
                }
            }
        });
    });
</script>
@endsection
