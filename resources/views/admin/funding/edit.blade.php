@extends('layouts.admin')
@section('content')


<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-10">
          <h1>Edit Funding</h1>
        </div>
      </div>
    </div><!-- /.container-fluid -->
  </section>
  @php
  $catarr = array();
  foreach ($funding->CountryFunding as $key => $value) {
  $catarr[] = $value->country_id;
  }

  $categoryarr = array();
  foreach ($funding->CategoryFunding as $key => $value) {
  $categoryarr[] = $value->category_id;
  }

  $sectorarr = array();
  foreach ($funding->FundingSector as $key => $value) {
  $sectorarr[] = $value->sector_id;
  }

  $statearr = array();
  foreach ($funding->FundingState as $key => $value) {
   $statearr[] = $value->state_id;
  }
  @endphp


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
              <form method="post" enctype="multipart/form-data" action="{{ route('funding.update',$funding->id) }}" id="jobForm">
                @csrf
                @method('PUT')
                <div class="row">
                  <div class="col-md-12">
                    <div class="form-group">
                      <label for="" class="form-label">Funding Title <span class="text-danger">*</span></label>
                      <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" placeholder="Enter Funding Title" value="{{ old('title',$funding->title) }}">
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

                      <select name="agency_id" id="" data-live-search="true" data-live-search-style="startsWith" class="select-picker form-control  @error('agency_id') is-invalid @enderror select2-search">
                        <option value="">-Select Agency-</option>
                        @foreach($agency as $organizationdata)
                        <option value="{{ $organizationdata->id }}" @if( $funding->Agency->id == $organizationdata->id) selected @endif>{{ $organizationdata->name }}</option>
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
                    <label for="" class="form-label">Funding Description </label>
                    <textarea id="editor" class="form-control @error('description') is-invalid @enderror" name="description" rows="20" placeholder="Funding Description" rows="4" id="editor">{{ old('description',$funding->description) }}</textarea>
                    @error('description')
                    <div class="invalid-feedback">{{$errors->first('description')}} </div>
                    @enderror

                    <small>Funding Description should ideally start with the Project description and
                      requirement followed by specific responsibilities, minimum qualification
                      required etc. It is recommended to always include Compensation/ Band for
                      Better Clarity.</small>
                  </div>
                </div>

                <div class="row">
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="" class="form-label">Relevent Country </label>
                      <!-- <div class="row"> -->
                      <!-- <div class="col-md-12"> -->

                      <select class="form-control basic-select @error('country_id') is-invalid @enderror select2-search" data-live-search="true" data-live-search-style="startsWith" name="country_id[]" id="country_id">

                        @foreach($country as $countrydata)
                        <option value="{{ $countrydata->id }}" @if(in_array($countrydata->id,$catarr)) selected @endif>{{ $countrydata->name }}</option>
                        @endforeach
                      </select>
                      @error('country_id')
                      <div class="invalid-feedback">{{$errors->first('country_id')}} </div>
                      @enderror
                      <!-- </div> -->

                      <!-- </div> -->

                    </div>
                  </div>
                  <div class="col-md-6">
                    <label for="" class="form-label">Relevant State/ Province<span class="text-danger">*</span></label>
                    <select class="form-control basic-select @error('state_id') is-invalid @enderror select2-search" name="state_id" data-live-search="true" data-live-search-style="startsWith" id="state_id">
                      <option value="" selected disabled>Select State/ Province</option>
                      @foreach($state as $statedata)
                      <option value="{{ $statedata->id }}" @if(in_array($statedata->id, $statearr)) selected @endif>{{ $statedata->name }}</option>
                      @endforeach
                    </select>
                    @error('state_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                  <input type="hidden" name="theme_id" value="1">
                  <input type="hidden" name="skill_set[]" value="1">
                  <input type="hidden" name="sector[]" value="1">
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="" class="form-label"> Type of work </label>
                      <select class="form-control basic-select @error('work_id') is-invalid @enderror" name="work_id">
                        <option value="">Select Type of work</option>
                        @foreach($work as $experiance)
                        <option value="{{ $experiance->id }}" @if( $funding->work_id == $experiance->id) selected @endif>{{ $experiance->name }}</option>
                        @endforeach
                      </select>
                      @error('work_id')
                      <div class="invalid-feedback">{{$errors->first('work_id')}} </div>
                      @enderror
                    </div>
                  </div>
                </div>
                <div class="row">
                  @php
                  $cdate = $funding->closing_date;
                  $cdate = date('Y-m-d', strtotime($cdate));
                  @endphp
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="" class="form-label">Last Date</label>
                      <input type="date" name="closing_date" class="form-control  @error('closing_date') is-invalid @enderror" value="{{ old('closing_date',$cdate) }}">
                      @error('closing_date')
                      <div class="invalid-feedback">{{$errors->first('closing_date')}} </div>
                      @enderror
                    </div>

                  </div>
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="" class="form-label"> Tender Source </label>
                      <select class="form-control basic-select @error('tender_source_id') is-invalid @enderror" name="tender_source_id">
                        <option value="" selected="selected">Select Type of work</option>
                        @foreach($tender_source as $tender_sources)
                        <option value="{{ $tender_sources->tender_source_id }}" @if( $funding->tender_source_id == $tender_sources->tender_source_id) selected @endif>{{ $tender_sources->tender_source_name }}</option>
                        @endforeach
                      </select>
                      @error('tender_source_id')
                      <div class="invalid-feedback">{{$errors->first('tender_source_id')}} </div>
                      @enderror
                    </div>
                  </div>
                </div>
                <div class="col-md-12 text-right">
                  <input type="submit" value="Submit" class="btn btn-primary">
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

          </div>
        </div>
      </div>
  </section>
</div>

<script>
  $(document).ready(function() {
    function loadStates(country_id) {
      $.ajax({
        url: "{{ route('getCountryStatedate') }}",
        method: "POST",
        data: {
          _token: "{{ csrf_token() }}",
          country_id: country_id
        },
        success: function(response) {
          $('#state_id').html(response);
        }
      });
    }

    $("#country_id").change(function() {
      var country_id = $(this).val();
      loadStates(country_id); // Pass the state_ids array
    });
  });
</script>


<!-- <script>
  $(document).ready(function() {
    function loadStates(country_id) {
      $.ajax({
        url: "{{ route('getCountryStatedate') }}",
        method: "POST",
        data: {
          _token: "{{ csrf_token() }}",
          id: country_id
        },
        success: function(response) {
          $('#state_id').html(response);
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
</script> -->

@endsection