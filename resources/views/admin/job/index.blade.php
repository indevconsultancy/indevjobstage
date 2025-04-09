@extends('layouts.admin')
@section('content')
<style>
  /* Center the buttons */
  .swal-footer {
    display: flex;
    justify-content: center;
  }

  /* Adjust button spacing */
  .swal-button {
    margin: 5px;
  }

  .swal-text {
    font-size: 1.0rem !important;
    font-family: Georgia, serif;
  }

  .swal-title {
    font-size: 1.6rem !important;
  }
</style>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-10">

          @includeIf("errors.message")
          <h1>Job Listing</h1>
        </div>
        <div class="col-sm-2">
          <a href="{{ route('jobs.create') }}" class="btn btn-block btn-primary">Add New</a>
        </div>
      </div>
    </div><!-- /.container-fluid -->
  </section>


  <!-- Filter Start -->
  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-12">
          <div class="card">

            <div class="card-body">
              <div class="row">
                <div class="col-md-12">
                  <form action="{{route('jobs.index')}}" method="GET">
                    <div class="row">
                      <div class="col-md-3">
                        <select class="form-control basic-select @error('country_id') is-invalid @enderror select2-search" data-live-search="true" data-live-search-style="startsWith" name="country" id="country">
                          <option value="" selected="selected">Select Country</option>
                          @foreach($countries as $countrydata)
                          <option value="{{ $countrydata->id }}" @if(request('country')==$countrydata->id) selected @endif>{{ $countrydata->name }}</option>
                          @endforeach
                        </select>
                      </div>

                      <div class="col-md-3">
                        <select class="form-control basic-select @error('state_id') is-invalid @enderror select2-search" data-live-search="true" data-live-search-style="startsWith" name="state_id" id="state">
                          <option value="" selected="selected">Select City</option>
                        </select>
                        <input type="hidden" name="selected_state" id="selected_state" value="{{ request('state_id') }}">
                        @error('state_id')
                        <div class="invalid-feedback">{{$errors->first('state_id')}} </div>
                        @enderror
                      </div>
                      <div class="col-md-2">
                        <select name="jobtype" class="form-control">
                          <option value="">Select Paid/Free</option>
                          <option value="1" {{ request('jobtype') == '1' ? 'selected' : '' }}>Paid</option>
                          <option value="2" {{ request('jobtype') == '2' ? 'selected' : '' }}>Free</option>
                        </select>
                      </div>
                      <div class="col-md-2">
                        <input type="submit" value="Search" class="btn btn-primary form-control">
                      </div>
                      <div class="col-md-2">
                        <a href="https://indevjobs.org/admin/jobs" class="btn btn-warning form-control">Reset</a>
                      </div>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- Filter End -->


    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-12">
            <div class="card">

              <!-- /.card-header -->
              <div class="card-body">

                <div class="table-responsive">
                  <table class="table table-bordered">
                    <thead>
                      <tr>

                        <th>Job Title</th>
                        <th>Organization Name</th>
                        <th class="text-center">Country</th>
                        <th class="text-center">City</th>

                        <th class="text-center">Closing Date</th>

                        <th class="text-center">Free/Paid</th>

                        <th class="text-center">Status</th>
                        <th class="text-center" style="width: 12%;">Action</th>
                      </tr>
                    </thead>
                    <tbody>

                      @forelse($jobs as $key => $job)
                      <tr>

                        <td>{{ $job->title }}</td>
                        <td>{{ $job->Organization->name }}</td>
                        @php
                        $country_ids = explode(',', $job->country_id);
                        $state_ids = explode(',', $job->state_id);

                        $country_names = \App\Models\Country::whereIn('id', $country_ids)->pluck('name')->toArray();
                        $state_names = \App\Models\State::whereIn('id', $state_ids)->pluck('name')->toArray();
                        @endphp

                        <td class="text-center">{{ implode(', ', $country_names) }}</td>
                        <td class="text-center">{{ implode(', ', $state_names) }}</td>


                        <td class="text-center">{{ $job->closing_date }}</td>

                        <td class="text-center">@if($job->is_paid==1) Paid @else Free @endif</td>

                        <td class="text-center">

                          <label class="switch">
                            <input type="checkbox" @if($job->status==1) checked @endif data-id="{{ $job->id }}"
                            class="status-check">
                            <span class="slider round"></span>
                          </label>
                        </td>
                        <td class="text-center">
                          <a class="btn btn-sm btn-warning mr-2" href="{{ route('jobs.edit',$job->id) }}"><i class="fa fa-edit"></i></a>
                          {{-- <button type="button" class="btn btn-sm btn-warning">Edit</button> --}}
                          <!-- <a class="btn btn-sm btn-danger"><i class="fa fa-trash"></i></a> -->
                          <a class="btn btn-sm btn-danger delete-job" href="{{ route('jobs.delete', $job->id) }}"><i class="fa fa-trash"></i></a>
                        </td>
                        <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
                        <script>
                          document.querySelectorAll('.delete-job').forEach(function(element) {
                            element.addEventListener('click', function(event) {
                              event.preventDefault();
                              var url = this.getAttribute('href');

                              swal({
                                  title: "Are you sure to delete this jobs?",
                                  text: "Once deleted, you will not be able to recover this jobs!",
                                  icon: "warning",
                                  buttons: true,
                                  dangerMode: true,
                                })
                                .then((willDelete) => {
                                  if (willDelete) {
                                    window.location.href = url;
                                  } else {
                                    swal({
                                      title: "Your jobs is safe!",
                                    });
                                  }
                                });
                            });
                          });
                        </script>
                      </tr>
                      @empty
                      <tr>
                        <td colspan="8">Job not found</td>

                      </tr>
                      @endforelse
                    </tbody>
                  </table>
                </div>
              </div>

              <!-- /.card-body -->
              <div class="card-footer clearfix">
                {{ $jobs->links('vendor.pagination.bootstrap-4') }}
              </div>
            </div>
            <!-- /.card -->

          </div>
        </div>
      </div>
    </section>
</div>
<script>
  $(document).on("change", ".status-check", function() {
    if ($(this).prop("checked") == true) {
      status = 1;
    } else {
      status = 0;
    }
    id = $(this).data("id")

    data = {
      _token: "{{ csrf_token() }}",
      id: id,
      status: status
    }
    console.log(data)
    url = "{{ route('statusJobChange') }}"

    $.post(url, data, function() {

    })
  });
</script>
@endsection