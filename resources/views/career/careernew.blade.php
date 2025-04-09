@extends('layouts.careernew')
@section('title', $storydata->title )
@section('content')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://indevjobs.org/public/assets/css/story-detail.css">

<script src="https://platform-api.sharethis.com/js/sharethis.js#property=6279fca9c199720019a382be&product=inline-share-buttons" async="async">
</script>
<!--
<style>

    .imagewrap {
        float: right;
        padding: 14px;
    }

    .imagewrapleft {
        float: left;
        padding: 14px;
    }
    img{
    float: right;
}

    .faq-item {
        margin: 0;
        padding: 0;
    }
.title-bg.no-format, .title-bg.no-format a {
   
    font-family: Montserrat, sans-serif !important;
    
    
}

    .h5questions {
        margin: 0;
        font-size: 14px;
        font-family: Montserrat, sans-serif !important;
        line-height: 1.2;
        margin-bottom: 9px;
    }
p{
	font-family: Montserrat, sans-serif !important;
	font-size: 13px !important;
	line-height: 23px !important; 
   color: #0b0a06 !important;
}
span{
	font-family: Montserrat, sans-serif !important;
	font-size: 13px !important;
	line-height: 23px !important; 
   color: #0b0a06 !important;
}
    .faq-body {
        margin: 0;
        padding: 0;
        font-size: 13px;
        font-family: Montserrat, sans-serif !important;
        line-height: 1.4;
        display: none;
        /* Initially hide the answer */
    }

    /* Add space between FAQ items (optional) */
    hr {
        margin: 10px 0;
    }
</style>
-->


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
                            <h3 class="title-bg no-border m-0 no-format">{{ $storydata->title }}</h3>
                        </div>
                        <!-- <div class="col-sm-2">
                            <a href="https://validator.w3.org/check?uri={{url()->current()}}" target="_blank"><img src="http://www.w3.org/Icons/valid-xhtml10" alt="Valid XHTML 1.0!" height="31" width="88" ></a>
                        </div> -->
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

                                <!--  <a href="" >
                                    <div class="author-img"><img src="{{ asset('storage')}}/author/{{ $storydata->Author->logo }}" /></div>
                                    By: <strong>{{ $storydata->Author->name }}</strong>
                                </a>-->


                                <div class="author-img"><img src="{{ asset('storage')}}/author/{{ $storydata->Author->logo }}" alt="author"></div>
                                By: <strong> <a href="">{{ $storydata->Author->name }} </a></strong>

                                <span class="date">
                                    <i class="fa fa-calendar-check-o" aria-hidden="true"></i>
                                    <strong>{{ $storydata->created_at }}</strong>
                                </span>



                            </div>


                        </div>


                        <!-- <?php ?><div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 ">

                            <div class="share-section2 text-right">

                                <div class="row">

                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12"> -->

                        <!-- <span> Share on : </span> -->

                        <!-- <div class="sharethis-inline-share-buttons"></div> -->

                        <!-- <div class="sharethis-inline-share-buttons"></div> -->

                        <!-- <ul class="share-link social-share">

                                            <li class="hvr-bounce-to-right"><a href="#" class=""> <i class="fa fa-whatsapp" aria-hidden="true"></i></a></li>

                                            <li class="hvr-bounce-to-right"><a href="#" class=""> <i class="fa fa-envelope" aria-hidden="true"></i></a></li>

                                            <li class="hvr-bounce-to-right"><a href="#" class=""> <i class="fa fa-facebook" aria-hidden="true"></i></a></li>

                                            

                                            <li class="hvr-bounce-to-right"><a href="#"><i class="fa fa-linkedin" aria-hidden="true"></i></a></li>

                                            <li class="hvr-bounce-to-right"><a href="#"><i class="fa fa-twitter" aria-hidden="true"></i></a></li>

                                            <li class="hvr-bounce-to-right"><a href="#"><i class="fa fa-instagram" aria-hidden="true"></i></a></li>

                                            

                                        </ul> -->
                        <!-- 
                                    </div>

                                </div>

                            </div>

                        </div><?php ?>*/ -->

                    </div>

                </div>
                @include('ads.unit01')
                @if($storydata->logo!='')

                <div class="single-image">
                    <img src="{{ asset('storage')}}/story/logo/{{ $storydata->logo }}" alt="stotyimage" style="width: 100%;">
                </div>
                @endif


                <div style="text-align:justify;font-size:13px;font-family:Montserrat, sans-serif">
                    {!! $storydata->description !!}
                </div>


                <!-- <div class="sharethis-inline-share-buttons"></div> -->
                <div class="row mt-3">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <h3 class="title">About The Author</h3>
                        <div class="tabbable-panel">
                            <div class="tabbable-line">
                                <ul class="nav nav-tabs ">
                                    <li class="active">

                                        <!-- <a href="#tab_default_1" data-toggle="tab"><i class="fa fa-user-o"></i> Bio </a> -->

                                    </li>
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

                                                <li><a href="#"> <i class="fa fa-angle-right" aria-hidden="true"></i>
                                                        How to Find the Right Employees <span> March 14, 2020</span></a>
                                                </li>
                                                <li><a href="#"><i class="fa fa-angle-right" aria-hidden="true"></i> How
                                                        To Get Ahead Climb The Corporate Ladder <span> March 4,
                                                            2020</span></a></li>
                                                <li><a href="#"><i class="fa fa-angle-right" aria-hidden="true"></i> 6
                                                        Reasons Why Employees Lose Motivation <span>December 19,
                                                            2019</span></a></li>
                                                <li><a href="#"><i class="fa fa-angle-right" aria-hidden="true"></i> 5
                                                        Technology Careers of The Future <span> November 25,
                                                            2019</span></a></li>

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
                                        <div class="ads" style="overflow: hidden">
                                            @include('ads.unit1')
                                        </div>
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