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
            <h1>Author Listing</h1>
          </div>
          <div class="col-sm-2">
              <a href="{{ route('author.create') }}" class="btn btn-block btn-primary">Add New</a>
            </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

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
                      <th>Name</th>
                      <th>Email</th>
                      <th>About</th>
                      <th>Status</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    
                   @forelse($author as $key => $authordata) 
                    <tr>
                       
                      <td>{{ $authordata->name }}</td>
                      <td>{!! $authordata->email !!}</td>
                      <td>{!! $authordata->about !!}</td>
                      <td>
             
                      <label class="switch">
                              <input type="checkbox" @if($authordata->status==1) checked @endif data-id="{{ $authordata->id }}" class="status-check">
                              <span class="slider round"></span>
                            </label>
                      </td>
                      <td>
                      <button type="button" class="btn btn-sm btn-warning">Edit</button>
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
              {{ $author->links('vendor.pagination.bootstrap-4') }}
              </div>
            </div>
            <!-- /.card -->

          </div>
        </div>
      </div>
    </section>
 </div>
 <script>
    $(document).on("change",".status-check",function(){
        if($(this).prop("checked")==true){
            status=1;
        }else{
            status=0;
        }
        id=$(this).data("id")

        data={_token:"{{ csrf_token() }}",id:id,status:status}
console.log(data)
        url="{{ route('statusAuthorChange') }}"

        $.post(url,data,function(){

        })
    });
    </script>
@endsection