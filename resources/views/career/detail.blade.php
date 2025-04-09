@extends('layouts.career_detail')
@section('title', $storydata->title )
@section('content')

<script type="text/javascript"
    src="https://platform-api.sharethis.com/js/sharethis.js#property=6279fca9c199720019a382be&product=inline-share-buttons"
    async="async"></script>
<div class="single-news-page-area ">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12 post-deatil">
                <div class="row">
                    <div class="view-area">
                        <div class="col-sm-12">
                            <?php /*?><img src="{{ asset('storage')}}/story/thumbnail/{{ $storydata->thumbnail }}"
                                class="img-fluid" /><?php */ ?>

                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="view-area">
                        <div class="col-sm-10">
                            <h3 class="title-bg no-border m-0 no-format">{{ $storydata->title }}</h3>
                        </div>
                        <div class="col-sm-2">
                            <a href="https://validator.w3.org/check?uri={{url()->current()}}" target="_blank"><img
                                    src="http://www.w3.org/Icons/valid-xhtml10" alt="Valid XHTML 1.0!" height="31"
                                    width="88" /></a>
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
                            <span class="author">
                                <a href="">
                                    <div class="author-img"><img
                                            src="{{ asset('storage')}}/author/{{ $storydata->Author->logo }}" /></div>
                                    By: <strong>{{ $storydata->Author->name }}</strong>
                                </a>
                            </span>
                            <span class="date">
                                <i class="fa fa-calendar-check-o" aria-hidden="true"></i>
                                <strong>{{ $storydata->created_at }}</strong>
                            </span>

                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 life-style text-center">
                            <div class="ads">
                                @include('ads.unit1')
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

                @if($storydata->logo!='')

                <div class="single-image">
                    <img src="{{ asset('storage')}}/story/logo/{{ $storydata->logo }}" alt="" style="width: 100%;">
                </div>
                @endif

                <p class="post-deatil" style="text-align:justify;font-size:13px;font-family:Montserrat, sans-serif">
                    {!! $storydata->description !!}
                </p>



                <div class="sharethis-inline-share-buttons"></div>
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <h3 class="title-bg mt-20">Author</h3>
                        <div class="tabbable-panel">
                            <div class="tabbable-line">
                                <ul class="nav nav-tabs ">
                                    <li class="active">

                                        <a href="#tab_default_1" data-toggle="tab"><i class="fa fa-user-o"></i> Bio </a>

                                    </li>
                                </ul>

                                <div class="tab-content">
                                    <div class="tab-pane active" id="tab_default_1">
                                        <div class="author-row">
                                            <div class="author-img">
                                                <div>
                                                    <img
                                                        src="{{ asset('storage')}}/author/{{ $storydata->Author->logo }}" />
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
                        powered by Disqus.</a></noscript>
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
                        @foreach ($faqs as $faq)
                        <div class="faq-item">
                            <h5>
                                {{ $faq->question }}
                                <span class="faq-plus" style="display: none;" onclick="toggleIcon(this)">&plus;</span>
                            </h5>
                            <div class="faq-body" style="font-size: 14px;display: block;">
                                {{ $faq->answer }}
                            </div>
                        </div>
                        <hr>
                        @endforeach
                    </div>
                </div>
            </div>
            <?php
            }
            ?>
            @include('career.sidebar')
        </div>
    </div>
</div>

<script>
(adsbygoogle = window.adsbygoogle || []).push({});
</script>

<!-- Blog Details Page end here -->
@endsection