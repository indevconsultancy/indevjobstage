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
          <h1>Funding Listing</h1>
        </div>
        <div class="col-sm-2">
          <a href="{{ route('funding.create') }}" class="btn btn-block btn-primary">Add New</a>
        </div>
      </div>
    </div><!-- /.container-fluid -->
  </section>


  <!-- Filter Start -->
  <section class="content">
    <div class="container-fluid">
      <div class="row my-1">
        <div class="col-md-12">
          <div class="card">
            <div class="card-body">
              <div class="row">
                <div class="col-md-12">
                  <form action="{{ route('funding.index') }}" method="GET">
                    <div class="row">
                      <div class="col-md-2 my-1">
                        <select name="country" id="country" class="form-control">
                          <option value="">Select Country</option>
                          @foreach ($countries as $country)
                          <option value="{{ $country->id }}" @if(request('country')==$country->id) selected @endif>{{ $country->name }}</option>
                          @endforeach
                        </select>
                      </div>
                      <div class="col-md-2 my-1">
                       <input type="text" placeholder="Select From Date" name="fromdate" id="fromdate" class="form-control" onfocus="(this.type='date')" value="{{ request('fromdate') }}"/>
                      </div>
                      <div class="col-md-2 my-1">
                       <input type="text" placeholder="Select To Date" name="todate" id="todate" class="form-control" onfocus="(this.type='date')" value="{{ request('todate') }}"/>
                      </div>
                      
                      <div class="col-md-2 my-1">
                      <select name="user_uploder" id="user_uploder" class="form-control">
                          <option value="">Uploded by</option>                        
                          @foreach ($username as $user_name)  
                          <option value="{{ $user_name->id }}" @if(request('user_uploder')==$user_name->id) selected @endif>{{ $user_name->name }}</option>
                          @endforeach
                        </select>
                      </div>
                      <div class="col-md-2 my-1">
                        <input type="submit" value="Search" class="btn btn-primary form-control">
                      </div>
                      <div class="col-md-2 my-1">
                        <a href="https://indevjobs.org/admin/funding" class="btn btn-warning form-control">Reset</a>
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
                    <div class="row"><h4 class="text-primary" style="padding-left: 5px;">Total Funding:</h4>
                        <h4 class="text-black">({{ $funding->total() }})</h4>
                    </div>
                <div class="table-responsive">
                  <table class="table table-bordered">
                    <thead>
                      <tr>

                        <th>Funding Title</th>
                        <th>Agency Name</th>
                        <th class="text-center">Free/Paid</th>
                        <th class="text-center" style="width: 15%;">Date of uploding</th>
                        <th class="text-center" style="width: 15%;">Uploded by</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Action</th>
                      </tr>
                    </thead>
                    <tbody>

                      @forelse($funding as $key => $job)
                      <tr>

                        <td>{{ $job->title }}</td>
                        <td>{{ $job->Agency->name }}</td>
                        <td class="text-center">@if($job->is_paid==1) Paid @else Free @endif</td>
                        <td class="text-center">{{ $job->created_at->format('d-m-Y') }}</td>
                        <td class="text-center">{{ $users[$job->added_by] ?? '' }}</td>
                        <td class="text-center">

                          <label class="switch">
                            <input type="checkbox" @if($job->status==1) checked @endif data-id="{{ $job->id }}"
                            class="status-check">
                            <span class="slider round"></span>
                          </label>
                        </td>
                        <td class="text-center" width="10%">
                          <a class="btn btn-sm btn-warning" href="{{ route('funding.edit',$job->id) }}"><i class="fa fa-edit"></i></a>
                          {{-- <button type="button" class="btn btn-sm btn-warning">Edit</button> --}}
                          <a class="btn btn-sm btn-danger my-2 delete-job" href="{{ route('funding.delete', $job->id) }}"><i class="fa fa-trash"></i></a>
                        </td>

                        <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
                        <script>
                          document.querySelectorAll('.delete-job').forEach(function(element) {
                            element.addEventListener('click', function(event) {
                              event.preventDefault();
                              var url = this.getAttribute('href');

                              swal({
                                  title: "Are you sure to delete this funding?",
                                  text: "Once deleted, you will not be able to recover this funding!",
                                  icon: "warning",
                                  buttons: true,
                                  dangerMode: true,
                                })
                                .then((willDelete) => {
                                  if (willDelete) {
                                    window.location.href = url;
                                  } else {
                                    swal({
                                      title: "Your funding is safe!",
                                    });
                                  }
                                });
                            });
                          });
                        </script>

                      </tr>
                      @empty
                      <tr>
                        <td colspan="4">Funding not found</td>
                      </tr>
                      @endforelse
                    </tbody>
                  </table>
                </div>
              </div>

              <!-- /.card-body -->
              <div class="d-flex align-items-center justify-content-between">
              <div class="card-footer clearfix">
                {{ $funding->links('vendor.pagination.bootstrap-4') }}
              </div>
              <div class="d-flex align-items-center justify-content-between px-4 py-2">
                  <label class="m-0">Show </label>
                  <select class="form-control form-control-sm ml-1 mr-1" id="pagination">
                    <option value="10" @if($itemsPerPage==10) selected @endif>10</option>
                    <?php
                    $num = 150;
                    for ($i = 1; $i <= $num; $i++) {
                      if ($i % 50 == 0) {
                        $p = $i
                    ?>
                        <option value="<?= $i ?>" <?php if ($itemsPerPage == $i) {
                                                    echo "selected";
                                                  } ?>><?= $i ?></option>

                    <?php }
                    }
                    ?>
                    <!-- <option value="<?= $p + 50 ?>" <?php if ($itemsPerPage == $i) {
                                                          echo "selected";
                                                        } ?>><?= $p + 50 ?></option> -->

                  </select>
                  <label class="m-0">Entries</label>
                </div>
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
    url = "{{ route('statusFundingChange') }}"

    $.post(url, data, function() {

    })
  });
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    var today = new Date().toISOString().split('T')[0];
    document.getElementById("fromdate").setAttribute('max', today);

    document.getElementById("fromdate").addEventListener('change', function() {
        document.getElementById("todate").setAttribute('min', this.value);
    });
</script>
<script>
  document.getElementById('pagination').onchange = function() {
    window.location = "{!! $funding->url(1) !!}&itemsPerPage=" + this.value;
  };
</script>
@endsection