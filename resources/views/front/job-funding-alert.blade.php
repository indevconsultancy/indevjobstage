<fieldset id='job_field'>
<h4 class="mb-2" id="job_second">Set your Preference for Job Alert</h4> 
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
                                <input type="checkbox" class="checked-radio" name="skill_set[]" id="skill_set" value="{{ $categorydata->id }}">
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
    
     
     <button id="b1" class="btn btn-primary next action-button" type="button">Next</button>
     <button id="c1" class="btn btn-secondary previous action-button" type="button">Previous</button>
    
</fieldset>
<fieldset id="funding_field">
    <h4 id="not_needed" class="mb-2">Funding Alert</h4>
    <div class="row">
        <div class="col-md-12">
            <div id="funding_alert_submain" class="row">
            {{-- <div class="col-md-12">
            
            <div class="want-job-alert">
                <div class="form-group">
                    <label for="" class="form-label">Category <span class="text-danger">*</span></label>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="d-flex">
                            <input type="checkbox" name="funding_type[]" id="funding_national" value="National" ><span class="job-alert-check-box mr-15">National</span><br>
                        
                        <input type="checkbox" name="funding_type[]" id="funding_international" value="InterNational"><span class="job-alert-check-box">InterNational</span></div>
                         @error('funding_type')
                            <div class="invalid-feedback">{{$errors->first('funding_type')}} </div>
                        @enderror  
                            </div>
                        </div>
                    </div>
                </div>
            </div> --}}
    <div class="col-md-12" id="country_list1">
           <div class="row">
            <div class="want-job-alert">
                <div class="col-md-6">
                    <label for="" class="form-label">Country <span class="text-danger">*</span></label>
                      <select class="form-control basic-select @error('country_id_job') is-invalid @enderror select2-search" data-live-search="true" data-live-search-style="startsWith" name="country_id_funding" id="country_fun" required>
                            <option value="" selected="selected">Select Country</option>
                            @foreach($country as $countrydata)
                            <option value="{{ $countrydata->id }}">{{ $countrydata->name }}</option>
                           @endforeach
                          </select>
                          @error('country_id_funding')
                            <div class="invalid-feedback">{{$errors->first('country_id_funding')}} </div>
                        @enderror  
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
                    <input type="radio" name="funding_type" id="national_job" value="InterNational" >
                    <span class="job-alert-check-box mr-15">Yes</span>
                <br>

                <input type="radio" name="funding_type" id="international_job" value="National">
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
                    <label for="" class="form-label">Work Area</label>
                    <div class="row">
                        <div class="col-md-6">
                            <label class="input-checkbox">
                                <input type="checkbox" class="checked-radio" name="select-all-fun" id="select-all-fun" /><span class="checkmark"></span>Select All
                            </label>
                        </div>
                      @foreach($work as $categorydata)
                        <div class="col-md-3">
                            <label class="input-checkbox">
                                <input type="checkbox" class="checked-radio checked-work" name="work_area[]" id="work_area" value="{{ $categorydata->id }}">
                                <span class="checkmark"></span> {{ $categorydata->name }}
                            </label>
                        </div>
                        @endforeach
                          @error('work_area')
                            <div class="invalid-feedback">{{$errors->first('work_area')}} </div>
                          @enderror            
                    </div>
                </div>
            </div>
       </div>
            </div>

            <div id="">
                <div class="col-md-8" >
                        <input type="checkbox" name="" id="myCheck"><span class="job-alert-check-box" required>I agree to receive funding and job alerts from Indevjobs.</span>
                    </div>
                    <div class="col-md-4 text-right">
                        
                        <input type="submit" value="Submit" class="btn btn-primary btn-outline mt-2">
                    </div>
                </div>
    </div>
</div>
<button class="btn btn-secondary previous action-button" type="button">Previous</button>    
</fieldset>

<script>
    // $("#country_list").hide();
	//  $(function() {
    //     $('#national_job').click(function(){
    //         if($(this).is(':checked')){
    //             $('#country_list').show();
    //         }else{
    //             $('#country').prop('selectedIndex',0);
    //             $('#country_list').hide();
    //         }
    //     })
    // })


    // $(function() {
    //     $('#international_job').click(function(){
    //         if($(this).is(':checked')){
    //             $('#country_list').hide();
    //         }else if($('#national_job').is(':checked')){
    //             $('#country_list').show();
    //         }
    //     })
    // })
	



	// $("#country_list1").hide();
	// 	 $(function() {
    //     $('#funding_national').click(function(){
    //         if($(this).is(':checked')){
    //             $('#country_list1').show();
    //         }else{
    //             $('#country_fun').prop('selectedIndex',0);
    //             $('#country_list1').hide();
    //         }
    //     })
    // })
	

	//   $(function() {
    //     $('#funding_international').click(function(){
    //         if($(this).is(':checked')){
    //             $('#country_list1').hide();
    //         }else if($('#funding_national').is(':checked')){
    //             $('#country_list1').show();
    //         }
    //     })
    // })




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


$('#select-all-fun').click(function(event) {
    if(this.checked) {
        // Iterate each checkbox
        $('.checked-work').each(function() {
            this.checked = true;
        });
    } else {
        $('.checked-work').each(function() {
            this.checked = false;
        });
    }
});
</script>