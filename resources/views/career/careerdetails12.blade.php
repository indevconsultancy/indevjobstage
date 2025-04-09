@extends('front.layouts.master2')
@section('content')

<link rel="stylesheet" href="https://indevjobs.org/public/assets/career/css/bootstrap.min.css">
<link rel="stylesheet" href="https://indevjobs.org/public/assets/career/css/font-awesome.min.css">
<link rel="stylesheet" href="https://indevjobs.org/public/assets/career/css/animate.css">
<link rel="stylesheet" href="https://indevjobs.org/public/assets/career/css/hover-min.css">
<link rel="stylesheet" href="https://indevjobs.org/public/assets/career/css/magnific-popup.css">
<link rel="stylesheet" href="https://indevjobs.org/public/assets/career/css/meanmenu.min.css">
<link rel="stylesheet" href="https://indevjobs.org/public/assets/career/css/owl.carousel.css">
<link rel="stylesheet" href="https://indevjobs.org/public/assets/career/style.css">
<link rel="stylesheet" href="https://indevjobs.org/public/assets/css/custom_style.css">
<link rel="stylesheet" href="https://indevjobs.org/public/assets/career/css/responsive.css">

<style>
    p {
        text-align: justify;
    }

    .description iframe {
        width: 100%;
    }
</style>
<!-- tab-menu -->
<!-- <nav class="navbar navbar-expand-lg navbar-light bg-light-gray mt-3">
    <div class="container-fluid">
        <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse" data-bs-target="#navbarScroll" aria-controls="navbarScroll" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse py-1" id="navbarScroll">
            <ul class="navbar-nav me-auto my-2 my-lg-0 navbar-nav-scroll">
                <li class="nav-item">
                    <a class="nav-link" aria-current="page" href="{{ url('/career12') }}" class="home">Home</a>
                </li>
                <li class="nav-item active">
                    <a class="nav-link" href="{{ url('career12/career-counsel') }}">Career Counsel</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('career12/perspective') }}">Perspective</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('career12/tips-tricks') }}">Tips & Tricks</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('career12/social-innovations') }}">Social Innovations</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('career12/videos') }}">Videos</a>
                </li>
            </ul>
            <form id="searchForm" method="GET" class="d-flex justify-content-end ">
                <div class="input-group input-group-search">
                    <input type="text" class="form-control input-search search-story" placeholder="Search here..." name="h_search" value="{{request()->get('h_search')}}">
                    <div class="input-group-append">
                        <button class="btn btn-outline-secondary btn-dark text-white rounded-end rounded-0 px-3 " type="submit"><i class=" fa fa-search" aria-hidden="true"></i></button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</nav> -->
<section class="container-fluid">
    <div class="container">
        @php
        $posturl = strtolower($storydata->StoryType['0']->Type['0']->slug);
        @endphp
        <ul class="breadcrumb">
            <li><a href="https://indevjobs.org/career12">Home</a></li>
            <?php
            if ($posturl == 'tips-tricks') {
                $formattedUrl = 'Tips & Tricks';
            } else if ($posturl == 'social-innovations') {
                $formattedUrl = 'Social Innovations';
            } else if ($posturl == 'tips-tricks') {
                $formattedUrl = 'Tips & Tricks';
            } else if ($posturl == 'career-counsel') {
                $formattedUrl = 'Career Counsel';
            } else {
                $formattedUrl = str_replace("-", " ", ucwords($posturl));
            }
            ?>
            <li><a href="https://indevjobs.org/career12/{{ $posturl }}">{{ $formattedUrl }}</a></li>
            <li style="color: #757575;font-size: 12px;">{{ ucwords($storydata->title) }}</li>
        </ul>
    </div>
</section>
<!-- menu closed -->
<section>
    <div class="container-fluid">
        <div class="container">
            <div class="row g-2">
                <div class="col-sm-12 col-md-9 col-lg-9">
                    <div class="">
                        <!-- <div class="ijobs_hiring_heading_wrapper ijobs_job_post_heading_wrapper mt-4">
                            <h2><span style="color: red; margin-right:6px"><i class="fa fa-align-left" aria-hidden="true"></i></span> Career Counsel </h2>
                        </div> -->
                    </div>

                    <div class="py-3 border-bottom">
                        <!-- <h1 class="mb-0 text-blue detail-title">{{ ucwords($storydata->title) }}</h1> -->
                        <h1 class="mb-0 text-blue">{{ ucwords($storydata->title) }}</h1>
                        <div class="date-info">
                            <span class="author me-2"><i class="fa fa-user" aria-hidden="true"></i>{{ $storydata->Author->name }}</span>
                            <span class="date"> <i class="fa fa-calendar" aria-hidden="true"></i>{{ $storydata->created_at }} </span>
                        </div>
                    </div>
                    <div class="googleAd">
                        <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-7668498691138814" crossorigin="anonymous"></script>
                        <ins class="adsbygoogle" style="display:block" data-ad-format="fluid" data-ad-layout-key="-gq-1o+1v-6v+j8" data-ad-client="ca-pub-7668498691138814" data-ad-slot="9841858705"></ins>
                        <script>
                            (adsbygoogle = window.adsbygoogle || []).push({});
                        </script>
                    </div>
                    @if($storydata->logo!='')
                    <div class="single-image" style="width: 100%;">
                        <img src="{{ asset('storage')}}/story/logo/{{ $storydata->logo }}" alt="stotyimage" style="width:100%;">
                    </div>
                    @endif
                    <div class="description mt-2">
                        <p> {!! $storydata->description !!}</p>
                    </div>
                    
                    <div class="card home-card mt-3">
                        <div class="ijobs_hiring_heading_wrapper ijobs_job_post_heading_wrapper mt-2">
                            <h2><span style="color: red; margin-right:6px"><i class="fa fa-align-left" aria-hidden="true"></i></span> About The Author</h2>
                        </div>
                        <hr>
                        <div class="author-row author-row1" id="tab_default_1">
                            <div class="author-img" style="width: 100%;">
                                @if($storydata->Author->logo)
                                <img src="{{ asset('storage')}}/author/{{ $storydata->Author->logo }}" class="rounded-circle" alt="author">
                                @else
                                <img src="{{ asset('storage')}}/author/user_editor.png" class="rounded-circle" alt="author">
                                @endif

                            </div>
                            <div class="author-data">
                                <h4 class="mb-0">{{ $storydata->Author->name }}</h4>
                            </div>
                        </div>
                        <div class="author-bio">
                            <p class="pt-2">
                                {!! Str::words($storydata->Author->about, 20) !!}
                            </p>
                        </div>
                        <div id="disqus_thread"></div>
                        <script>
                            (function() {
                                var d = document,
                                    s = d.createElement('script');
                                s.src = 'https://indevjobscareersection.disqus.com/embed.js';
                                s.setAttribute('data-timestamp', +new Date());
                                (d.head || d.body).appendChild(s);
                            })();
                        </script>
                        <noscript>Please enable JavaScript to view the <a href="https://disqus.com/?ref_noscript">comments
                                powered by Disqus.</a>
                        </noscript>
                    </div>
                    <div class="googleAd">
                        <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-7668498691138814" crossorigin="anonymous"></script>
                        <ins class="adsbygoogle" style="display:block" data-ad-format="fluid" data-ad-layout-key="-gq-1o+1v-6v+j8" data-ad-client="ca-pub-7668498691138814" data-ad-slot="9841858705"></ins>
                        <script>
                            (adsbygoogle = window.adsbygoogle || []).push({});
                        </script>
                    </div>
                </div>
                <!-- right side -->
                <div class="col-sm-12 col-md-3 col-lg-3 px-0">
                    <div class="g-ad p-0">

                        <!-- <div class="card home-card mt-3">
                            <div class="ijobs_hiring_heading_wrapper ijobs_job_post_heading_wrapper mt-2">
                                <h2><span style="color: red; margin-right:6px"><i class="fa fa-align-left" aria-hidden="true"></i></span> About The Author</h2>
                            </div>
                            <hr>
                            <div class="author-row author-row1" id="tab_default_1">
                                <div class="author-img" style="width: 100%;">
                                    @if($storydata->Author->logo)
                                    <img src="{{ asset('storage')}}/author/{{ $storydata->Author->logo }}" class="rounded-circle" alt="author">
                                    @else
                                    <img src="{{ asset('storage')}}/author/user_editor.png" class="rounded-circle" alt="author">
                                    @endif

                                </div>
                                <div class="author-data">
                                    <h4 class="mb-0">{{ $storydata->Author->name }}</h4>
                                </div>
                            </div>
                            <div class="author-bio">
                                <p class="pt-2">
                                    {!! Str::words($storydata->Author->about, 20) !!}
                                </p>
                            </div>
                            <div id="disqus_thread"></div>
                            <script>
                                (function() {
                                    var d = document,
                                        s = d.createElement('script');
                                    s.src = 'https://indevjobscareersection.disqus.com/embed.js';
                                    s.setAttribute('data-timestamp', +new Date());
                                    (d.head || d.body).appendChild(s);
                                })();
                            </script>
                            <noscript>Please enable JavaScript to view the <a href="https://disqus.com/?ref_noscript">comments
                                    powered by Disqus.</a>
                            </noscript>
                        </div> -->
                        <div class="col-12 mt-3">
                            <div class="ijobs_add_resume_wrapper">
                                <div class="ijobs_add_resume_img_overlay"></div>
                                <div class="ijobs_add_resume_cont">
                                    <img src="https://indevjobs.org/public/assets/images/header/logo.png" alt="logo">
                                    <h4>Are you a Writer? <br>
                                        Write for us and get a global outreach</h4>
                                    <ul>
                                        <li><a href="#"><i class="fa fa-envelope"></i> editor@indevjobs.org</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="card home-card mt-3">
                            <div class="ijobs_hiring_heading_wrapper ijobs_job_post_heading_wrapper mt-2">
                                <h2><span style="color: red; margin-right:6px"><i class="fa fa-align-left" aria-hidden="true"></i></span> Recent Post</h2>
                            </div>
                            <hr>

                            <!-- <div class="card home-card  COUNSEL  p-0 mb-3">
                                <a href="">
                                    <div class="card-body">
                                        <h4 class="card-title"><span style="color: #ff0000"><i class="fa fa-square me-2" aria-hidden="true"></i></span><a href="">Does Paraphrasing An Essay Help Students To Avoid Plagiarism?</a></h4>
                                        <p class="card-text"><a href="">Sometimes, when a student writes an essay, he/she uses someone else information the same as... </a></p>
                                    </div>
                                </a>
                            </div> -->
                            <div class="card home-card  COUNSEL  p-0 mb-3">
                                <a href="">
                                    <div class="card-body">
                                        @php
                                        $counter = 0;

                                        @endphp

                                        @foreach ($story as $storydata)
                                        @php
                                        $posturl = strtolower("career12/".$storydata->StoryType['0']->Type['0']->slug."/".$storydata->slug);
                                        @endphp

                                        @if ($counter < 5) <div class="career-card">
                                            <h4 class="card-title"><span style="color: #ff0000"><i class="fa fa-square me-2" aria-hidden="true"></i></span><a href="{{ url('/'.$posturl) }}">{{ $storydata->title }}</a></h4>
                                    </div>
                                    @php
                                    $counter++;
                                    @endphp
                                    @else
                                    @break
                                    @endif
                                    @endforeach

                                    <!-- <h4 class="card-title"><span style="color: #ff0000"><i class="fa fa-square me-2" aria-hidden="true"></i></span><a href="">Does Paraphrasing An Essay Help Students To Avoid Plagiarism?</a></h4>
                                        <p class="card-text"><a href="">Sometimes, when a student writes an essay, he/she uses someone else information the same as... </a></p> -->
                            </div>

                            </a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
</section>

<script>
    (adsbygoogle = window.adsbygoogle || []).push({});
</script>
<!-- Blog Details Page end here -->
@endsection