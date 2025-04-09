@extends('layouts.admin')
@section('content')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-10">
          <h1>Add New Story</h1>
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
                            <form method="post" enctype="multipart/form-data" action="{{ route('story.store') }}" id="jobForm">
                            @csrf   
                <div class="row">
                  <div class="col-md-12">
                    <div class="form-group">
                      <label for="" class="form-label">Title <span class="text-danger">*</span></label>
                      <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" placeholder="Enter Job Title" value="{{ old('title') }}" >
                  @error('title')
    <div class="invalid-feedback">{{$errors->first('title')}} </div>
@enderror
                    </div>
                  </div>
                  <div class="col-md-12">
                    <div class="form-group">
                      <label for="" class="form-label">Slug <span class="text-danger">*</span></label>
                      <input type="text" name="post_slug" id="" class="form-control">
                    </div>
                  </div>
                  <div class="col-md-12">
                    <div class="form-group">
                      <label for="" class="form-label">Brief Intro <span class="text-danger">*</span></label>
                      <textarea type="text" name="brief_intro" id="" class="form-control @error('brief_intro') is-invalid @enderror">{{ old('brief_intro') }}</textarea>
                      @error('brief_intro')
    <div class="invalid-feedback">{{$errors->first('brief_intro')}} </div>
@enderror
                    </div>
                  </div>

                  <div class="col-md-12">
                    <div class="form-group">
                      <label for="" class="form-label">Post Body <span class="text-danger">*</span></label>
                      <textarea type="text" name="description" id="editor" rows="15" class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                      @error('description')
    <div class="invalid-feedback">{{$errors->first('description')}} </div>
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
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="" class="form-label">Image Thumbnail<span class="text-danger">*</span></label>
                      <input type="file" name="thumbnail" id="" class="form-control @error('thumbnail') is-invalid @enderror">
                      @error('thumbnail')
    <div class="invalid-feedback">{{$errors->first('thumbnail')}} </div>
@enderror
                    </div>
                    <small>Files must be less than 2 MB.
                      Allowed file types: png gif jpg jpeg.
                      Images must be between 200x200 and 600x600 pixels.</small>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="" class="form-label">Select Category</label><br>
                      <select name="story_cat[]" class="form-control @error('story_cat') is-invalid @enderror select2-search" data-live-search="true" data-live-search-style="startsWith" multiple data-placeholder="Select a Category" style="width: 100%;">
                      @foreach($type as $data)
                        <option value="{{ $data->id }}">{{ $data->name }}</option>
                        @endforeach
</select>
@error('story_cat')
    <div class="invalid-feedback">{{$errors->first('story_cat')}} </div>
@enderror  
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="" class="form-label">Tag <span class="text-danger">*</span></label>
                      <select name="story_tag[]" class="form-control @error('story_tag') is-invalid @enderror select2-search" data-live-search="true" data-live-search-style="startsWith" multiple data-placeholder="Select a Tag" multiple>
                      @foreach($tag as $data)
                        <option value="{{ $data->id }}">{{ $data->name }}</option>
                        @endforeach
                      </select>
                      @error('story_tag')
    <div class="invalid-feedback">{{$errors->first('story_tag')}} </div>
@enderror  
                    </div>
                  </div>

                

                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="" class="form-label">Author Name <span class="text-danger">*</span></label>
                      <select name="author_id" id="" class="form-control @error('author_id') is-invalid @enderror select2-search" data-live-search="true" data-live-search-style="startsWith"">
                      <option value="">Select Author</option>
                        @foreach($author as $data)
                        <option value="{{ $data->id }}">{{ $data->name }}</option>
                        @endforeach
                      </select>
                      @error('author_id')
						<div class="invalid-feedback">{{$errors->first('author_id')}} </div>
					@enderror  
                    </div>
                    
                  </div>
                  
					<div class="col-md-6">
						<div class="form-group">
							<label for="" class="form-label">Publish Date</label>
							<input type="date" name="created_at" class="form-control  @error('created_at') is-invalid @enderror"  value="{{ old('created_at') }}">
							@error('created_at')
								<div class="invalid-feedback">{{$errors->first('created_at')}} </div>
							@enderror  
						</div>  
					</div>
					
                </div>
				
				<fieldset id="faq_sec">
					<legend>FAQ</legend>
					<div class="row">
						<div class="col-md-5">
							<div class="form-group">
								<label for="" class="form-label">Question</label>
								<input type="text" name="faq_questions[]" class="form-control"  value="">
							</div>  
						</div>
						<div class="col-md-6">
							<div class="form-group">
								<label for="" class="form-label">Answer</label>
								<input type="text" name="faq_answers[]" class="form-control"  value="">
							</div>  
						</div>
						<div class="col-md-1">
							<div class="form-group">
								<label for="" class="form-label">Add</label>
								<a href="javascript:void(0)" class="form-control text-center btn btn-primary addMoreFaq" > + </a>
							</div>  
						</div>
					</div>
				</fieldset>
				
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

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
<script>
	$(document).ready(function () {
		$(".addMoreFaq").on("click", function(){
			let newFaq = '<div class="row">\
						<div class="col-md-5">\
							<div class="form-group">\
								<label for="" class="form-label">Question</label>\
								<input type="text" name="faq_questions[]" class="form-control"  value="">\
							</div>\
						</div>\
						<div class="col-md-6">\
							<div class="form-group">\
								<label for="" class="form-label">Answer</label>\
								<input type="text" name="faq_answers[]" class="form-control"  value="">\
							</div>\
						</div>\
						<div class="col-md-1">\
							<div class="form-group">\
								<label for="" class="form-label">Remove</label>\
								<a href="javascript:void(0)" class="form-control text-center btn btn-primary removeFaq" > - </a>\
							</div>  \
						</div>\
					</div>';
			//console.log('sssasa');
			$("#faq_sec").append(newFaq);
		});
		
		$(document).on("click", ".removeFaq", function(){
			$(this).parent().parent().parent().remove();
		})
		
	});
	
	$(document).ready(function () {
		$('.msel').multiselect({
			enableFiltering: true,
			enableCaseInsensitiveFiltering: true,
			includeSelectAllOption: true,
			buttonWidth: '30.6rem',
			maxHeight: 200,
		});
	});
	
	
	
	
</script>
@endsection