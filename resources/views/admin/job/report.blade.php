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
                  <form action="">
                    <div class="row">
                      <div class="col-md-3">
                        <select name="country" id="" class="form-control">
                          <option value="">Select Country</option>
                          <option value="America">America</option>
                          <option value="India">India</option>
                        </select>
                      </div>
                      <div class="col-md-3">
                        <select name="city" id="" class="form-control">
                          <option value="">Select City</option>
                          <option value="">New York</option>
                          <option value="Delhi">Delhi</option>
                          <option value="Mumbai">Mumbai</option>
                        </select>
                      </div>
                      <div class="col-md-3">
                        <select name="jobtype" id="" class="form-control">
                          <option value="">Select Paid/Free</option>
                          <option value="1">Paid</option>
                          <option value="2">Free</option>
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

                        <!-- <th>Job Title</th> -->
                        <th>Uploaded by</th>
                        <th>Total </th>
                        <th> Type</th>
                        <th>Uploaded Date</th>
                    
                        <!--<th>Closing Date</th>-->
                     
                        <!--<th>Free/Paid</th>-->
                       
                        <!--<th>Status</th>-->
                        <!--<th>Action</th>-->
                      </tr>
                    </thead>
                    <tbody>
<?php 
$totaFunding=array();
foreach ($funding as $key => $tota_funding) {
    $user_name=$tota_funding->username;
   $totaFunding[$user_name]=$tota_funding->total_funding?:"0";


}

// print_r($totaFunding);
?>

                      @forelse($jobs as $key => $job )
                  
                      <tr class="text-center">
                        <td>{{ $job->username }}</td>
                        <td>{{$job->total_post}}</td>
                       <td>Total Jobpost </td> 
                     <td>{{date('d-M-Y', strtotime($job->upload_date))}}</td>
                       
                      </tr>
                      @empty
                      <tr>
                        <td colspan="8">Job not found</td>

                      </tr>
                      @endforelse

                      @foreach($funding as $key => $job_fun )
                  
                      <tr class="text-center">
                        <td>{{ $job_fun->username }}</td>
                        <td>{{$job_fun->total_funding}}</td>
                       <td>
                       Total Funding
                      </td> 
                     <td>{{date('d-M-Y', strtotime($job_fun->upload_date))}}</td>
                       
                      </tr>
                      @endforeach

                    
                    </tbody>
                  </table>
                </div>
              </div>

              <!-- /.card-body -->
              <div class="card-footer clearfix">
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
    url = "{{ route('statusJobChange') }}"

    $.post(url, data, function () {

    })
  });
</script>
@endsection
