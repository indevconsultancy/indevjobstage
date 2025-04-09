@extends('front.layouts.master')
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


<!-- tab-menu -->
<nav class="navbar navbar-expand-lg navbar-light bg-light-gray mt-3">
    <div class="container-fluid">
        <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse" data-bs-target="#navbarScroll" aria-controls="navbarScroll" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse py-1" id="navbarScroll">
            <ul class="navbar-nav me-auto my-2 my-lg-0 navbar-nav-scroll">
                <li class="nav-item">
                    <a class="nav-link " aria-current="page" href="https://indevjobs.org/career12">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="https://indevjobs.org/career_list">Career Counsel</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="https://indevjobs.org/perspective">Perspective</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="https://indevjobs.org/tips-tricks">Tips And Tricks</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="https://indevjobs.org/social-innovations">Social Innovations</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="https://indevjobs.org/videos?page=2">Videos</a>
                </li>
            </ul>
            <form id="searchForm" method="GET" class="d-flex justify-content-end ">
                <div class="input-group input-group-search">
                    <input type="text" class="form-control input-search search-story" placeholder="Search here..." name="h_search" value="">
                    <div class="input-group-append">
                        <button class="btn btn-outline-secondary btn-dark text-white rounded-end rounded-0 px-3 " type="submit"><i class=" fa fa-search" aria-hidden="true"></i></button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</nav>
<!-- menu closed -->

<section class="container-fluid">
    <div class="container">
        <ul class="breadcrumb">
            <li><a href="https://indevjobs.org/career12">Home</a></li>
            <li><a href="https://indevjobs.org/career_list">Career Counsel</a></li>
        </ul>
    </div>
</section>

<section>
    <div class="container-fluid">
        <div class="container">
            <div class="row g-2">

                <div class="col-sm-12 col-md-9 col-lg-9">
                    <div class="">
                        <div class="ijobs_hiring_heading_wrapper ijobs_job_post_heading_wrapper mt-4">
                            <h2><span style="color: red; margin-right:6px"><i class="fa fa-align-left" aria-hidden="true"></i></span> Career Counsel </h2>
                        </div>
                        @php
                        $careerCounselStories = $story->filter(function($story) {
                        return $story->StoryType->first()->Type->first()->slug === 'social-innovations';
                        });

                        $latestCareerCounselStory = $careerCounselStories->first();

                        if($latestCareerCounselStory) {
                        $posturl = strtolower("career/".$latestCareerCounselStory->StoryType->first()->Type->first()->slug."/".$latestCareerCounselStory->slug);
                        }
                        @endphp

                        @if($latestCareerCounselStory)
                        <div class=" googleAd">
                            <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-7668498691138814" crossorigin="anonymous"></script>
                            <ins class="adsbygoogle" style="display:block; text-align:center;" data-ad-layout="in-article" data-ad-format="fluid" data-ad-client="ca-pub-7668498691138814" data-ad-slot="9400921295"></ins>
                            <script>
                                (adsbygoogle = window.adsbygoogle || []).push({});
                            </script>
                        </div>
                    </div>
                    <div class="row">
                        @foreach ($story as $storydata)
                        @php
                        $posturl = strtolower("career/".$storydata->StoryType['0']->Type['0']->slug."/".$storydata->slug);
                        @endphp
                        @if ($storydata->StoryType['0']->Type['0']->slug === 'social-innovations')
                        <div class="col-sm-12 col-md-12">
                            <div class="card home-card  COUNSEL mb-3">
                                <div class="row g-0">
                                    <div class="col-md-4">
                                        @if($storydata->thumbnail)
                                        <img src="{{ asset('storage')}}/story/thumbnail/{{ $storydata->thumbnail }}" class="img-fluid rounded" alt="...">
                                        @else
                                        <!-- Placeholder image if thumbnail is not available -->
                                        <img src="{{ asset('storage')}}/story/thumbnail/no-img.png" class="img-fluid rounded" alt="No Image Found">
                                        @endif
                                    </div>
                                    <div class="col-md-8">
                                        <div class="card-body">
                                            <h4 class="card-title"><a href="{{ url('/'.$posturl) }}">{{ $storydata->title }}</a></h4>
                                            <div class="date-info">
                                                <span class="author me-2"><i class="fa fa-user" aria-hidden="true"></i>{{ $storydata->Author->name }}</span>
                                                <span class="date"> <i class="fa fa-calendar" aria-hidden="true"></i> {{ $storydata->created_at }} </span>
                                            </div>
                                            <p class="card-text"><a href="">{{ $storydata->brief_intro }}</a></p>
                                            <a class="hvr-bounce-to-right read-more mt-0" href="{{ url('/'.$posturl) }}">Read More</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                        @endforeach
                    </div>
                    @endif

                </div>
            </div>


            <div class="col-sm-12 col-md-3 col-lg-3 px-0">

                <div class="home-card p-0">
                    <div class="row justify-content-end">
                        @include('ads.unit4')
                    </div>
                </div>

                <div class="col-12">
                    <div class="ijobs_add_resume_wrapper mt-3">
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

                <div class="home-card p-0">
                    <div class="row justify-content-end">
                        @include('ads.unit4')
                    </div>
                </div>

            </div>
        </div>
        <div class="row">
            <div class="col-lg-9 col-md-9 col-sm-12 col-xs-12">
                <!-- <div class="pagination-area mb-25">
                        <ul>
                            <li><a href=""><i class="fa fa-angle-left" aria-hidden="true"></i></a></li>
                            <li><a class="button secondary owl_nav" href="">1</a></li>
                            <li class="active"><a class="button secondary owl_nav active" href=" ">2</a></li>
                            <li><a class="button secondary owl_nav" href="">3</a></li>
                            <li><a class="button secondary owl_nav" href="">4</a></li>
                            <li><a class="button secondary owl_nav" href="">5</a></li>
                            <li><a class="button secondary owl_nav" href="">6</a></li>
                            <li><a class="button secondary owl_nav" href="">7</a></li>
                            <li><a class="button secondary owl_nav" href="">8</a></li>
                            <li><a class="button secondary owl_nav" href="">9</a></li>
                            <li><a href=""><i class="fa fa-angle-right" aria-hidden="true"></i></a></li>
                        </ul>
                    </div> -->
                {{ $story->appends(request()->except('page'))->links('vendor.pagination.careerpagination') }}

            </div>
        </div>
    </div>
    </div>
    </div>

</section>




<!-- Blog Details Page end here -->
@endsection