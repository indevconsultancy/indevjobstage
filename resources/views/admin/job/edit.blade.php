@extends('layouts.admin')
@section('content')


<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-10">
                    <h1>Edit Job</h1>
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
                        <!-- <h5 class="m-2">Enter Job Details</h5> -->
                        <!-- /.card-header -->
                        <div class="card-body">
                      
                        @includeIf("errors.message")
                            <form method="post" enctype="multipart/form-data" action="{{ route('jobs.update',$jobdata->id) }}" id="jobForm">
                            @csrf
                            @method('PUT')
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="" class="form-label">Job Title <span
                                                    class="text-danger">*</span></label>
                                                    <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" placeholder="Enter Job Title" value="{{ old('title',$jobdata->title) }}" >
                  @error('title')
    <div class="invalid-feedback">{{$errors->first('title')}} </div>
@enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-9">
                                        <div class="form-group">
                                            <label for="" class="form-label">Organization Name <span
                                                    class="text-danger">*</span></label>
                                           
                                            <select name="organisation_id" id="" data-live-search="true" data-live-search-style="startsWith" class="select-picker form-control  @error('organisation_id') is-invalid @enderror select2-search">
                                                <option value="">-Select Organization-</option>
                                                @foreach($organization as $organizationdata)
                    <option value="{{ $organizationdata->id }}" @if( $jobdata->Organization->id == $organizationdata->id) selected @endif>{{ $organizationdata->name }}</option>
                   @endforeach
                  </select>
                  @error('organisation_id')
    <div class="invalid-feedback">{{$errors->first('organisation_id')}} </div>
                    @enderror  
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <button type="button" class="btn btn-primary" data-toggle="modal"
                                                data-target="#add-org" style="margin-top: 2rem;">
                                                Add New Organization
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <label for="" class="form-label">Job Description </label>
                                        <textarea id="editor" class="form-control @error('description') is-invalid @enderror" name="description" rows="20" placeholder="Job Description" rows="4" id="editor">{{ old('description',$jobdata->description) }}</textarea>
                  @error('description')
    <div class="invalid-feedback">{{$errors->first('description')}} </div>
@enderror
                                       
                                        <small>Job Description should ideally start with the Project description and
                                            requirement followed by specific responsibilities, minimum qualification
                                            required etc. It is recommended to always include Compensation/ Band for
                                            Better Clarity.</small>
                                    </div>
                                </div>

                              
    @php 
                  $catarr = array();
foreach ($jobdata->CategoryJobpost as $key => $value) {
  $catarr[] = $value->category_id;
}
@endphp
                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="form-group">
                                            <label for="" class="form-label">Skill Set </label>
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <select name="skill_set[]" data-live-search="true" data-live-search-style="startsWith" id="" class="select2-search form-control @error('skill_set') is-invalid @enderror" multiple>
                                                 
                                                    @foreach($category as $categorydata)
                    <option value="{{ $categorydata->id }}" @if(in_array($categorydata->id,$catarr)) selected @endif>{{ $categorydata->name }}</option>
                   @endforeach
                  </select>
                  @error('skill_set')
    <div class="invalid-feedback">{{$errors->first('skill_set')}} </div>
@enderror  

                                                </div>

                                            </div>
                                            <!-- <small>(Select your skill set. You can use control-click (Windows) or
                                                command-click (Mac) to select more than one)</small> -->
                                        </div>
                                    </div>
                                </div>

                                
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="" class="form-label">Location:</label>
                                            <div class="row justify-content-around">
                                                <div class="col-md-5">
                                                    <label for="" class="form-label">Country <span
                                                            class="text-danger">*</span></label>
                                                            <select class="form-control basic-select @error('country_id') is-invalid @enderror select2-search" data-live-search="true" data-live-search-style="startsWith" name="country_id" id="country">
                    <option value="" selected="selected">Select Country</option>
                    @foreach($country as $countrydata)
                    <option value="{{ $countrydata->id }}" @if( $jobdata->country_id == $countrydata->id) selected @endif>{{ $countrydata->name }}</option>
                   @endforeach
                  </select>
                  @error('country_id')
    <div class="invalid-feedback">{{$errors->first('country_id')}} </div>
@enderror  
                                                </div>
                                                <div class="col-md-5">
                                                    <label for="" class="form-label">City <span
                                                            class="text-danger">*</span></label>
                                                    
                                                            <select class="form-control basic-select @error('state_id') is-invalid @enderror select2-search" data-live-search="true" data-live-search-style="startsWith" name="state_id" id="state">
                    <option value="" selected="selected">Select State</option>
                     @foreach($city as $citydata)
                    <option value="{{ $citydata->id }}" @if( $jobdata->state_id == $citydata->id) selected @endif>{{ $citydata->name }}</option>
                   @endforeach
                  </select>
                  @error('state_id')
    <div class="invalid-feedback">{{$errors->first('state_id')}} </div>
@enderror  
                                                </div>
                                                <div class="col-md-2">
                                                    <button type="button" class="btn btn-primary" data-toggle="modal"
                                                        data-target="#add-city" style="margin-top: 2rem;">
                                                        Add New City
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="" class="form-label">Experience</label>
                                            <select class="form-control basic-select @error('experiance_id') is-invalid @enderror select2-search" data-live-search="true" data-live-search-style="startsWith" name="experiance_id">
                                            <option value="" selected="selected">Select Experience</option>
                      @foreach($experiances as $experiance)
                    <option value="{{ $experiance->id }}" @if( $jobdata->experiance_id == $experiance->id) selected @endif>{{ $experiance->name }}</option>
                   @endforeach
                  </select>
                  @error('experiance_id')
    <div class="invalid-feedback">{{$errors->first('experiance_id')}} </div>
@enderror  
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="" class="form-label">Job Type </label>
                                                    <select class="form-control basic-select @error('job_type') is-invalid @enderror" name="job_type">
                    <option value="National" @if( $jobdata->job_type == 'National') selected @endif>National</option>
                    <option value="InterNational" @if( $jobdata->job_type == 'InterNational') selected @endif>InterNational</option>
                   
                  </select>
                  @error('job_type')
    <div class="invalid-feedback">{{$errors->first('job_type')}} </div>
@enderror  
 
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="" class="form-label">Email </label>
                                                <input type="text" class="form-control @error('email_for_cv') is-invalid @enderror" name="email_for_cv" value="{{ old('email_for_cv',$jobdata->email_for_cv) }}">
                  @error('email_for_cv')
    <div class="invalid-feedback">{{$errors->first('email_for_cv')}} </div>
@enderror        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="" class="form-label">Submission Link</label>
                                            <input type="text" class="form-control @error('url_for_cv') is-invalid @enderror" name="url_for_cv" value="{{ old('url_for_cv',$jobdata->url_for_cv) }}">
                  @error('url_for_cv')
    <div class="invalid-feedback">{{$errors->first('url_for_cv')}} </div>
@enderror       </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="" class="form-label">Ranking</label>
                                            <select name="rank" id="" data-live-search="true" data-live-search-style="startsWith" class="form-control select2-search">
                                                <option value="">-Select Rank-</option>
                                                <option value="1" selected>1</option>
                                                <option value="2">2</option>
                                                <option value="3">3</option>
                                                <option value="4">4</option>
                                                <option value="5">5</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                    <label for="" class="form-label">Free/Paid <span class="text-danger">*</span></label>
                                    <select class="form-control basic-select @error('is_paid') is-invalid @enderror" name="is_paid">
                    <option value="0" @if( $jobdata->is_paid == '0') selected @endif>Free</option>
                    <option value="1" @if( $jobdata->is_paid == '1') selected @endif>Paid</option>
                   
                  </select>
                  @error('is_paid')
    <div class="invalid-feedback">{{$errors->first('is_paid')}} </div>
@enderror  
                                    </div>
                                </div>
                                <div class="row">
@php
$cdate = $jobdata->closing_date;
$cdate = date('Y-m-d', strtotime($cdate));
@endphp
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="" class="form-label">Closing Date for Applications</label>
                                            <input type="date" name="closing_date" class="form-control  @error('closing_date') is-invalid @enderror"
                                                 value="{{ old('closing_date',$cdate) }}">
                                                @error('closing_date')
    <div class="invalid-feedback">{{$errors->first('closing_date')}} </div>
@enderror  
                                        </div>  

                                    </div>
                                </div>
                                <input type="submit" value="Submit" class="btn btn-primary">
                        </div>
                         
                        <!-- /.card-body -->
                        <!-- /.card -->

                        <!-- Modal for organization -->
                        <div class="modal fade" id="add-org" tabindex="-1" role="dialog" aria-labelledby="org-modal"
                            aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="org-modal">Add New Organization</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                       
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label for="" class="form-label">Name of the
                                                            Organization</label>
                                                        <input type="text" name="org_name" id="" class="form-control">
                                                    </div>
                                                </div>
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label for="" class="form-label">
                                                            Organization Logo</label>
                                                        <input type="file" name="org_logo" id="" class="form-control">
                                                    </div>
                                                </div>
                                            </div>

                                      
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-dismiss="modal">Close</button>
                                        <button type="button" class="btn btn-primary"  data-dismiss="modal">Save</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Modal for City -->
                        <div class="modal fade" id="add-city" tabindex="-1" role="dialog" aria-labelledby="city-modal"
                            aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="city-modal">Add New City</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                      
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label for="" class="form-label">Select Country</label>
                                                        <select name="c_id" id="" class="form-control">
                                                            <option value="">-Select Country-</option>
                                                            @foreach($country as $countrydata)
                    <option value="{{ $countrydata->id }}">{{ $countrydata->name }}</option>
                   @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label for="" class="form-label">
                                                            City Name</label>
                                                        <input type="text" name="state_name" id="" class="form-control">
                                                    </div>
                                                </div>
                                            </div>

                                        </form>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-dismiss="modal">Close</button>
                                        <button type="button" class="btn btn-primary" data-dismiss="modal">Save</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
    </section>
</div>


@endsection