@extends('front.layouts.master')
@section('title', $job->title.' funding at '. $job->Agency->name .'in '.$job->CountryFundingCountry[0]->Country->name )
@section('meta_keywords', $job->title.' at '.$job->Agency->name .', Funding opportunity in ' .$job->CountryFundingCountry[0]->Country->name. ', ' . $job->Agency->name . ' funding opportunity, '.$job->title. ' funding opportunity with '.$job->Agency->name )
@section('meta_description', 'Funding opportunity is available with '.$job->Agency->name. ' in '. $job->CountryFundingCountry[0]->Country->name .'.' )
@section('content')
<style>
    body,
    .ijobs_listing_left_sidebar_wrapper li,
    p {
        font-size: 14px;
        color: #393939;
        background: #fff !important;
    }

    .ijobs_listing_left_sidebar_wrapper a {
        color: #337ab7;
    }

    .job-txt a {
        color: #337ab7;
    }

    .redir_link {
        text-decoration: underline;
        color: #337ab7;
    }

    .job-box,
    .job-box .job-data {
        border: none !important;
        margin-bottom: 5px;
        background: none;
        box-shadow: none;
    }

    .job-box {
        border-bottom: 1px solid #ededed !important;
    }

    .job-box .job-data .job-top .job-img {
        border: none !important;
        background: none !important;
        margin-right: 20px;
    }

    .job-box.job-details .job-short-desc>div {
        margin-right: 40px;
    }

    .job-box .job-data .job-top h4.inner-job {
        font-size: 21px;
    }

    .job-box .job-data .job-top h4 {
        margin-top: 0 !important;
    }

    .job-box .job-data .job-top .job-img {
        height: 130px;
        width: 130px;
    }

    .ijobs_hiring_heading_wrapper h2:after,
    .ijobs_hiring_heading_wrapper h2:before {
        content: none;
    }

    .ijobs_listing_left_sidebar_wrapper {
        border: none;
        background: none !important;
        box-shadow: none !important;
        border-radius: 3px;
        padding: 0px;
        margin-bottom: 0px !important;
    }

    #st-1 {
        text-align: left;
        margin-top: 20px;
    }

    .side-bar {
        padding: 15px;
        margin-bottom: 15px;
        border: 1px solid #f1f1f1;
        background: none !important;
        border-radius: 5px;
        box-shadow: none !important;
    }

    .side-bar .job-list {
        display: inline-block;
    }

    .side-bar .job-list.article .job-img {
        width: 100%;
        height: 100%;
        min-width: 100%;
        border: none;
        padding: 0 0 8px;
    }

    .side-bar .job-list .job-img img {
        width: 100%;
        align-items: center;
        aspect-ratio: 4 / 2;
    }

    .side-bar .job-list.article .job-data p.tags {
        font-size: 11px;
        line-height: 13px;
        margin: 5px 0;
        color: #3c3c3c;
    }

    .side-bar .job-list.article .job-data p.tags i {
        color: #f00;
        margin-right: 3px;
    }

    .ijobs_first_right_sidebar_main_wrapper,
    .ijobs_listing_left_sidebar_wrapper {
        margin-top: 15px;
        background: none !important;
        box-shadow: none !important;
    }

    iframe,
    #aswift_2_host {
        width: 100% !important;
    }

    .ijobs_job_post_heading_wrapper {
        float: none;
    }

    .ijobs_listing_left_sidebar_wrapper p {
        font-size: 14px;
        line-height: 24px;
        color: #393939;
        text-align: justify !important;
    }

    .ijobs_listing_left_sidebar_wrapper .cc_featured_product_main_wrapper {
        padding-bottom: 0 !important;
    }

    #st-1 {
        margin-top: 0px !important;
    }

    h2 {
        text-transform: capitalize !important;
    }


    #myImg {
        border-radius: 5px;
        cursor: pointer;
        transition: 0.3s;
    }


    body:has(.modal) {
        position: fixed;
    }

    /* The Modal (background) */
    .modal {
        display: none;
        /* Hidden by default */
        position: fixed;
        /* Stay in place */
        z-index: 9999;
        /* Sit on top */
        padding-top: 100px;
        /* Location of the box */
        left: 0;
        top: 0;
        width: 100%;
        /* Full width */
        height: 100%;
        /* Full height */
        overflow: auto;
        /* Fallback color */
        background-color: #3e3e3eb0;
        /* Black w/ opacity */
    }

    /* Modal Content (image) */
    .modal-content {
        margin: auto;
        display: block;
        width: 80%;
        max-width: 700px;
    }

    /* Caption of Modal Image */
    #caption {
        margin: auto;
        display: block;
        width: 80%;
        max-width: 700px;
        text-align: center;
        color: #ccc;
        padding: 10px 0;
        height: 150px;
    }

    /* Add Animation */
    .modal-content,
    #caption {
        -webkit-animation-name: zoom;
        -webkit-animation-duration: 0.6s;
        animation-name: zoom;
        animation-duration: 0.6s;
    }

    @-webkit-keyframes zoom {
        from {
            -webkit-transform: scale(0)
        }

        to {
            -webkit-transform: scale(1)
        }
    }

    @keyframes zoom {
        from {
            transform: scale(0)
        }

        to {
            transform: scale(1)
        }
    }

    /* The Close Button */
    .close {
        position: absolute;
        top: 15px;
        right: 35px;
        color: #fff;
        font-size: 40px;
        font-weight: bold;
        transition: 0.3s;
        opacity: 1;
    }

    .close:hover,
    .close:focus {
        color: #bbb;
        text-decoration: none;
        cursor: pointer;
    }

    .ijobs_main_footer_img_wrapper.my-footer {
        margin-top: 25px;
    }

    .ijobs_bottom_footer_left_cont p {
        background: #f9f9f9 !important;
    }

    /* 100% Image Width on Smaller Screens */
    @media only screen and (max-width: 700px) {
        .modal-content {
            width: 100%;
        }
    }
</style>
<script type="text/javascript" src="https://platform-api.sharethis.com/js/sharethis.js#property=6279fca9c199720019a382be&product=inline-share-buttons" async="async">

</script>

@php
$catarr = array();
foreach ($job->CountryFundingCountry as $key => $value) {

$catarr[] = $value->Country->name;

}

@endphp
<!-- Header Wrapper End -->
<div class="breadcrumb-bg">
    <div class="container">
        <div class=" breadcrumb-div mb-0">
            <div>
                <h4>{{ $job->title }}</h4>
            </div>
            <div>
                <div class="ijobs_tittle_breadcrumb_wrapper">
                    <ul>
                        <li><a href="{{ url('/') }}">Home</a> <i class="fa fa-angle-right"></i></li>
                        <li>Funding Detail </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- jp tittle slider Wrapper Start -->

</div>
<!-- jp tittle slider Wrapper End -->
<!-- jp first sidebar Wrapper Start -->
<div class="ijobs_first_sidebar_main_wrapper">
    <div class="container">
        <div class="row">
            <div class="col-lg-9 col-md-9 col-sm-12 col-xs-12">
                <div class="row g-2">
                    <div class="col-md-12">
                        <div class="job-box job-details">
                            <div class="job-data">
                                <div class="job-top">
                                    <div class="job-img">
                                        <img src="{{ asset('storage')}}/agency/{{ $job->Agency->logo }}" style="max-width: max-content; max-height: 100%;"/>
                                    </div>
                                    <div class="job-txt">
                                        <div>
                                            <h4 class="inner-job">{{ $job->title }}</h4>
                                        </div>
                                        <div class="job-short-desc">
                                            <div>
                                                <p><i class="fa fa-building"></i> {{ $job->Agency->name }}</p>
                                                <p><i class="fa fa-briefcase"></i> Type of work: <span><a class="redir_link" href="{{url('funding?work='.$job->Work->id)}}"> {{ $job->Work->name }} </a></p>
                                                <p><i class="fa fa-map-marker"></i> Relevent Country: <a class="redir_link" href="{{url('funding?country='.$job->CountryFundingCountry[0]->Country->id)}}"> @php echo implode(',',$catarr); @endphp </a></p>
                                                <p><i class="fa fa-calendar"></i> Last Date: <span>{{ $job->closing_date }} </span></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="mt-3">
                            <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-7668498691138814" crossorigin="anonymous"></script>
                            <ins class="adsbygoogle" style="display:block" data-ad-format="fluid" data-ad-layout-key="-gq-1o+1v-6v+j8" data-ad-client="ca-pub-7668498691138814" data-ad-slot="9841858705"></ins>
                            <script>
                                (adsbygoogle = window.adsbygoogle || []).push({});
                            </script>
                        </div>
                        <div class="row">
                            <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">
                                <div class="side-bar">
                                    <div class="row">
                                        @include('ads.unit5')
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-9 col-md-9 col-sm-12 col-xs-12">
                                <div class="ijobs_listing_left_sidebar_wrapper">
                                    <div class="cc_featured_product_main_wrapper">
                                        <div class="ijobs_hiring_heading_wrapper ijobs_job_post_heading_wrapper mb-2">
                                            <h2><span style="color: red; margin-right:6px"><i class="fa fa-align-left" aria-hidden="true"></i></span> Description </h2>
                                        </div>
                                        <div>
                                            <p class="text-justify">{!! $job->description !!}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="ijobs_listing_left_sidebar_wrapper">
                                    <!-- <p class="text-justify">{!! $job->description !!}</p> -->
                                    <div class="sharethis-inline-share-buttons"></div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">
                <div class="ijobs_first_right_sidebar_main_wrapper">
                    <div class="row">
                        {{-- <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="side-bar">
                                <div class="top-bar">
                                    <h3>Premium Jobs</h3>
                                </div>
                                <div class="row">
                                    @includeIf('front.job.paidjob')
                                </div>
                            </div>
                        </div> --}}
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="side-bar">
                                <div class="top-bar">
                                    <!-- <h3>Premium Jobs</h3> -->
                                </div>
                                <div class="row">
                                    @include('ads.unit3')
                                </div>
                            </div>
                        </div>

                        <!-- <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="side-bar">
                                <div class="top-bar">
                                    <h3 class="text-start">Latest Articles</h3>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="article-sld">
                                            @foreach ($popularpost as $popularpostdata)
                                            @php
                                            $posturl1 = "career/".$popularpostdata->StoryType['0']->Type['0']->slug."/".$popularpostdata->slug;

                                            @endphp
                                            <div>
                                                <a href="{{ url('/'.$posturl1) }}">
                                                    <div class="job-list article">
                                                        <div class="job-img">
                                                            <div>
                                                                <img src="{{ asset('storage')}}/story/thumbnail/{{ $popularpostdata->thumbnail }}" />
                                                            </div>
                                                        </div>
                                                        <div class="job-data">
                                                            <h4>{{ $popularpostdata->title }} </h4>
                                                            <p class="tags">
                                                                <span><i class="fa fa-user"></i></span> {{ $popularpostdata->Author->name }}
                                                                <span class="ms-3"><i class="fa fa-calendar"></i></span> {{ $popularpostdata->created_at }}
                                                            </p>
                                                            <p>The following article provides some very specific tips for a....</p>
                                                        </div>
                                                    </div>
                                                </a>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>


                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="ijobs_add_resume_wrapper">
                                <div class="ijobs_add_resume_img_overlay"></div>
                                <div class="ijobs_add_resume_cont">
                                    <img src="{{ asset('assets/images/header/logo2.png')}}" alt="logo" />
                                    <h4>Write for Indevjobs and Get global outreach</h4>
                                    <ul>
                                        <li><a href="#"><i class="fa fa-envelope"></i> editor@indevjobs.org</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div> -->


                        <!-- <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                               <a href="#">
                                <img src="images/add5.jpg" class="img-responsive mt-30"/>
                            </a>
                        </div> -->

                    </div>
                </div>
            </div>
        </div>

    </div>
</div>


<script>
    // Get the modal
    var modal = document.getElementById("myModal");

    // Get the image and insert it inside the modal - use its "alt" text as a caption
    var img = document.getElementById("myImg");
    var modalImg = document.getElementById("img01");
    var captionText = document.getElementById("caption");
    img.onclick = function() {
        modal.style.display = "block";
        modalImg.src = this.src;
        captionText.innerHTML = this.alt;
    }

    // Get the <span> element that closes the modal
    var span = document.getElementsByClassName("close")[0];

    // When the user clicks on <span> (x), close the modal
    span.onclick = function() {
        modal.style.display = "none";
    }
</script>
<!-- jp first sidebar Wrapper End -->
{{-- <script>
     (adsbygoogle = window.adsbygoogle || []).push({});
</script> --}}
@endsection