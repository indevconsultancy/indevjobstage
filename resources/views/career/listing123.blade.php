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
          <a class="nav-link active" aria-current="page" href="{{ url('/career12') }}" class="home">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{ url('career12/career-counsel') }}">Career Counsel</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{ url('career12/perspective') }}">Perspective</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{ url('career12/tips-tricks') }}">Tips And Tricks</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{ url('career12/social-innovations') }}">Social Innovations</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{ url('career12/videos') }}">Videos</a>
        </li>
      </ul>

      <!-- <ul>

        <li><a href="{{ url('/career') }}" class="home">Home </a></li>

        <li><a href="{{ url('career/career-counsel') }}">Career Counsel</a></li>

        <li><a href="{{ url('career/tips-tricks') }}">Tips & Tricks</a></li>

        <li><a href="{{ url('career/perspective') }}">Perspective</a></li>

        <li><a href="{{ url('career/social-innovations') }}">Social
            Innovations</a></li>

        <li><a href="{{ url('career/uncategorized') }}">Uncategorized</a></li>

        <li><a href="{{ url('career/videos') }}">Videos</a></li>

      </ul> -->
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
<!-- <section class="container-fluid">
    <div class="container">
        <ul class="breadcrumb"> 
            <li><a href="https://indevjobs.org/career12">Home</a></li>
            <li><a href="https://indevjobs.org/career_list">Career Counsel</a></li>
            <li><a href="https://indevjobs.org/career_list">Top Careers in the IT Sector According to Demand</a></li>
        </ul>
    </div>
</section> -->

<section>
  <div class="container-fluid">
    <div class="container">
      <div class="row g-2">
        <div class="col-sm-12 col-md-9 col-lg-9">
          <div class="card home-card mb-3">
            <div class="ijobs_hiring_heading_wrapper ijobs_job_post_heading_wrapper mt-4 px-3">
              <h2><span style="color: red; margin-right:6px"><i class="fa fa-align-left" aria-hidden="true"></i></span> Career Counsel</h2>
            </div>
            @php
            // Filter the $story collection to include only stories with 'career-counsel' slug
            $careerCounselStories = $story->filter(function($story) {
            // Check if the story has StoryType relationship and it's not empty
            return isset($story->StoryType) && $story->StoryType->isNotEmpty() &&
            // Check if the Type relationship exists and it's not empty
            $story->StoryType->first()->Type->isNotEmpty() &&
            // Check if the slug property exists
            $story->StoryType->first()->Type->first()->slug === 'career-counsel';
            });

            // Get the latest story from the filtered collection
            $latestCareerCounselStory = $careerCounselStories->first();

            // Generate the post URL if the latest story exists
            $posturl = $latestCareerCounselStory ? strtolower("career12/".$latestCareerCounselStory->StoryType->first()->Type->first()->slug."/".$latestCareerCounselStory->slug) : null;
            @endphp

            @if($latestCareerCounselStory)
            <div class="career-card mb-2">
              <div class="row g-0">
                <div class="col-md-8">
                  <div class="card-body px-0">
                    <h4 class="card-title"><a href="{{ url('/'.$posturl) }}">{{ $latestCareerCounselStory->title }}</a></h4>
                    <div class="date-info">
                      <span class="author me-2"><i class="fa fa-user" aria-hidden="true"></i>{{ $latestCareerCounselStory->Author->name }}</span>
                      <span class="date"> <i class="fa fa-calendar" aria-hidden="true"></i> {{ $latestCareerCounselStory->created_at }} </span>
                    </div>
                    <p class="card-text"><a href="">{{ $latestCareerCounselStory->brief_intro }}<span style="color: #24456c">Read More</span> </a></p>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="card-body">
                    @if($latestCareerCounselStory->thumbnail)
                    <img src="{{ asset('storage')}}/story/thumbnail/{{ $latestCareerCounselStory->thumbnail }}" class="img-fluid rounded" alt="...">
                    @else
                    <!-- Placeholder image if thumbnail is not available -->
                    <img src="{{ asset('storage')}}/story/thumbnail/no-img.png" class="img-fluid rounded" alt="No Image Found">
                    @endif
                  </div>
                </div>
              </div>
            </div>
            @endif

            @php
            $counter = 0;
            $skipFirst = true; // Flag to skip the first item
            @endphp

            @foreach ($story as $storydata)
            @php
            $posturl = strtolower("career12/".$storydata->StoryType['0']->Type['0']->slug."/".$storydata->slug);
            @endphp

            @if ($storydata->StoryType['0']->Type['0']->slug === 'career-counsel')
            @if ($skipFirst)
            @php
            $skipFirst = false; // Set the flag to false after skipping the first item
            continue; // Skip the first item
            @endphp
            @endif

            <div class="career-card">
              <h5 class="card-title d-flex"><span style="color: #ff0000"><i class="fa fa-square me-2" aria-hidden="true"></i></span><a href="{{ url('/'.$posturl) }}">{{ $storydata->title }}</a></h5>
            </div>

            @php
            $counter++;
            @endphp

            @if ($counter >= 3)
            @break // Stop the loop after displaying the required number of items
            @endif
            @endif
            @endforeach
            <div class="col-lg-12 col-sm-12">
              <div class="d-flex justify-content-end">
                <a class="hvr-bounce-to-right read-more mt-0" href="{{ url('career12/career-counsel') }}">See All >></a>
              </div>
            </div>
          </div>

          <div class=" googleAd">
            <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-7668498691138814" crossorigin="anonymous"></script>
            <ins class="adsbygoogle" style="display:block; text-align:center;" data-ad-layout="in-article" data-ad-format="fluid" data-ad-client="ca-pub-7668498691138814" data-ad-slot="9400921295"></ins>
            <script>
              (adsbygoogle = window.adsbygoogle || []).push({});
            </script>
          </div>

          <div class="row g-0 mt-3">
            <div class="col-lg-6 col-md-6 col-sm-12  mb-2">
              <div class="card home-card h-100 fix-card text-dark">
                <div class="ijobs_hiring_heading_wrapper ijobs_job_post_heading_wrapper mt-2 px-2">
                  <h2><span style="color: red; margin-right:6px"><i class="fa fa-align-left" aria-hidden="true"></i></span> Perspective </h2>
                </div>
                @php
                $counter = 0;
                @endphp

                @foreach ($story as $storydata)
                @php
                $posturl = strtolower("career12/".$storydata->StoryType['0']->Type['0']->slug."/".$storydata->slug);
                @endphp

                @if ($storydata->StoryType['0']->Type['0']->slug === 'perspective')
                @if ($counter < 5) <div class="career-card">
                  <h5 class="card-title d-flex "><span style="color: #ff0000"><i class="fa fa-square me-2" aria-hidden="true"></i></span><a href="{{ url('/'.$posturl) }}">{{ $storydata->title }}</a></h5>
              </div>
              @php
              $counter++;
              @endphp
              @else
              @break
              @endif
              @endif
              @endforeach

              <!-- <div class="career-card">
                <h5 class="card-title d-flex"><span style="color: #ff0000"><i class="fa fa-square me-2" aria-hidden="true"></i></span><a href="">Decoding the Boss</a></h5>
              </div>

              <div class="career-card">
                <h5 class="card-title d-flex"><span style="color: #ff0000"><i class="fa fa-square me-2" aria-hidden="true"></i></span><a href="">Volunteering in a Developing Country – Bangladesh Experience</a></h5>
              </div>

              <div class="career-card">
                <h5 class="card-title d-flex"><span style="color: #ff0000"><i class="fa fa-square me-2" aria-hidden="true"></i></span><a href="">Internship, work and cultural experience in Cambodia</a></h5>
              </div>

              <div class="career-card">
                <h5 class="card-title d-flex"><span style="color: #ff0000"><i class="fa fa-square me-2" aria-hidden="true"></i></span><a href="">What goes around, comes around: Experience from sub-Saharan Africa</a></h5>
              </div>

              <div class="career-card">
                <h5 class="card-title d-flex"><span style="color: #ff0000"><i class="fa fa-square me-2" aria-hidden="true"></i></span><a href="">Intercultural Learning for Sustainable Development</a></h5>
              </div>  -->
              <div class="col-lg-12 col-sm-12 fix-btn">
                <div class="d-flex justify-content-end">
                  <a class="hvr-bounce-to-right read-more mt-0  text-center" href="{{ url('career12/perspective') }}">See All >></a>
                </div>
              </div>
            </div>
          </div>

          <div class="col-lg-6 col-md-6 col-sm-12 mb-2">
            <div class="card home-card h-100 fix-card">
              <div class="ijobs_hiring_heading_wrapper ijobs_job_post_heading_wrapper mt-2 px-3">
                <h2><span style="color: red; margin-right:6px"><i class="fa fa-align-left" aria-hidden="true"></i></span> Tips and Tricks </h2>
              </div>
              @php
              $counter = 0;
              $foundTipsTricks = false;
              @endphp

              @foreach ($story as $storydata1)
              @php
              $posturl = strtolower("career12/".$storydata1->StoryType->first()->Type->first()->slug."/".$storydata1->slug);
              @endphp

              @if ($storydata1->StoryType->first()->Type->first()->slug === 'tips-tricks')
              @if ($counter < 5) <div class="career-card">
                <h5 class="card-title d-flex "><span style="color: #ff0000"><i class="fa fa-square me-2" aria-hidden="true"></i></span><a href="{{ url('/'.$posturl) }}">{{ $storydata1->title }}</a></h5>
            </div>
            @php
            $counter++;
            $foundTipsTricks = true;
            @endphp
            @else
            @break
            @endif
            @endif
            @endforeach

            @if (!$foundTipsTricks)
            <img src="https://img.freepik.com/free-vector/flat-design-no-data-illustration_23-2150527130.jpg?w=740" alt="" width="100%">
            @endif

            <div class="col-lg-12 col-sm-12 fix-btn">
              <div class="d-flex justify-content-end ">
                <a class="hvr-bounce-to-right read-more mt-0  text-center" href="{{ url('career12/tips-tricks') }}">See All >></a>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>

    <div class="col-12">
      <div class="card home-card my-3">
        <div class="ijobs_hiring_heading_wrapper ijobs_job_post_heading_wrapper mt-4 px-3">
          <h2><span style="color: red; margin-right:6px"><i class="fa fa-align-left" aria-hidden="true"></i></span> Social Innovations </h2>
        </div>
        @php
        // Filter the $story collection to include only stories with 'career-counsel' slug
        $careerCounselStories = $story->filter(function($story) {
        // Check if the story has StoryType relationship and it's not empty
        return isset($story->StoryType) && $story->StoryType->isNotEmpty() &&
        // Check if the Type relationship exists and it's not empty
        $story->StoryType->first()->Type->isNotEmpty() &&
        // Check if the slug property exists
        $story->StoryType->first()->Type->first()->slug === 'social-innovations';
        });

        // Get the latest story from the filtered collection
        $latestCareerCounselStory = $careerCounselStories->first();

        // Generate the post URL if the latest story exists
        $posturl = $latestCareerCounselStory ? strtolower("career12/".$latestCareerCounselStory->StoryType->first()->Type->first()->slug."/".$latestCareerCounselStory->slug) : null;
        @endphp


        @if($latestCareerCounselStory)
        <div class="career-card mb-2">
          <div class="row g-0">
            <div class="col-md-8">
              <div class="card-body px-0">
                <h4 class="card-title"><a href="{{ url('/'.$posturl) }}">{{ $latestCareerCounselStory->title }}</a></h4>
                <div class="date-info">
                  <span class="author me-2"><i class="fa fa-user" aria-hidden="true"></i>{{ $latestCareerCounselStory->Author->name }}</span>
                  <span class="date"> <i class="fa fa-calendar" aria-hidden="true"></i> {{ $latestCareerCounselStory->created_at }} </span>
                </div>
                <p class="card-text">
                  <a href="">
                    @php
                    $brief_intro = $latestCareerCounselStory->brief_intro;
                    $max_length = 100; // Maximum length of the displayed text
                    if (strlen($brief_intro) > $max_length) {
                    $brief_intro = substr($brief_intro, 0, $max_length) . '...'; // Truncate text if it exceeds the maximum length
                    }
                    echo $brief_intro;
                    @endphp
                    <span style="color: #24456c">Read More</span>
                  </a>
                </p>
              </div>
            </div>
            <div class="col-md-4">
              <div class="card-body">
                @if($latestCareerCounselStory->thumbnail)
                <img src="{{ asset('storage')}}/story/thumbnail/{{ $latestCareerCounselStory->thumbnail }}" class="img-fluid rounded" alt="...">
                @else
                <!-- Placeholder image if thumbnail is not available -->
                <img src="{{ asset('storage')}}/story/thumbnail/no-img.png" class="img-fluid rounded" alt="...">
                @endif
              </div>
            </div>
          </div>
        </div>
        @endif

        @php
        $countersocal = 0;
        $skipFirstsocal = true;
        @endphp

        @foreach ($story as $storydata)
        @php
        $posturl = strtolower("career12/".$storydata->StoryType['0']->Type['0']->slug."/".$storydata->slug);
        @endphp

        @if ($storydata->StoryType['0']->Type['0']->slug === 'social-innovations')
        @if ($skipFirstsocal)
        @php
        $skipFirstsocal = false;
        continue;
        @endphp
        @endif

        <div class="career-card">
          <h5 class="card-title d-flex"><span style="color: #ff0000"><i class="fa fa-square me-2" aria-hidden="true"></i></span><a href="">{{ $storydata->title }}</a></h5>
        </div>

        @php
        $countersocal++;
        @endphp

        @if ($countersocal >= 3)
        @break
        @endif
        @endif
        @endforeach

        <div class="col-lg-12 col-sm-12">
          <div class="d-flex justify-content-end">
            <a class="hvr-bounce-to-right read-more mt-0" href="{{ url('career12/social-innovations') }}">See All >></a>
          </div>
        </div>

      </div>
    </div>
  </div>

  <div class="col-sm-12 col-md-3 col-lg-3">
    <div class="home-card p-0">
      <div class="row justify-content-end">
        @include('ads.unit4')
      </div>
    </div>

    <div class="col-12">
      <div class="card home-card mb-3 mt-2">
        <div class="ijobs_hiring_heading_wrapper ijobs_job_post_heading_wrapper mt-2">
          <h2><span style="color: red; margin-right:6px"><i class="fa fa-align-left" aria-hidden="true"></i></span> Videos</h2>
        </div>
        @foreach ($story as $storydata)
        @php
        // Generating post URL based on story type and slug
        $posturl = strtolower("career12/".$storydata->StoryType['0']->Type['0']->slug."/".$storydata->slug);
        @endphp

        @if ($storydata->StoryType['0']->Type['0']->slug === 'videos')
        <div class="career-card p-0">
          <div class="video-gallery">
            <div class="gallery-item ">
              <img src="{{ asset('storage')}}/story/thumbnail/{{ $storydata->thumbnail }}" alt="Mount Rainier" class="img-fluid">
              <div class="gallery-item-caption">
                <h6 class="text-white"><a class="text-white" href="{{ url('/'.$posturl) }}">{{ $storydata->title }}</a></h6>
                <div class="date-info">
                  <span class="author me-0"><i class="fa fa-user" aria-hidden="true"></i>{{ $storydata->Author->name }}</span>
                  <span class="date"> <i class="fa fa-calendar" aria-hidden="true"></i>{{ $storydata->created_at }}</span>
                </div>
                <a href="{{ url('/'.$posturl) }}">
                  <!-- <i class="fa fa-link"></i>              -->
              </div>
            </div>
          </div>
        </div>
        @endif
        @endforeach
        <div class="col-lg-12 col-sm-12">
          <div class="d-flex justify-content-end">
            <a class="hvr-bounce-to-right read-more mt-0 text-center" href="{{ url('career12/videos') }}">See All >></a>
          </div>
        </div>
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

  </div>
  </div>
</section>

{{-- <script>
     (adsbygoogle = window.adsbygoogle || []).push({});
</script> --}}
<!-- Blog Details Page end here -->
@endsection