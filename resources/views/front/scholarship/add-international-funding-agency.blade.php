@extends('front.layouts.master')
@section('content')
<style>

  .invalid-feedback {
    color: red;
  }

  .fade {
    opacity: 1;
  }
  .select2-container--default .select2-selection--multiple .select2-selection__choice {
    background-color: #5897fb;
    border: 1px solid #222e4d;
    border-radius: 4px;
    display: inline-block;
    margin-left: 5px;
    padding: 0;
    color: #fff;
}
</style>
<div class="breadcrumb-bg">
  <div class="container">
    <div class=" breadcrumb-div mb-0">
      <div>
        <h4>Scholarship International Department Study</h4>
      </div>
      <div>
        <div class="ijobs_tittle_breadcrumb_wrapper">
          <ul>
            <li><a href="index.php">Home</a> <i class="fa fa-angle-right"></i></li>
            <li>Scholarship International Department Study</li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</div>
  <div class="ijobs_filter-box">
                    <div class="text-left">

                        <form method="post" action="{{route('seeker-scholarship')}}" enctype="multipart/form-data" id="scform">
                            @csrf
                            <input type="hidden" name="password" value="">
                	        <input type="hidden" name="user_type" value="">
                            <div class="col-lg-12">
                                <div class="indev col-lg-8" style="margin-left: 15%;">
                                    <div class="form-group">
                                        <label class="col-form-label">Name of the Scholarship<span class="form-required text-danger" title="This field is required.">*</span>
                                        </label>
                                        <input type="text" class="form-control"  name="scholarship_name">

                                    </div>
                                </div>
							<div class="indev col-lg-8" style="margin-left: 15%;">
                                    <div class="form-group">
                                        <label for="" class="form-label">Supported by <span class="text-danger">*</span></label>
                                        <select multiple="multiple" name="sponsor_name[]" id="sponsor_name" class="multiple-select-select2 form-control" data-live-search="true">
                                            <option value="">-Select Scholarship-</option>
                                            @foreach ($sponsor_name as $spnser)
                                            <option value="{{$spnser->sponsor_id}}" 
                                                @if($spnser->sponsor_id == request()->get('sponsor_name'))          
                                                selected 
                                                @endif >{{$spnser->sponsor_name}}</option>
                                            @endforeach
                                        </select>
										</select>
										
                                    </div>
                                </div>
							<div class="indev col-lg-8" style="margin-left: 15%;">
                                    <div class="form-group">
                                        <label for="" class="form-label">Country (ies)<span class="text-danger">*</span></label>
                                        <select multiple="multiple" name="country_id[]" id="country" class="multiple-select-select2 form-control" data-live-search="true">
                                            <option value="">-Select Country-</option>
                                            @foreach ($country as $count)
                                            <option value="{{$count->id}}" 
                                                @if($count->id == request()->get('country'))          
                                                selected 
                                                @endif >{{$count->name}}</option>
                                            @endforeach
                                        </select>
										
										
                                    </div>
                                </div>
							<div class="indev col-lg-8" style="margin-left: 15%;">
                                    <div class="form-group">
                                        <label for="" class="form-label">Qualification(s)<span class="text-danger">*</span></label>
                                        <select multiple="multiple" name="course[]" id="qualification_id" class="multiple-select-select2 form-control" data-live-search="true">
                                            <option value="">-Select subjects-</option>
                                           @foreach ($course as $cour)
                                            <option value="{{$cour->qualification_id}}" 
                                                @if($cour->qualification_id == request()->get('course'))          
                                                selected 
                                                @endif >{{$cour->qualification_name}}</option>
                                            @endforeach
                                        </select>
										</select>
										
                                    </div>
                                </div>
								<div class="indev col-lg-8" style="margin-left: 15%;">
                                    <div class="form-group">
                                        <label for="" class="form-label">Subject(s)<span class="text-danger">*</span></label>
                                        <select multiple="multiple" name="subject_name[]" id="subject_name" class="multiple-select-select2 form-control" data-live-search="true">
                                            <option value="">-Select subjects-</option>
                                           @foreach ($subject_name as $sub)
                                            <option value="{{$sub->subject_id}}" 
                                                @if($sub->subject_id == request()->get('subject_name'))          
                                                selected 
                                                @endif >{{$sub->subject_name}}</option>
                                            @endforeach
                                        </select>
										</select>
										
                                    </div>
                                </div>
                                <div class="indev col-lg-8" style="margin-left: 15%;">
                                    <div class="form-group">
                                        <label class="col-form-label">Duration<span class="form-required text-danger" title="This field is required.">*</span>
                                        </label>
                                        <input type="number" name="duration" id="duration" class="form-control">
                                    </div>
                                </div>
								 <div class="indev col-lg-8" style="margin-left: 15%;">
                                    <div class="form-group">
                                        <label for="" class="form-label">Duration Category <span class="text-danger">*</span></label>
                                        <select name="duration_category" id="duration_category" class="form-control">
                                            <option value="">-Select Category-</option>
                                             @foreach ($duration_category as $sub)
                                            <option value="{{$sub->duration_category_id}}" 
                                                @if($sub->duration_category_id == request()->get('duration_category'))          
                                                selected 
                                                @endif >{{$sub->duration_category_name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
								 <div class="indev col-lg-8" style="margin-left: 15%;">
                                    <div class="form-group">
										<label class="col-form-label">Amount<span class="form-required text-danger" title="This field is required.">*</span>
										</label>
                                        <input type="text" class="form-control"  name="amount">
                                        
                                    </div>
                                </div>
								 <div class="indev col-lg-8" style="margin-left: 15%;">
                                    <div class="form-group">
										<label class="col-form-label">Eligibility<span class="form-required text-danger" title="This field is required.">*</span>
										</label>
										<textarea name="eligibility" id="" required class="form-control rows="2"></textarea>
                                    </div>
                                </div>
								 <div class="indev col-lg-8" style="margin-left: 15%;">
                                    <div class="form-group">
										<label class="col-form-label">Description<span class="form-required text-danger" title="This field is required.">*</span>
										</label>
										<textarea name="descripation" id="" required class="form-control rows="2"></textarea>
                                    </div>
                                </div>
								<div class="indev col-lg-8" style="margin-left: 15%;">
                                    <div class="form-group">
										<label class="col-form-label">Source URL
										</label>
                                        <input type="text" class="form-control"  name="sourceurl">
                                        
                                    </div>
                                </div>
                                <!-- <div class="col-lg-8" style="margin-left: 15%;"> -->
						<div class="indev col-lg-8" style="margin-left: 15%;">
                                    <div class="form-group">
                                        <label for="" class="form-label">Content Creator</label>
                                        <select name="responsible_id" id="responsible_name" class="form-control">
                                            <option value="">-Select Content Creator-</option>
											 @foreach ($responsible_name as $res)
                                            <option value="{{$res->responsible_id}}" 
                                                @if($res->responsible_id == request()->get('responsible_name'))          
                                                selected 
                                                @endif >{{$res->responsible_name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            
                                <div class="indev col-md-10 text-right" >
                                    <div class="form-group has-feedback">
                                        <button type="submit" name="submit" class="btn btn-primary btn-flat">Submit</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

@endsection