@extends('layouts.admin')
@section('content')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-10">
          <h1>Add New Funding </h1>
        </div>
      </div>
    </div><!-- /.container-fluid -->
  </section>

  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-10 offset-md-1">
          <div class="card">
            <!-- <h5 class="m-2">Enter Job Details</h5> -->
            <!-- /.card-header -->
            <div class="card-body">

              @includeIf("errors.message")
              <form method="post" enctype="multipart/form-data" action="{{ route('funding.store') }}" id="jobForm">
                @csrf
                <div class="row">
                  <div class="col-md-12">
                    <div class="form-group">
                      <label for="" class="form-label">Funding Title <span class="text-danger">*</span></label>
                      <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" placeholder="Enter Funding Title" value="{{ old('title') }}">
                      @error('title')
                      <div class="invalid-feedback">{{$errors->first('title')}} </div>
                      @enderror
                    </div>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-9">
                    <div class="form-group">
                      <label for="" class="form-label">Agency Name <span class="text-danger">*</span></label>

                      <select value="{{old('agency_id')}}" name="agency_id" id="" data-live-search="true" data-live-search-style="startsWith" class="select-picker form-control  @error('agency_id') is-invalid @enderror select2-search">
                        <option value="">-Select Agency-</option>
                        @foreach($agency as $organizationdata)
                        <option value="{{ $organizationdata->id }}" {{ old('agency_id') == $organizationdata->id ? 'selected' : '' }}>
                          {{ $organizationdata->name }}
                        </option>
                        @endforeach
                      </select>
                      @error('agency_id')
                      <div class="invalid-feedback">{{$errors->first('agency_id')}} </div>
                      @enderror
                    </div>
                  </div>

                  <div class="col-md-3">
                    <div class="form-group">
                      <button type="button" class="btn btn-primary btn-block" data-toggle="modal" data-target="#add-org" style="margin-top: 2rem;">
                        Add New Agency
                      </button>
                    </div>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-12">
                    <label for="" class="form-label">Funding Description <span class="text-danger">*</span></label>
                    <textarea id="editor" class="form-control @error('description') is-invalid @enderror" name="description" rows="20" placeholder="Funding Description" rows="4">{{ old('description') }}</textarea>
                    @error('description')
                    <div class="invalid-feedback">{{$errors->first('description')}} </div>
                    @enderror

                    <small class="mb-2">Funding Description should ideally start with the Project description and
                      requirement followed by specific responsibilities, minimum qualification
                      required etc. It is recommended to always include Compensation/ Band for
                      Better Clarity.</small>
                  </div>
                </div>

                <div class="row mt-2">
                  <!-- <div class="col-md-12"> -->
                  <!-- <div class="form-group"> -->
                  <!-- <div class="row"> -->
                  <div class="col-md-6">
                    <label for="" class="form-label">Relevant Country <span class="text-danger">*</span></label>

                    <select class="form-control basic-select @error('country_id') is-invalid @enderror select2-search" name="country_id" data-live-search="true" data-live-search-style="startsWith" id="country_id">
                      <option value="">Select Country</option>
                      @foreach($country as $countrydata)
                      <option value="{{ $countrydata->id }}" {{ in_array($countrydata->id, (array)old('country_id', [])) ? 'selected' : '' }}>
                        {{ $countrydata->name }}
                      </option>
                      @endforeach
                    </select>

                    @error('country_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>

                  <div class="col-md-6">
                    <label for="" class="form-label">Relevant State/ Province<span class="text-danger">*</span></label>
                    <select class="form-control basic-select @error('state_id') is-invalid @enderror select2-search" name="state_id" data-live-search="true" data-live-search-style="startsWith" id="state_id">
                      <option value="" selected disabled>Select State/ Province</option>
                    </select>
                    <!-- Add a hidden input field to store the selected state value -->
                    <input type="hidden" name="selected_state" id="selected_state" value="{{ old('state_id') }}">

                    @error('state_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                  <!-- <div class="col-md-6">
                                        <label for="" class="form-label">Relevent Country </label>
                                        <select class="form-control basic-select @error('country_id') is-invalid @enderror select2-search" data-live-search="true" placeholder="Select a Country" data-live-search-style="startsWith" name="country_id[]" id="countryarr" multiple>

                                            @foreach($country as $countrydata)
                                            <option value="{{ $countrydata->id }}">{{ $countrydata->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('country_id')
                                        <div class="invalid-feedback">{{$errors->first('country_id')}} </div>
                                        @enderror
                                    </div> -->


                  <!-- </div> -->
                  <!-- <div class="row"> -->



                  <div class="col-md-6">
                    <label for="" class="form-label">Free/ Paid <span class="text-danger">*</span></label>
                    <select class="form-control" name="is_paid">
                      <option value="0" {{ old('is_paid') == '0' ? 'selected' : '' }}>Free</option>
                      <option value="1" {{ old('is_paid') == '1' ? 'selected' : '' }}>Paid</option>
                    </select>
                    @error('is_paid')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>




                  <!-- </div> -->
                  <!-- </div> -->
                  <!-- </div> -->
                </div>
                <div class="row mt-2">
                  <input type="hidden" name="theme_id" value="1">
                  <input type="hidden" name="skill_set[]" value="1">
                  <input type="hidden" name="sector[]" value="1">

                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="" class="form-label"> Type of work <span class="text-danger">*</span></label>
                      <select class="form-control basic-select @error('work_id') is-invalid @enderror" name="work_id">
                        <option value="" selected disabled {{ old('work_id') === '' ? 'selected' : '' }}>Select Type of work</option>
                        @foreach($work as $experience)
                        <option value="{{ $experience->id }}" {{ old('work_id') == $experience->id ? 'selected' : '' }}>
                          {{ $experience->name }}
                        </option>
                        @endforeach
                      </select>
                      @error('work_id')
                      <div class="invalid-feedback">{{ $message }}</div>
                      @enderror
                    </div>
                  </div>

                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="" class="form-label">Last Date <span class="text-danger">*</span></label>
                      <input type="date" name="closing_date" class="form-control  @error('closing_date') is-invalid @enderror" value="{{ old('closing_date') }}">
                      @error('closing_date')
                      <div class="invalid-feedback">{{$errors->first('closing_date')}} </div>
                      @enderror
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="" class="form-label"> Tender Source <span class="text-danger">*</span></label>
                      <select class="form-control basic-select @error('tender_source_id') is-invalid @enderror" name="tender_source_id">
                        <option value="" selected disabled>Select Type of work</option>
                        @foreach($tender_source as $experiance)
                        <option value="{{ $experiance->tender_source_id }}" {{old('tender_source_id') == $experiance->tender_source_id ? 'selected' : ''}}>{{ $experiance->tender_source_name }}</option>
                        @endforeach
                      </select>
                      @error('tender_source_id')
                      <div class="invalid-feedback">{{$errors->first('tender_source_id')}} </div>
                      @enderror
                    </div>
                  </div>
                  <div class="col-md-6 text-right mt-4">
                    <div class="form-group">
                      <input type="submit" value="Submit" class="btn btn-primary" style="margin-top: 10px">
                    </div>
                  </div>

                  <div class="modal fade" id="add-org" tabindex="-1" role="dialog" aria-labelledby="org-modal" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                      <div class="modal-content">
                        <div class="modal-header">
                          <h5 class="modal-title" id="org-modal">Add New Agency</h5>
                          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                          </button>
                        </div>
                        <div class="modal-body">

                          <div class="row">
                            <div class="col-md-12">
                              <div class="form-group">
                                <label for="" class="form-label">Name of the
                                  Agency</label>
                                <input type="text" name="org_name" id="" class="form-control">
                              </div>
                            </div>
                            <div class="col-md-12">
                              <div class="form-group">
                                <label for="" class="form-label">
                                  Agency Logo</label>
                                <input type="file" name="org_logo" id="" class="form-control">
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="modal-footer">
                          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                          <button type="button" class="btn btn-primary" data-dismiss="modal">Save</button>
                        </div>
                      </div>
                    </div>
                  </div>
              </form>
            </div>
          </div>


          <!-- /.card-body -->
          <!-- /.card -->

          <!-- Modal for organization -->


        </div>
      </div>
    </div>
  </section>
</div>

<script>
  $(document).ready(function() {

    var oldState = "{{ old('state_id') }}";

    function loadStates(country_id) {
      $.ajax({
        url: "{{ route('getCountryStatedate') }}",
        method: "POST",
        data: {
          _token: "{{ csrf_token() }}",
          country_id: country_id,
          ssstate: oldState
        },
        success: function(response) {
          $('#state_id').html(response);

          if (oldState) {
            $('#state_id').val(oldState);
          }
        }
      });
    }

    var selectedCountry = $('#country_id').val();
    if (selectedCountry !== '') {
      loadStates(selectedCountry);
    }

    $("#country_id").change(function() {
      var country_id = $(this).val();
      loadStates(country_id);
    });
  });
</script>

@endsection