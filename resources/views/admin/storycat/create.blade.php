
@extends('layouts.admin')
@section('content')
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-10">
          <h1>Add New Category</h1>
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

            <!-- /.card-header -->
            <div class="card-body">
            @includeIf("errors.message")
                            <form method="post" enctype="multipart/form-data" action="{{ route('storycat.store') }}" id="jobForm">
                            @csrf
                <div class="row">
                  <div class="col-md-12">
                    <div class="form-group">
                      <label for="" class="form-label">Category Name <span class="text-danger">*</span></label>
                      <input type="text" name="name" id="name" required class="form-control">
                    </div>
                  </div>
                  
                </div>
                <input type="submit" value="Submit" class="btn btn-primary">
              </form>

            </div>
            <!-- /.card-body -->
            <!-- /.card -->

          </div>
        </div>
      </div>
  </section>
</div>
@endsection