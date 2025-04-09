

        <h4 class="mb-20" id="job_second">Set your Preference for Job Alert</h4>
        <div class="row" id="job_alert_submain">
            <div class="col-md-12">
                <div  class="row">
                {{-- <div class="col-md-12">
                    <div class="form-group">

                        <div class="want-job-alert">
                        <label for="" class="form-label">Category <span class="text-danger">*</span></label>
                         <div class="row">
                            <div class="col-md-12">
                            <div class="d-flex">
                                <input type="checkbox" name="job_type[]" id="national_job" value="National" >
                                <span class="job-alert-check-box mr-15">National</span>
                            <br>

                            <input type="checkbox" name="job_type[]" id="international_job" value="InterNational">
                            <span class="job-alert-check-box">InterNational</span>
                            </div>
                                @error('job_type')
                                    <div class="invalid-feedback">{{$errors->first('job_type')}} </div>
                                @enderror
                            </div>
                        </div> 
                        </div>
                    </div>
                </div> --}}
                <div class="col-md-12" id="country_list">
                    <div class="form-group">
                        <div class="row">
                            <div class="want-job-alert">
                                <div class="col-md-6">
                                    <label for="" class="form-label">Country <span class="text-danger">*</span></label>
                                    
                                    <select class="form-control basic-select @error('country_id_job') is-invalid @enderror select2-search" data-live-search="true" data-live-search-style="startsWith" name="country_id_job" id="country" required>
                                    <option value="" selected="selected">Select Country</option>
                                        @foreach($country as $countrydata)
                                            <option value="{{ $countrydata->id }}">{{ $countrydata->name }}</option>
                                        @endforeach
                                    </select>
                                        @error('country_id_job')
                                            <div class="invalid-feedback">{{$errors->first('country_id_job')}}</div>
                                        @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="form-group">
                        <p></p>
                         <div class="want-job-alert"> 
                        <label for="" class="form-label">Do you want to receive International job alert? <span class="text-danger">*</span></label>
                        <div class="row">
                            <div class="col-md-12">
                            <div class="d-flex">
                                <input type="radio" name="job_type" id="national_job" value="InterNational" >
                                <span class="job-alert-check-box mr-15">Yes</span>
                            <br>

                            <input type="radio" name="job_type" id="international_job" value="National">
                            <span class="job-alert-check-box">No</span>
                            </div>
                                @error('job_type')
                                    <div class="invalid-feedback">{{$errors->first('job_type')}} </div>
                                @enderror
                            </div>
                        </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="want-job-alert">
                        <div class="form-group">
                            <label for="" class="form-label">Skill Set</label>
                            <div class="row">
                                <div class="col-md-6">
                                    <label class="input-checkbox">
                                        <input type="checkbox" class="checked-radio" name="select-all" id="select-all" /><span class="checkmark"></span>Select All
                                    </label>
                                </div>
                                  @foreach($category as $categorydata)
                                <div class="col-md-6">
                                    <label class="input-checkbox">
                                        <input type="checkbox" class="checked-radio checked-skill" name="skill_set[]" id="skill_set" value="{{ $categorydata->id }}">
                                        <span class="checkmark"></span> {{ $categorydata->name }}
                                    </label>
                                </div>
                                @endforeach
                                  @error('skill_set')
                                        <div class="invalid-feedback">{{$errors->first('skill_set')}} </div>
                                  @enderror
                            </div>
                        </div>
                    </div>
                </div>
                    <div class="col-md-12">
                        <div class="want-job-alert">
                            <label for="" class="form-label">Experience (optional)</label>
                            <div class="row">
                                <div class="col-md-6">
                                <div class="form-group">
                                <select class="form-control basic-select @error('experiance_id') is-invalid @enderror select2-search" data-live-search="true" data-live-search-style="startsWith" name="experiance_id">
                                <option value="" selected="selected">Select Experience</option>
                                <option value="0">All</option>
                                    @foreach($experiances as $experiance)
                                    <option value="{{ $experiance->id }}">{{ $experiance->name }}</option>
                                    @endforeach
                                </select>
                                @error('experiance_id')
                                    <div class="invalid-feedback">{{$errors->first('experiance_id')}} </div>
                                @enderror
                                </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>


  <script>
// $("#country_list").hide();

// $("#national_job, #international_job").click(function () {
//     if ($('#national_job').is(":checked") && $('#international_job').is(":checked")) {
//         $('#country_list').show();
//     }
//     if ($('#national_job').is(":checked") && $('#international_job').is(":checked")) {
//         $('#country_list').show();
//     }
//     if (!$('#national_job').is(":checked") && $('#international_job').is(":checked")) {
//         $('#country_list').hide();
//     }
//     if ($('#national_job').is(":checked") && !$('#international_job').is(":checked")) {
//         $('#country_list').show();
//     }
// }
// 	 $(function() {
//         $('#national_job').click(function(){
//             if($(this).is(':checked')){
//                 $('#country_list').show();

//             }else{
//                 $('#country').prop('selectedIndex',0);
//                 $('#country_list').hide();
                
//                 // $('#country_list').attr({value:"",selected:"selected"}).change();

//             }

//         })
//     })

// // $("#country_list").hide();
//     $(function() {
//         $('#international_job').click(function(){
//             if($(this).is(':checked')){
//                 $('#country_list').hide();
//             }else if($('#national_job').is(':checked')){
//                 $('#country_list').show();
//             }
//         })
//     })

// 	$("#country_list1").hide();
// 		 $(function() {
//         $('#funding_national').click(function(){
//             if($(this).is(':checked')){
//                 $('#country_list1').show();
//             }else{
//                 $('#country_list1').hide();
//             }
//         })
//     })

// 	// $("#country_list1").hide();
// 	  $(function() {
//         $('#funding_international').click(function(){
//             if($(this).is(':checked')){
//                 $('#country_list1').hide();
//             }else{
//                 $('#country_list1').show();
//             }
//         })
//     })


    // Checkbox
    $('#select-all').click(function(event) {
    if(this.checked) {
        // Iterate each checkbox
        $('.checked-skill').each(function() {
            this.checked = true;
        });
    } else {
        $('.checked-skill').each(function() {
            this.checked = false;
        });
    }
});



  </script>
