@extends('front.layouts.master')
@section('content')
<style>
    .invalid-feedback {
        color: red;
    }

    .fade {
        opacity: 1;
    }

    .submit-button {
        background: #f00;
        border: 1px solid #f00;
        padding: 6px 15px;
        border-radius: 3px;
        color: #fff;
        min-width: 112px;
        transition: all .3s ease-in-out;
        margin-left: 669px;
    }

   
</style>
<div class="breadcrumb-bg">
    <div class="container">
        <div class=" breadcrumb-div mb-0">
            <div>
                <h4>Add a Free Job</h4>
            </div>
            <div>
                <div class="ijobs_tittle_breadcrumb_wrapper">
                    <ul>
                        <li><a href="#">Home</a> <i class="fa fa-angle-right"></i></li>
                        <li>Add a Free Job</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="ijobs_first_sidebar_main_wrapper">
    <div class="container">
        <div class="row">
            <div class="col-lg-9 col-md-9 col-sm-12 col-xs-12">
                <div class="ijobs_listing_left_sidebar_wrapper">
                    @includeIf("errors.message")
                    <form method="post" enctype="multipart/form-data" action="{{ route('store-premium-job') }}" id="jobForm">
                        @csrf
                        <input type="hidden" name="rank" value="0">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="" class="form-label">Job Title<span class="text-danger">*</span></label>
                                    <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" placeholder="Enter Job Title" value="{{ old('title') }}">
                                    @error('title')
                                    <div class="invalid-feedback">{{$errors->first('title')}} </div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="" class="form-label">Name of the
                                        Organization <span class="text-danger">*</span></label>
                                    <input type="text" name="org_name" id="" class="form-control" required>
                                    @error('org_name')
                                    <div class="invalid-feedback">{{$errors->first('org_name')}} </div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="" class="form-label">
                                        Organization Logo </label>
                                    <input type="file" name="org_logo" accept="image/jpeg, image/png" data-max-file-size="100K" size="100" id="org_logo" class="form-control">
                                    <span id="org_id" style="color: red;"></span>
                                    @error('org_logo')
                                    <div class="invalid-feedback">{{$errors->first('org_logo')}} </div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <label for="" class="form-label">Job Description <span class="text-danger">*</span></label>
                                <textarea id="editor" class="form-control @error('description') is-invalid @enderror" name="description" rows="20" placeholder="Job Description" rows="4" id="editor">{{ old('description') }}</textarea>
                                @error('description')
                                <div class="invalid-feedback">{{$errors->first('description')}} </div>
                                @enderror
                                <small>Job Description should ideally start with the Project description and
                                    requirement followed by specific responsibilities, minimum qualification
                                    required etc. It is recommended to always include Compensation/ Band for
                                    better clarity.</small>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="" class="form-label">Skill Set <span class="text-danger">*</span></label>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <select name="skill_set[]" data-live-search="true" data-live-search-style="startsWith" id="skill_set" class="select-2 select2-search form-control @error('skill_set') is-invalid @enderror" multiple>
                                                @foreach($category as $categorydata)
                                                <option value="{{ $categorydata->id }}">{{ $categorydata->name }}</option>
                                                @endforeach
                                            </select>
                                            @error('skill_set')
                                            <div class="invalid-feedback">{{$errors->first('skill_set')}} </div>
                                            @enderror
                                        </div>
                                    </div>
                                    <!-- <small>(Select your skill set. You can use control-click (Windows) or
                              command-click (Mac) to select more than one)</small> -->
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="" class="form-label">Location:</label>
                                    <div class="row justify-content-around">
                                        <div class="col-md-5">
                                            <label for="" class="form-label">Country <span class="text-danger">*</span></label>
                                            <select class="form-control basic-select @error('country_id') is-invalid @enderror select2-search" data-live-search="true" data-live-search-style="startsWith" name="country_id" id="country">
                                                <option value="" selected="selected">Select Country</option>
                                                @foreach($country as $countrydata)
                                                <option value="{{ $countrydata->id }}">{{ $countrydata->name }}</option>
                                                @endforeach
                                            </select>
                                            @error('country_id')
                                            <div class="invalid-feedback">{{$errors->first('country_id')}} </div>
                                            @enderror
                                        </div>
                                        <div class="col-md-5">
                                            <label for="" class="form-label">City <span class="text-danger">*</span></label>
                                            <select class="form-control basic-select @error('state_id') is-invalid @enderror select2-search" data-live-search="true" data-live-search-style="startsWith" name="state_id" id="state">
                                                <option value="" selected="selected">Select State</option>
                                            </select>
                                            @error('state_id')
                                            <div class="invalid-feedback">{{$errors->first('state_id')}} </div>
                                            @enderror
                                        </div>
                                        <div class="col-md-2">
                                            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#add-city" style="margin-top: 2rem;">
                                                Add New City
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="" class="form-label">Experience <span class="text-danger">*</span></label>
                                    <select class="form-control basic-select @error('experiance_id') is-invalid @enderror select2-search" data-live-search="true" data-live-search-style="startsWith" name="experiance_id">
                                        <option value="" selected="selected">Select Experience</option>
                                        @foreach($experiances as $experiance)
                                        <option value="{{ $experiance->id }}">{{ $experiance->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('experiance_id')
                                    <div class="invalid-feedback">{{$errors->first('experiance_id')}} </div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="" class="form-label">Job Type </label>
                                    <select class="form-control basic-select @error('job_type') is-invalid @enderror" name="job_type">
                                        <option value="National" selected="selected">National</option>
                                        <option value="InterNational">International</option>
                                    </select>
                                    @error('job_type')
                                    <div class="invalid-feedback">{{$errors->first('job_type')}} </div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="" class="form-label">Email <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control @error('email_for_cv') is-invalid @enderror" name="email_for_cv" value="{{ old('email_for_cv') }}">
                                    @error('email_for_cv')
                                    <div class="invalid-feedback">{{$errors->first('email_for_cv')}} </div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="" class="form-label">Submission Link </label>
                                    <input type="text" class="form-control @error('url_for_cv') is-invalid @enderror" name="url_for_cv" value="{{ old('url_for_cv') }}">
                                    @error('url_for_cv')
                                    <div class="invalid-feedback">{{$errors->first('url_for_cv')}} </div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="" class="form-label">Closing Date for Applications <span class="text-danger">*</span></label>
                                    <input type="text" autocomplete="off" placeholder="dd/mm/yyyy" name="closing_date" class="form-control @error('closing_date') is-invalid @enderror datepicker input-sm" onkeydown="return false" value="{{old('closing_date')}}">
                                    @error('closing_date')
                                    <div class="invalid-feedback">{{$errors->first('closing_date')}} </div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="g-recaptcha col-md-12" data-sitekey="{{ env('google_site_key') }}">
                            </div>
                        </div>
                        <input type="submit" value="Submit" class="submit-button" style="margin-left: 86%;">

                </div>
                <!-- /.card-body -->
                <!-- /.card -->
                <!-- Modal for City -->
                <div class="modal fade" id="add-city" tabindex="-1" role="dialog" aria-labelledby="city-modal" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="city-modal">Add New City</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                </button>
                            </div>
                            <form method="post" action="" enctype="multipart/form-data" id="addcity1">
                                @csrf
                                <div class="modal-body">
                                    <div class="row">
                                        <!--<div class="col-md-12">
            <div class="form-group">
            <label for="" class="form-label">Select Country </label>
            <select name="c_id" id="c_id" class="form-control" required>
            <option value="">-Select Country-</option>
            @foreach($country as $countrydata)
            <option value="{{ $countrydata->id }}">{{ $countrydata->name }}</option>
            @endforeach
            </select>
            </div>
            </div> -->
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="" class="form-label">
                                                    City Name </label>
                                                <input type="text" name="state_name" id="state_name" class="form-control" required>
                                            </div>
                                        </div>
                                    </div>
                            </form>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            <button type="submit" id="addcity" class="btn btn-primary" data-dismiss="modal">Save</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">
            <div class="ijobs_first_right_sidebar_main_wrapper">
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="ijobs_add_resume_wrapper">
                            <div class="ijobs_add_resume_img_overlay"></div>
                            <div class="ijobs_add_resume_cont">
                                <img src="https://indevjobs.org/public/assets/images/header/logo.png" alt="logo">
                                <h4>Write for Indevjobs and Get global outreach</h4>
                                <ul>
                                    <li><a href="mailto:editor@indevjobs.org"><i class="fa fa-envelope"></i> editor@indevjobs.org</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <?php /* ?>  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <a href="#" class="mt-30 btn btn-side">Job Seekers Sign Up</a>
                  </div><?php */ ?>
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="ijobs_rightside_career_wrapper mt-30">
                            <div class="ijobs_rightside_career_heading">
                                <h4>On Facebook</h4>
                            </div>
                            <div class="ijobs_rightside_career_main_content ">
                                <div class="fb-page" data-href="https://www.facebook.com/indevjobs.org/" data-tabs="timeline" data-width="" data-height="" data-small-header="true" data-adapt-container-width="true" data-hide-cover="true" data-show-facepile="false"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
<script src="{{ asset('assets/admin/plugins/ckeditor/ckeditor.js')}}"></script>
<script>
    $(function() {
        $('#custom_skilled').click(function() {
            if ($(this).is(':checked')) {
                $('#customField').show().prop('required', true);
                $('#custom_id').show();
                $('#modal_add_id').show();
                $('#jobseekerId').hide();
                $('#jobseekerId').prop('required', false);
                $('#custom_id').prop('required', true);

            }
        })
    });
</script>
<script>
    // Replace the <textarea id="editor"> with a CKEditor 4
    // instance, using default configuration.
    CKEDITOR.replace('editor');
</script>
<script>
    ClassicEditor
        .create(document.querySelector('#editor'))
        .then(editor => {
            console.log(editor);

        })
        .catch(error => {
            console.error(error);
        });
</script>
<script>
    $(document).ready(function() {
        $("#country").change(function() {
            var country_id = $(this).val();
            $.ajax({
                url: "{{ route('getCountryStateList') }}",
                method: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    id: country_id
                },
                success: function(response) {

                    $('#state').html(response);
                }
            });
        });
    });
</script>
<script src="{{ asset('assets/js/jquery.validate.min.js')}}"></script>
<script>
    $.validator.addMethod("specialChars", function(value, element) {
        var regex = new RegExp("^[a-zA-Z ]+$");
        var key = value;

        if (!regex.test(key)) {
            return false;
        }
        return true;
    }, "please use only alphanumeric or alphabetic characters");
    $("#jobForm").validate({
        rules: {

            title: "required",
            org_name: "required",
            //org_logo: "required",
            editor: "required",
            skill_set: "required",
            country_id: "required",
            //state_id: "required",
            job_type: "required",
            email_for_cv: "required",
            closing_date: "required",
            experiance_id: "required",
            email: {
                required: true,
                email: true
            },
            //org_logo: {
            //	required: false,
            //	 extension: "jpg | jpeg | png",
            //	 filesize : 100,
            //	accept:"image/jpeg,image/png"
            //},
        },
        messages: {
            title: "Please enter job title.",
            org_name: "Please enter name of the organization.",
            //org_logo:"please select organization logo.",
            email_for_cv: "Please enter a valid email id.",
            country_id: "Please select your country.",
            //state_id: "Please select your state.",
            experiance_id: "Please select experience",
            closing_date: "Please select closing date",
            pic: {
                required: 'This field is required',
                extension: "Please Select a valid extention",
                filesize: 'max size must be equal to or less than 100 kb'
            },

        }

    })
    $('#org_logo').change(
        function() {
            var fileExtension = ['png', 'jpg', 'jpeg'];
            if ($.inArray($(this).val().split('.').pop().toLowerCase(), fileExtension) == -1) {
                var message = "Only image format is allowed."
                $('#org_id').html(message)
                //alert("Only image format is allowed.");
                this.value = ''; // Clean field
                return false;
            }
        });
</script>
<script>
    $(document).ready(function() {
        var yearend = new Date().getFullYear();
        // var yearstart = yearend - 18;
        //var newstart = yearstart - 80;
        $('.datepicker').datepicker({
            changeMonth: true,
            changeYear: true,
            dateFormat: 'dd-mm-yy',
            //yearRange: newstart+":"+yearstart,
            //maxDate: '-18y',
            autoclose: true,
        });
    });
</script>
<script>
    $('#addcity').on('click', function() {
        var state_name = $('#state_name').val();
        var country = $('#country').val();
        if (state_name != "" && country != "") {
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "{{ url('/addstate') }}",
                type: "post",
                data: {
                    country: country,
                    state_name: state_name,
                    _token: '{{ csrf_token() }}'
                },
                success: function(res) {
                    //console.log(res);
                    $("#state").append('<option value="' + res + '">' + state_name + '</option>')
                }
            })
        } else {
            alert('All fields are required.');
        }


    });
</script>
@endsection