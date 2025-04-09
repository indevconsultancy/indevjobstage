@extends('front.layouts.master')
@section('content')

<div class="ijobs_first_sidebar_main_wrapper">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="ijobs_filter-box mt-0">
                    <div class="row">
                        <div class="col-md-12">
                            <form method="get">
                                <div class="form-group filter-inputs" id="filter-in">
                                    <div>
                                        <select class="form-control" name="country" id="country">
                                            <option value="">Select Country</option>
                                            @foreach($country as $countrydata)
                                            <option value="{{ $countrydata->id }}"
                                                @if($countrydata->id == request()->get('country'))
                                                selected
                                                @endif
                                                >{{ ucfirst($countrydata->name) }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <select class="form-control" name="city" id="state">
                                            <option value="">Select City</option>
                                            @foreach($state as $statedata)
                                            <option value="{{ $statedata->id }}"
                                                @if($statedata->id == request()->get('city'))
                                                selected
                                                @endif
                                                >{{ ucfirst($statedata->name) }}</option>
                                            @endforeach

                                        </select>
                                    </div>
                                    <div>
                                        <select class="form-control" name="skills">
                                            <option value="">Select Skills</option>
                                            @foreach($category as $categorydata)
                                            <option value="{{ $categorydata->id }}"
                                                @if($categorydata->id == request()->get('skills'))
                                                selected
                                                @endif
                                                >{{ $categorydata->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <select class="form-control" name="experiance">
                                            <option value="" selected="selected">Select Experience</option>
                                            @foreach($experiances as $experiance)
                                            <option value="{{ $experiance->id }}"
                                                @if($experiance->id == request()->get('experiance'))
                                                selected
                                                @endif
                                                >{{ $experiance->name }}</option>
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
        <div class="row">
            <div class="col-md-9">
                <div class="col-md-12" style="text-align: center">
                    <?/* <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-7668498691138814" crossorigin="anonymous"></script>
                    <!-- Unit2 -->
                    <ins class="adsbygoogle"
                        style="display:inline-block;width:728px;height:90px"
                        data-ad-client="ca-pub-7668498691138814"
                        data-ad-slot="5285790500"></ins>
                    <script>
                        (adsbygoogle = window.adsbygoogle || []).push({});
                    </script> */ ?>
                </div>
                <div class="jobs">
                    <div class="row">
                        @forelse($jobs as $job)
                        <div class="col-md-4">
                            <a href="{{ route('jobdetails',$job->slug) }}">
                                <div class="job-box">
                                    <div class="job-data">
                                        <div class="job-top">
                                            <div class="job-img">
                                                <img src="{{ asset('storage')}}/organization/{{ $job->Organization->logo }}" alt="{{ $job->title }}" />
                                            </div>
                                            <div class="job-txt">
                                                <h4>{{ $job->title }}</h4>
                                                <p>{{ $job->Organization->name }}</p>
                                            </div>
                                        </div>
                                        <p>Experience: {{ $job->Experiance->name }}</p>
                                        <p>{{ $job->State->name }}, {{ $job->Country->name }}</p>

                                    </div>
                                    <div class="job-footer">
                                        <p><span>Apply By:</span> <span>{{ $job->closing_date }}</span></p>
                                    </div>
                                </div>
                            </a>
                        </div>
                        @empty
                        <h3> Job Not Found </h3>
                        @endforelse
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            {{ $jobs->appends(request()->except('page'))->links() }}

                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                @if($pfunding_count>0)
                <div class="side-bar">
                    <div class="top-bar">
                        <h3>Premium Fundings</h3>
                    </div>
                    <div class="row">
                        @includeIf('front.funding.paidfunding')
                    </div>
                </div>
                @endif
                @if($pjobs_count>0)
                <div class="side-bar">
                    <div class="top-bar">
                        <h3>Premium Jobs</h3>
                    </div>
                    <div class="row">
                        @includeIf('front.job.paidjob')
                    </div>
                </div>
                @endif
                <div class="side-bar" style="height: 33rem;">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding: 0;">
                        <div class="ijobs_add_resume_wrapper">
                            <div class="ijobs_add_resume_img_overlay my-overlay"></div>
                            <div class="ijobs_add_resume_cont">
                                {{-- <img src="{{asset('assets/images/header/logo.png')}}"
                                alt="logo"> --}}
                                <div>
                                    <h4>Looking for a</h4>
                                    <ul class="my-ul">
                                        <li class="my-li1 my-li">Job</li>
                                        <li class="my-li2 my-li">Internship</li>
                                        <li class="my-li3 my-li">Consultant</li>
                                    </ul>
                                </div>
                                <ul class="btn-ul">
                                    <li><a href="{{url('/jobseeker/login')}}">Sign Up</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="side-bar sch">
                    <div class="row">
                        <div class="col-md-12">
                            <div>
                                <a href="{{url('/international-scholarship')}}">
                                    <div class="job-list premium">
                                        <div class="job-data text-center">
                                            <h4 class="mb-3">Are you looking for scholarships in Development Studies?</h4>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>


                <div class="side-bar" style="height: 20rem;">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding: 0;">
                        <div class="ijobs_add_resume_wrapper">
                            <div class="ijobs_add_resume_img_overlay"></div>
                            <div class="ijobs_add_resume_cont">
                                {{-- <img src="{{asset('assets/images/header/logo.png')}}"
                                alt="logo"> --}}
                                <h4>Are you a Jobseeker looking for a job in development sector?</h4>
                                <ul>
                                    <li><a href="{{url('/jobseeker/register')}}">Sign Up</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="side-bar pt-0 pb-0 mb-3" style="background: transparent; box-shadow: none;">
                    <div class="row">

                    </div>
                </div>

                <div class="side-bar">
                    <div class="top-bar">
                        <!-- <h3>Latest Articles</h3> -->
                        <h2 class="sec-heading h4 text-center fw-bold mb-3">Latest Articles</h2>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            {{-- <div class="article-sld"> --}}
                            @foreach ($popularpost as $popularpostdata)
                            @php
                            $posturl1 = "career/".$popularpostdata->StoryType['0']->Type['0']->slug."/".$popularpostdata->slug;

                            @endphp
                            <div>
                                <a href="{{ url('/'.$posturl1) }}">
                                    <div class="job-list article">
                                        @if($popularpostdata->thumbnail)
                                        <div class="job-img">
                                            <div>
                                                <img src="{{ asset('storage')}}/story/thumbnail/{{ $popularpostdata->thumbnail }}" alt="{{ $popularpostdata->title }} " />
                                            </div>
                                        </div>
                                        @endif
                                        <div class="job-data">
                                            <h4>{{ $popularpostdata->title }} </h4>
                                            <p class="tags">
                                                <span><i class="fa fa-user"></i></span> {{ $popularpostdata->Author->name }}
                                                <span><i class="fa fa-calendar"></i></span> {{ $popularpostdata->created_at }}
                                            </p>
                                            <p>The following article provides some very specific tips for a....</p>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <hr>
                            @endforeach
                            {{-- </div> --}}
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h3 class="sec-heading">Our Partners</h3>
            </div>
            <div class="col-md-12">
                <div class="partner-carousel owl-carousel ">
                    <div class="partner-box">
                        <a href="#">
                            <img src="{{ asset('assets/images/partners/111armani.jpg')}}" height="80px" width="300px" alt="Amani Centre for Street Children." />
                        </a>
                    </div>
                    <div class="partner-box">
                        <a href="#">
                            <img src="{{ asset('assets/images/partners/1111cu.jpg')}}" height="80px" width="300px" alt="Cornell University." />
                        </a>
                    </div>
                    <div class="partner-box">
                        <a href="#">
                            <img src="{{ asset('assets/images/partners/2222climate.jpg')}}" height="80px" width="300px" alt="European Climate Foundation" />
                        </a>
                    </div>
                    <div class="partner-box">
                        <a href="#">
                            <img src="{{ asset('assets/images/partners/1111ippf.jpg')}}" height="80px" width="300px" alt="IPPF" />
                        </a>
                    </div>
                    <div class="partner-box">
                        <a href="#">
                            <img src="{{ asset('assets/images/partners/1111mc.jpg')}}" height="80px" width="300px" alt="Malaria Consortium" />
                        </a>
                    </div>
                    <div class="partner-box">
                        <a href="#">
                            <img src="{{ asset('assets/images/partners/111tsp.jpg')}}" height="80px" width="300px" alt="The Sunrise Project." />
                        </a>
                    </div>
                    <div class="partner-box">
                        <a href="#">
                            <img src="{{ asset('assets/images/partners/1111tkcp.jpg')}}" height="80px" width="300px" alt="Tree Kangaroo Conservation Program(Papua New Guinea)" />
                        </a>
                    </div>
                    <div class="partner-box">
                        <a href="#">
                            <img src="{{ asset('assets/images/partners/1111oi.jpg')}}" height="80px" width="300px" alt="OXFAM International" />
                        </a>
                    </div>
                    <div class="partner-box">
                        <a href="#">
                            <img src="{{ asset('assets/images/partners/111zoa.jpg')}}" height="80px" width="300px" alt="ZOA" />
                        </a>
                    </div>
                    <div class="partner-box">
                        <a href="#">
                            <img src="{{ asset('assets/images/partners/123456usef.jpg')}}" height="80px" width="300px" alt="Usef" />
                        </a>
                    </div>
                    <div class="partner-box">
                        <a href="#">
                            <img src="{{ asset('assets/images/partners/2222climate.jpg')}}" height="80px" width="300px" alt="European Climate Foundation" />
                        </a>
                    </div>
                    <div class="partner-box">
                        <a href="#">
                            <img src="{{ asset('assets/images/partners/1111ippf.jpg')}}" height="80px" width="300px" alt="IPPF" />
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="about-box">
                    <div class="row">
                        <div class="col-md-9">
                            <!-- <h3 class="sec-heading">About Indev Jobs</h3> -->
                            <h1 class="sec-heading h4 text-center fw-bold mb-2">About Indev Jobs</h1>
                            <p class="text-justify">Indevjobs.org is leading development job portal providing information on jobs in NGOs, International Development Agencies, UN Agency and many other vacancies from Not-For-Profit organization. In addition to its core function of providing job related information, it has dedicated section on career called Career Corner, funding opportunities, Consultant Corner for the consultants and Preferred
                                Employer.</p>
                            <p class="text-justify">A meaningful and impactful listing of Jobs and funding avenues in development sector across the globe, we strive to bring you value and that is what we are good at. We are proud to claim our portal as indispensable resource for development sector. Consultant Corner creates avenue for the consultant by enabling them create their profile highlighting their skills & area of expertise and area of interest for consultancy. The profiles uploaded by the consultants are seen by empanelled institutions while recruiting consultants.</p>
                            <a class="read-more" href="{{route('about-us')}}">Read More</a>
                        </div>
                    </div>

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

<script>
    (adsbygoogle = window.adsbygoogle || []).push({});
</script>

@endsection