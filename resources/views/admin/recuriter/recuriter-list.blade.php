@extends('layouts.admin')
@section('content')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-10">


          @includeIf("errors.message")
          <h1>Recuriter Listing</h1>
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
                  <form action="">
                    <div class="row">
                      <div class="col-md-5">
                        <select name="country" id="country" class="form-control">
                          <option value="">Select Country</option>
                            @foreach($country as $countrydata)
                                 <option value="{{ $countrydata->id }}" 
                                 @if($countrydata->id == request()->get('country'))
                                 selected 
                                 @endif
                                 >{{ $countrydata->name }}</option>
                                 @endforeach
                        </select>
                      </div>
					    <div class="col-md-4">
                       <select class="form-control" name="status"  id="status">
                                 <option value="">Select Type</option>
                                  <option value="1" @if(@$_GET['status']=='1') selected @endif>Active</option>
                                  <option value="0" @if(@$_GET['status']=='0') selected @endif>Inactive</option>
                              </select>
                      </div>
                      <div class="col-md-3">
                        <input type="submit" value="Search" class="btn btn-primary form-control">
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
                      <tr class="text-center">

                        <th>Name</th>
                        <th>Organization Name</th>
                        <th>Country</th>
                        <th>E-mail</th>
                        <th>Number</th>
                        <th>Status</th>
                        
                      </tr>
                    </thead>
                    <tbody>
					@forelse($recuriter as $key => $job)
                     
                      <tr class="text-center">

                        <td>{{ $job->name }}</td>
                        <td>{{ $job->organization_name }}</td>
                        <td>{{ $job->country_name }}</td>
                        <td>{{ $job->email }}</td>
                        <td>{{ $job->phone }}</td>
                     
                       
                     
                        <td>
							<label class="switch">
                            <input type="checkbox" @if($job->approved_status==1) checked @endif data-id="{{ $job->id }}"
                            class="status-check">
                            <span class="slider round"></span>
                          </label>
                        </td>
                        
                      </tr>
					  @empty
                      <tr>
                        <td colspan="8">Recuriter not found</td>

                      </tr>
                      @endforelse
                    </tbody>
                  </table>
                </div>
              </div>
              <!-- /.card-body -->
              <div class="card-footer clearfix">
               
				{{$recuriter->appends(request()->except('page'))->links('vendor.pagination.bootstrap-4') }}
              </div>
            </div>
            <!-- /.card -->

          </div>
        </div>
      </div>
    </section>
</div>
<script>
  $(document).on("change", ".status-check", function () {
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
    url = "{{ route('statusrecuriterChange') }}"

    $.post(url, data, function () {

    })
  });
</script>
@endsection