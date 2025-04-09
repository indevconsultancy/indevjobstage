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
          <h1>Jobseeker Listing</h1>
        </div>
        <div class="col-sm-2">
          <a href="{{ route('jobseeker.create') }}" class="btn btn-block btn-primary">Add New</a>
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
            @if(session('status'))
            <div class="success-status">
              <h6 class="alert alert-success">{{session('status')}}</h6>
            </div>
            @endif
            <div class="card-body">
              <div class="row">
                <div class="col-md-12">
                  <form action="">
                    <div class="row">
                      <div class="col-md-2">
                        <select class="form-control" name="country" id="country">
                          <option value="">Select Country</option>
                          @foreach($country as $countrydata)
                          <option value="{{ $countrydata->id }}" @if($countrydata->id == request()->get('country'))
                            selected
                            @endif
                            >{{ $countrydata->name }}</option>
                          @endforeach
                        </select>
                      </div>
                      <div class="col-md-2">
                        <select class="form-control" name="city" id="state">
                          <option value="">Select City</option>

                        </select>
                      </div>
                      <div class="col-md-2">
                        <select class="form-control" name="skills">
                          <option value="">Select Category</option>
                          @foreach($category as $categorydata)
                          <option value="{{ $categorydata->id }}" @if($categorydata->id == request()->get('skills'))
                            selected
                            @endif
                            >{{ $categorydata->name }}</option>
                          @endforeach
                        </select>
                      </div>
                      <div class="col-md-2">
                        <select class="form-control" name="jobseeker_type" id="jobseeker_type">
                          <option value="">Select Type</option>
                          <option value="1" @if(@$_GET['jobseeker_type']=='1' ) selected @endif>New Jobseeker</option>
                          <option value="0" @if(@$_GET['jobseeker_type']=='0' ) selected @endif>Old Jobseeker</option>
                        </select>
                      </div>
                      <div class="col-md-2">
                        <input type="text" class="form-control" value="{{request()->get('name')}}" name="name" id="name" placeholder="Search Name">
                      </div>
                      <div class="col-md-2">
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
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-12">
            <div class="card">
              <div class="card-body">
                <h4><span class="text-primary">Profile Found </span>( {{ $users->total() }} )</h4>
                <div class="table-responsive">
                  <table class="table table-bordered">
                    <thead>
                      <tr class="text-center">
                        <th>Name</th>
                        <th>Location</th>
                        <th>Category</th>
                        <th>Year Of Experiance</th>
                        <th>Last Updated</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      @forelse($users as $key => $res)
                      @php
                      $ssid = $res->id;
                      $categories= DB::select( DB::raw(" SELECT name FROM `categories` WHERE id IN(SELECT category_id FROM `category_jobseekers` WHERE jobseeker_id='".$ssid."') ") );
                      $country_arr = array();
                      foreach($categories as $country){
                      $country_arr[] = $country->name;
                      }
                      $c_data = implode(',',$country_arr);
                      @endphp
                      <tr class="text-center">

                        <td>{{ $res->name }}</td>
                        <td>{{$res->country_name}}</td>
                        <td>{{ Str::limit($c_data, 20)}}</td>

                        <td>{{$res->exp_name}}</td>

                        <td>{!!date('d M Y', strtotime($res->updated_at)) !!}</td>
                        <td>
                          <a class="btn btn-sm btn-warning" href="{{ route('jobseeker.show',$res->id) }}">View</a>
                          <a class="btn btn-sm btn-warning" href="{{ route('jobseeker.edit',$res->id) }}">Edit</a>
                        </td>
                      </tr>
                      @empty
                      <tr>
                        <td colspan="8" align="center">Data Not found</td>
                      </tr>
                      @endforelse
                    </tbody>
                  </table>
                </div>
              </div>
              <!--    <div class="row">
                              <div class="col-md-12">
                                 {{ $users->appends(request()->except('page'))->links() }}
                              </div>
                           </div>-->
              <div class="card-footer clearfix">
                {{$users->appends(request()->except('page'))->links('vendor.pagination.bootstrap-4') }}

              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
</div>
<script src="{{ asset('assets/toastr/toastr.min.js')}}"></script>
<link rel="stylesheet" type="text/css" href="{{ asset('assets/toastr/toastr.min.css')}}" />
@if(Session::has('msg'))
<script>
  toastr.success('Data Updated successfully', 'success Alert', {
    timeOut: 5000
  });
</script>
@endif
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
@endsection