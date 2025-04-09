@extends('layouts.career_detail')
@section('title', $storydata->title )
@section('content')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://indevjobs.org/public/assets/css/story-detail.css">
<script src="https://platform-api.sharethis.com/js/sharethis.js#property=6279fca9c199720019a382be&product=inline-share-buttons" async="async">
</script>
<style>
    h4 {
        margin: 0px !important;
    }
    .single-news-page-area ul {
    padding: 0 0 15px;
    margin: 0;
}


</style>
<div class="single-news-page-area ">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12 post-deatil">
                <div class="row">
                    <div class="view-area">
                        <div class="col-sm-12">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="view-area">
                        <div class="col-sm-12">
                            <h4 style="font-size: 22px;" class="title-bg no-border m-0 no-format">{{ $storydata->title }}</h4>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="view-area">
                        <div class="col-sm-12">
                        </div>
                    </div>
                </div>
                <div class="share-section">
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 life-style ">
                            <div class="author">
                                <div class="author-img"><img src="{{ asset('storage')}}/author/{{ $storydata->Author->logo }}" alt="author"></div>
                                By: <strong> <a href="">{{ $storydata->Author->name }} </a></strong>
                                <span class="date">
                                    <i class="fa fa-calendar-check-o" aria-hidden="true"></i>
                                    <strong>{{ $storydata->created_at }}</strong>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                
                @if($storydata->logo!='')
                <div class="single-image">
                    <img src="{{ asset('storage')}}/story/logo/{{ $storydata->logo }}" alt="stotyimage" style="width: 100%;">
                </div>
                @endif
                <div style="text-align:justify;font-size:13px;font-family:Montserrat, sans-serif">
                    {!! $storydata->description !!}
                </div>
                <div class="row mt-3">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <h3 class="title">About The Author</h3>
                        <div class="tabbable-panel">
                            <div class="tabbable-line">
                                <ul class="nav nav-tabs ">
                                    <li class="active"> </li>
                                </ul>
                                <div class="tab-content">
                                    <div class="tab-pane active" id="tab_default_1">
                                        <div class="author-row">
                                            <div class="author-img">
                                                <div>
                                                    <img src="{{ asset('storage')}}/author/{{ $storydata->Author->logo }}" alt="author">
                                                </div>
                                            </div>
                                            <div class="author-data">
                                                <h4 class="mb-0">{{ $storydata->Author->name }}</h4>
                                                <p>{!! $storydata->Author->about !!}</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane" id="tab_default_2">
                                        <div class="latest-posts">
                                            <h4>Latest posts by {{ $storydata->Author->name }}
                                                <span class="pull-right"><a href="#">View All</a></span>
                                            </h4>
                                            <ul>
                                                <li><a href="#"> <i class="fa fa-angle-right" aria-hidden="true"></i>How to Find the Right Employees <span> March 14, 2020</span></a></li>
                                                <li><a href="#"><i class="fa fa-angle-right" aria-hidden="true"></i> HowTo Get Ahead Climb The Corporate Ladder <span> March 4,2020</span></a></li>
                                                <li><a href="#"><i class="fa fa-angle-right" aria-hidden="true"></i> 6Reasons Why Employees Lose Motivation <span>December 19,2019</span></a></li>
                                                <li><a href="#"><i class="fa fa-angle-right" aria-hidden="true"></i> 5Technology Careers of The Future <span> November 25,2019</span></a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
                <div id="disqus_thread"></div>
                <script>
                    (function() { // DON'T EDIT BELOW THIS LINE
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
            <?php
            $arrcnt = count($faqs);
            if ($arrcnt > 0) { ?>
                <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
                    <div class="faq-wrapper" style="background-color: #101010">
                        <div class="header1" style="background-color: #101010">
                            <h2>Frequently Asked Questions (FAQ)</h2>
                        </div>
                        <div class="faq-inner">
                            <?php $ab = 0; ?>
                            @foreach ($faqs as $faq)
                            <div class="faq-item">
                                <?php
                                if ($ab == 2) {
                                ?>
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 life-style text-center">
                                        <!-- <div class="ads" style="overflow: hidden"> -->
                                            <!-- @include('ads.unit01') -->
                                        <!-- </div> -->
                                    </div>
                                <?php
                                }
                                ?>
                                <h5 class="h5questions">
                                    {{ $faq->question }}
                                    <span class="faq-plus minus" style="display: block;" onclick="toggleIcon(this)">&minus;</span>
                                </h5>
                                <div class="faq-body" style="font-size: 13px;display: block;">
                                    {{ $faq->answer }}
                                </div>
                            </div>
                            <hr>
                            <?php $ab = $ab + 1; ?>
                            @endforeach
                        </div>
                    </div>
                </div>
            <?php
            }
            ?>
            @include('career.sidebar')
            <div class="col-sm-3 p-5">
                <a href="https://validator.w3.org/check?uri={{url()->current()}}" target="_blank"><img src="http://www.w3.org/Icons/valid-xhtml10" alt="Valid XHTML 1.0!" height="31" width="88"></a>
            </div>
        </div>
    </div>
</div>
<script>
    (adsbygoogle = window.adsbygoogle || []).push({});
</script>
<!-- Blog Details Page end here -->
@endsection