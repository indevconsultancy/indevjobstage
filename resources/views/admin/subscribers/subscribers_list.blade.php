@extends('layouts.admin')
@section('content')
<style>
  .swal-footer {
    display: flex;
    justify-content: center;
  }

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

  .alert {
    color: white !important;
  }
</style>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-12">
          @includeIf("errors.message")
          <h1>Subscribers Listing</h1>
        </div>
        <!-- <div class="col-sm-2"> -->
        <!-- <a href="{{ route('jobseeker.create') }}" class="btn btn-block btn-primary">Add New</a> -->
        <!-- <a href="" class="btn btn-block btn-primary">Add New</a> -->
        <!-- </div> -->
      </div>
    </div>
  </section>
  <!-- Filter Start -->
  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-12">
          <div class="card">
            @if(session('status'))
            <div id="errorMessage" class="success-status">
              <h6 class="alert alert-success">{{session('status')}}</h6>
            </div>
            @endif
            <script>
                    // Function to close the error message after 55 seconds
                    setTimeout(function() {
                      var errorMessage = document.getElementById('errorMessage');
                      if (errorMessage) {
                        errorMessage.style.display = 'none';
                      }
                    }, 5000); // 55000 milliseconds = 55 seconds
                  </script>
            <div class="card-body">
              <div class="row">
                <div class="col-md-12">
                  <form action="{{ route('subscribers.index') }}" method="GET">
                    <div class="row">
                      <!-- <div class="col-md-2">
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
                      </div> -->
                      <div class="col-md-3">
                        <input type="text" class="form-control" value="{{request()->get('email')}}" name="email" id="email" placeholder="Search Email ID ">
                      </div>
                      <div class="col-md-3">
                        <input type="submit" value="Search" class="btn btn-primary form-control">
                      </div>
                      <div class="col-md-3">
                        <a href="https://indevjobs.org/admin/subscribers" value="Search" class="btn btn-warning form-control">Reset</a>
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
                <h4><span class="text-primary">Profile Found </span>( {{ $send_email->total() }} )</h4>
                <div class="table-responsive">

                  <table class="table table-bordered">
                    <thead>
                      <tr>
                        <th style="width: 18%;">Name</th>
                        <th style="width: 20%;">Email ID</th>
                        <th style="width: 15%;">Country</th>
                        <th style="width: 20%;">Organization Name</th>
                        <th style="width: 15%;">Alert Type</th>
                        <th style="width: 12%;vertical-align: middle;text-align: center;">Action</th>
                      </tr>
                    </thead>

                    <tbody>
                      @if ($send_email->isEmpty())
                      <tr>
                        <td class="text-center" colspan="6">No records found</td>
                      </tr>
                      @else
                      @foreach($send_email as $product)
                      <tr>
                        <td>{{ ucfirst($product->your_name) }}</td>
                        <td>{{ $product->email_id }}</td>
                        <td>{{ ucfirst($product->country_name) }}</td>
                        <td>{{ ucfirst($product->organization_name) }}</td>
                        <!-- <td>{{ ucfirst($product->alert_type) }}</td> -->
                        <td>{{ ucfirst(str_replace(',', ', ', $product->alert_type)) }}</td>

                        <td class="text-center">
                          <a href="{{ route('subscribers_view',$product->id) }}"><i class="fas fa-eye"></i></a>
                          <a href="{{ route('edit_subscribers',$product->id) }}"><i class="fas fa-edit"></i></a>
                          <!-- <a href="{{ route('delete', $product->id) }}"><i class="fa fa-trash delete-job"></i></a> -->
                          <a href="{{ route('delete', $product->id) }}" class="delete-job" data-id="{{ $product->id }}"><i class="fa fa-trash"></i></a>
                        </td>
                        <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
                        <script>
                          document.querySelectorAll('.delete-job').forEach(function(element) {
                            element.addEventListener('click', function(event) {
                              event.preventDefault();
                              var id = this.getAttribute('data-id');
                              var url = "https://indevjobs.org/delete/" + id;

                              swal({
                                  title: "Are you sure to delete this subscriber?",
                                  text: "Once deleted, you will not be able to recover this subscriber!",
                                  icon: "warning",
                                  buttons: true,
                                  dangerMode: true,
                                })
                                .then((willDelete) => {
                                  if (willDelete) {
                                    window.location.href = url; // Redirect to the delete URL
                                  } else {
                                    swal("Your subscriber is safe!");
                                  }
                                });
                            });
                          });
                        </script>
                      </tr>
                      @endforeach
                      @endif
                    </tbody>
                  </table>
                </div>
              </div>
              <div class="d-flex align-items-center justify-content-between">
                <div class="card-footer clearfix bg-white">
                  {{$send_email->appends(request()->except('page'))->links('vendor.pagination.bootstrap-4') }}
                </div>
                <div class="d-flex align-items-center justify-content-between px-4 py-2">
                  <label class="m-0">Show </label>
                  <select class="form-control form-control-sm ml-1 mr-1" id="pagination">
                    <option value="10" @if($items==10) selected @endif>10</option>
                    <?php
                    $num = 150;
                    for ($i = 1; $i <= $num; $i++) {
                      if ($i % 50 == 0) {
                        $p = $i
                    ?>
                        <option value="<?= $i ?>" <?php if ($items == $i) {
                                                    echo "selected";
                                                  } ?>><?= $i ?></option>

                    <?php }
                    }
                    ?>
                    <!-- <option value="<?= $p + 50 ?>" <?php if ($items == $i) {
                                                          echo "selected";
                                                        } ?>><?= $p + 50 ?></option> -->

                  </select>
                  <label class="m-0">Entries</label>
                </div>
              </div>
            </div>
    </section>
</div>
<script src="{{ asset('assets/toastr/toastr.min.js')}}"></script>
<link rel="stylesheet" type="text/css" href="{{ asset('assets/toastr/toastr.min.css')}}" />

<script>
  document.getElementById('pagination').onchange = function() {
    window.location = "{!! $send_email->url(1) !!}&items=" + this.value;
  };
</script>
<script>
  @if(Session::has('msg')) <
    script >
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