@extends('layouts.admin')
@section('content')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-10">
          <h1>Add New Author</h1>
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
                            <form method="post" enctype="multipart/form-data" action="{{ route('author.store') }}" id="jobForm">
                            @csrf   
                <div class="row">
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="" class="form-label">Name <span class="text-danger">*</span></label>
                      <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" placeholder="Enter Name" value="{{ old('name') }}" >
                  @error('name')
    <div class="invalid-feedback">{{$errors->first('name')}} </div>
@enderror
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="" class="form-label">Email <span class="text-danger">*</span></label>
                      <input type="text" name="email" class="form-control @error('email') is-invalid @enderror" placeholder="Enter email" value="{{ old('email') }}" >
                  @error('email')
    <div class="invalid-feedback">{{$errors->first('email')}} </div>
@enderror
                    </div>
                  </div>
                  <div class="col-md-12">
                    <div class="form-group">
                      <label for="" class="form-label">About <span class="text-danger">*</span></label>
                      <textarea type="text" name="about" id="editor" class="form-control @error('about') is-invalid @enderror">{{ old('about') }}</textarea>
                      @error('about')
    <div class="invalid-feedback">{{$errors->first('about')}} </div>
@enderror
                    </div>
                  </div>

                 

                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="" class="form-label">Image <span class="text-danger">*</span></label>
                      <input type="file" name="logo" id="" class="form-control @error('logo') is-invalid @enderror">
                      @error('logo')
    <div class="invalid-feedback">{{$errors->first('logo')}} </div>
@enderror
                    </div>
                    <small>Files must be less than 2 MB.
                      Allowed file types: png gif jpg jpeg.
                      Images must be between 200x200 and 600x600 pixels.</small>
                  </div>
                  
                  
                   
</div>
                <input type="submit" value="Submit" class="btn btn-primary">
              </form>
            </div>
            

          </div>
          <!-- /.card-body -->
          <!-- /.card -->

        </div>
      </div>
    </div>
  </section>
</div>
@endsection