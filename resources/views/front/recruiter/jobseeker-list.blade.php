@extends('front.layouts.master')

@section('title')
    Jobseeker List
@endsection
@section('content')
    <style>
        h3 {
            text-align: center;
        }
    </style>
    <div class="breadcrumb-bg">
        <div class="container">
            <div class=" breadcrumb-div mb-0  pl-0 pr-0">
                <div>
                    <h4>Jobseekers List</h4>
                </div>
                <div>
                    <div class="ijobs_tittle_breadcrumb_wrapper">
                        <ul>
                            <li><a href="">Home</a> <i class="fa fa-angle-right"></i></li>
                            <li>Jobseekers List</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="ijobs_first_sidebar_main_wrapper min-height-auto">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="ijobs_filter-box mt-0 mb-0">
                        <div class="row">
                            <div class="col-md-12">
                                <form method="get">
                                    <div class="form-group filter-inputs">
                                        <div>
                                            <select class="form-control" name="country" id="country">
                                                <option value="">Select Country</option>
                                                @foreach ($country as $countrydata)
                                                    <option value="{{ $countrydata->id }}"
                                                        @if ($countrydata->id == request()->get('country')) selected @endif>
                                                        {{ $countrydata->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div>
                                            <select class="form-control" name="city" id="state">
                                                <option value="">Select City</option>
                                                @foreach ($state as $statedata)
                                                    <option value="{{ $statedata->id }}"
                                                        @if ($statedata->id == request()->get('city')) selected @endif>
                                                        {{ $statedata->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div>
                                            <select class="form-control" name="skills">
                                                <option value="">Select Skills</option>
                                                @foreach ($category as $categorydata)
                                                    <option value="{{ $categorydata->id }}"
                                                        @if ($categorydata->id == request()->get('skills')) selected @endif>
                                                        {{ $categorydata->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div>
                                            <select class="form-control" name="experiance">
                                                <option value="" selected="selected">Select Experience</option>
                                                @foreach ($experience as $experiance)
                                                    <option value="{{ $experiance->id }}"
                                                        @if ($experiance->id == request()->get('experiance')) selected @endif>
                                                        {{ $experiance->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div>
                                            <input type="submit" value="Search" class="btn btn-primary">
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
    <div class="ijobs_first_sidebar_main_wrapper">
        <div class="container">
            <div class="row mt-5">
                <div class="col-lg-12 col-md-12">
                    <div class="ijobs_listing_left_sidebar_wrapper profile-page">
                        <form id="jobseeker-select" method="post">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="cc_featured_product_main_wrapper profile-page pb-3">
                                        <div class="ijobs_hiring_heading_wrapper ijobs_job_post_heading_wrapper ">
                                            <h2><span class="text-primary">{{ $users->total() }}</span> Jobseeker's Profile
                                                found</h2>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="selcted-div">
                                        <h5><strong><span id="selected-profile">0 </span></strong> Profiles Selected</h5>
                                        @csrf
                                        <input type="hidden" name="profiles" value="" />
                                        <button type="submit" class="btn btn-secondary" id="send-can-email">Send
                                            Email</button>
                                        {{-- </form> --}}
                                    </div>
                                </div>
                            </div>
                            {{-- <form id="jobseeker-select"> --}}
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="jobs">
                                        <div class="row">
                                            @forelse ($users as $res)
                                                @php
                                                    $ssid = $res->id;
                                                    $categories = DB::select(DB::raw(" SELECT name FROM `categories` WHERE id IN(SELECT category_id FROM `category_jobseekers` WHERE jobseeker_id='" . $ssid . "') "));
                                                    $country_arr = [];
                                                    foreach ($categories as $country) {
                                                        $country_arr[] = $country->name;
                                                    }
                                                    $c_data = implode(', ', $country_arr);
                                                @endphp
                                                <div class="col-md-6">
                                                    <label for="radio-card-{{ $res->email }}" class="radio-card">
                                                        <input type="checkbox" name="jobseeker_candidate[]"
                                                            id="radio-card-{{ $res->email }}"
                                                            value="{{ $res->email }}" />
                                                        <span class="check-icon"></span>
                                                        <div class="job-box">
                                                            <div class="job-data">
                                                                <div class="job-top">
                                                                    <div class="job-img">
                                                                        <img
                                                                            src="{{ asset('assets') }}/images/jobseekers/{{ $res->pic }}" />
                                                                    </div>
                                                                    <div class="job-txt">
                                                                        <h4>{{ $res->name }}</h4>
                                                                        <p>{{ $res->email }}</p>
                                                                    </div>
                                                                </div>
                                                                <p>Experience: {{ $res->exp_name }}</p>
                                                                <p><strong>Skillsets</strong></p>
                                                                <ul class="checkmark-list mt-10">
                                                                    <li>{{ $c_data }}</li>
                                                                </ul>
                                                            </div>
														<form method="post" id="View">
														@csrf
															<div class="job-footer">
															<p><span><i class="fa fa-map-marker"><input type="hidden" name="id" value="{{$res->id}}"></i>{{ $res->state_name }},{{ $res->country_name }}</span>
															<a href="{{ url('/getviewlist/')."/".$res->id}}" class="btn btn-primary">View Details</a>
															</div>
														</form>
                                                        </div>
                                                    </label>
                                                </div>
                                            @empty
                                                <h3>Not Found </h3>
                                            @endforelse
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12">
                                                {{ $users->appends(request()->except('page'))->links() }}

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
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
