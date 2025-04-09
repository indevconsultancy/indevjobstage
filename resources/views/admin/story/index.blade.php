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
          <h1>Story Listing</h1>
        </div>
        <div class="col-sm-2">
          <a href="{{ route('story.create') }}" class="btn btn-block btn-primary">Add New</a>
        </div>
      </div>
    </div><!-- /.container-fluid -->
  </section>

  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
      <div class="row justify-content-between">
        <div class="col-sm-12">
          <div id="user_list_datatable_info" class="dataTables_filter">
            <form class="mr-3 position-relative">
              <div class="form-row">
                <div class="col-10">
                  <input type="text" name="title" class="form-control mb-sm-2" placeholder="Enter Your Title" value="{{request()->get('title')}}">
                </div>
                <div class="col-2">
                  <button type="submit" name="search" class="btn btn-primary btn-block" value="Search"> <i class="fa fa-search"></i> Search</button>
                </div>
              </div>

            </form>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-md-12">
          <div class="card">

            <!-- /.card-header -->
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered">
                  <thead>
                    <tr class="text-center">
                      <th>Title</th>
                      <th>Breif Intro</th>
                      <th>Status</th>
                      <th style="width: 8rem;">Action</th>
                    </tr>
                  </thead>
                  <tbody>

                    @forelse($story as $key => $storydata)
                    <tr class="text-center">

                      <td>{{ $storydata->title }}</td>
                      <td>{{ $storydata->brief_intro }}</td>
                      <td>

                        <label class="switch">
                          <input type="checkbox" @if($storydata->status==1) checked @endif data-id="{{ $storydata->id }}" class="status-check">
                          <span class="slider round"></span>
                        </label>
                      </td>
                      <td>
                        <a class="btn btn-sm btn-warning" href="{{ route('story.edit',$storydata->id) }}">Edit</a>
                        <button type="button" class="btn btn-sm btn-danger">Delete</button>

                      </td>
                    </tr>
                    @empty
                    <tr>
                      <td colspan="3">data not found</td>

                    </tr>
                    @endforelse
                  </tbody>
                </table>
              </div>
            </div>

            <!-- /.card-body -->
            <div class="card-footer clearfix">
              {{ $story->links('vendor.pagination.bootstrap-4') }}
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
    url = "{{ route('statusStoryChange') }}"

    $.post(url, data, function() {

    })
  });
</script>
@endsection