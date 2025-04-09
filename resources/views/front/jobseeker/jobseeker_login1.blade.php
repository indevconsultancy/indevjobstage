@extends('front.layouts.master')
@section('title')Looking for Job, Consulting Opportunity or Internship in Development Sector ? Signup | indevjobs.org @endsection
@section('meta_description')Indevjobs provides a unique platform for the development sector professionals and the aspirant to create their profile and upload the CV. @endsection
@section('content')
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/new-login.css')}}" />
<!-- <link rel="stylesheet" href="https://kenwheeler.github.io/slick/slick/slick.css">
<link rel="stylesheet" href="https://kenwheeler.github.io/slick/slick/slick-theme.css"> -->
<style>
    .itening img {
        margin-top: 8px;
        vertical-align: middle;
        border-radius: 11px;
        margin: 12px;
    }

    @media screen and (max-width: 800px) {
        .itening {
            flex: 50%;
            max-width: 50%;
        }
    }

    @media screen and (max-width: 600px) {
        .itening {
            flex: 100%;
            max-width: 100%;
        }
    }

    .slider {
        padding: 110px 25px;
    }

    .banner-slider .slider .row {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .setion .card-body {
        padding: 57px;
    }

    .setion .card-header {
        padding: 27px;

    }

    .our-clients {
        background: #e3d5d5;
        padding: 10px 0px;
        position: relative;
    }
</style>

<section class="banner">

    <div class="banner-slider">
        <div class="container-fluid">
            <div class="slider">
                <div class="row">
                    <div class="col-6">
                        <div class="itening">
                            <img src="https://images.pexels.com/photos/3184465/pexels-photo-3184465.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1" width="300px" alt="jjj">
                            <!-- owl-stage -->

                            <img src="https://images.pexels.com/photos/7433875/pexels-photo-7433875.jpeg?auto=compress&cs=tinysrgb&w=600&lazy=load" width="300px" alt="jjj">
                            <!-- owl-stage -->

                            <img src="https://images.pexels.com/photos/7644007/pexels-photo-7644007.jpeg?auto=compress&cs=tinysrgb&w=600&lazy=load" width="300px" alt="jjj">
                            <!-- <img src="https://images.pexels.com/photos/7644007/pexels-photo-7644007.jpeg?auto=compress&cs=tinysrgb&w=600&lazy=load" width="300px" alt="jjj"> -->
                        </div>
                    </div>


                    <div class="col-6">
                        <div class="setion">
                            <div class="card">
                                <div class="card-header">
                                    <h4>Login</h4>
                                </div>
                                <div class="card-body">
                                    <form method="POST" action="{{ route('login') }}" class="post-form" id="lgform">
                                        @csrf
                                        <div class="form-group row">
                                            <div class="col-md-12">
                                                <!--<label class="label">Email ID<span class="text-danger">*</span></label>-->
                                                <input type="text" class="form-control" name="email" placeholder="Enter User Id" value="{{ old('email') }}" required>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <div class="col-md-12">
                                                <!--<label class="label">Password<span class="text-danger">*</span></label>-->
                                                <input type="Password" name="password" class="form-control" placeholder="Enter Password" required>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <div class="col-md-6">
                                                <div class="" style="">
                                                    <!--<label class="label"> <span class="text-danger"></span></label>-->
                                                    <input id="captcha" type="text" class="form-control" placeholder="Enter Captcha" name="captcha" style="margin-bottom: 10px;">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <!--<label class="label">  <span class="text-danger"></span></label>-->
                                                <div class="captcha my-captcha" id="captcha_img">
                                                    <span id="newcaptcha"><img src="{{url('captchaImage')}}" /></span>
                                                    <button type="button" class="btn btn-danger" id="refreshcaptcha">
                                                        ↻
                                                    </button>
                                                </div>
                                            </div>

                                        </div>

                                        <div class="form-group row submit-div">
                                            <div class="col-md-12 text-center">
                                                <input type="submit" value="Login Now" class="submit-button my-submit">
                                            </div>
                                            <div class="col-md-12">
                                                <div class="text-right fpass">
                                                    @if (Route::has('password.request'))
                                                    <a href="{{ route('password.request') }}">{{ __('Forgot Password?') }}</a>
                                                    @endif
                                                </div>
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

    </div>



    <div class="clearfix"></div>
</section>

<section class="our-clients">
    <div class="container">
        <div class="row">
            <div class="col-3"></div>
            <div class="col-sm-9">

                <section class="partner-slider1">

                    <div class="group">
                        <div class="item">
                            <a rel="nofollow" href="https://www.usief.org.in/" target="_blank"><img src="https://indevjobs.org/public/assets/images/content/client-1.jpeg" class="img-fluid" alt=""></a>
                        </div>
                    </div>
                    <div class="group">
                        <div class="item">
                            <a rel="nofollow" href="https://www.roomtoread.org/" target="_blank"><img src="https://indevjobs.org/public/assets/images/content/client-2.jpeg" class="img-fluid" alt=""></a>
                        </div>
                    </div>
                    <div class="group">
                        <div class="item">
                            <a rel="nofollow" href="https://www.amanikids.org/" target="_blank"><img src="https://indevjobs.org/public/assets/images/content/client-3.1.png" class="img-fluid" alt=""></a>
                        </div>
                    </div>
                    <div class="group">
                        <div class="item">
                            <a rel="nofollow" href="https://asiacleanenergycoalition.com/en/" target="_blank"><img src="https://indevjobs.org/public/assets/images/content/client-4.1.png" class="img-fluid" alt=""></a>
                        </div>
                    </div>
                    <div class="group">
                        <div class="item">
                            <a rel="nofollow" href="https://www.climatecatalyst.org/" target="_blank"><img src="https://indevjobs.org/public/assets/images/content/client-5.1.png" class="img-fluid" alt=""></a>
                        </div>
                    </div>
                    <div class="group">
                        <div class="item">
                            <a rel="nofollow" href="http://www.cleoresearch.org/en/" target="_blank"><img src="https://indevjobs.org/public/assets/images/content/client-6.jpg" class="img-fluid" alt=""></a>
                        </div>
                    </div>
                    <div class="group">
                        <div class="item">
                            <a rel="nofollow" href="https://www.cpintl.org/" target="_blank"><img src="https://indevjobs.org/public/assets/images/content/client-7.2.png" class="img-fluid" alt=""></a>
                        </div>
                    </div>
                    <div class="group">
                        <div class="item">
                            <a rel="nofollow" href="https://ewmi.org/" target="_blank"><img src="https://indevjobs.org/public/assets/images/content/client-8.1.png" class="img-fluid" alt=""></a>
                        </div>
                    </div>
                    <div class="group">
                        <div class="item">
                            <a rel="nofollow" href="https://ember-climate.org/" target="_blank"><img src="https://indevjobs.org/public/assets/images/content/client-9.1.png" class="img-fluid" alt=""></a>
                        </div>
                    </div>
                    <div class="group">
                        <div class="item">
                            <a rel="nofollow" href="https://www.edf.org/" target="_blank"><img src="https://indevjobs.org/public/assets/images/content/client-10.1.png" class="img-fluid" alt=""></a>
                        </div>
                    </div>
                    <div class="group">
                        <div class="item">
                            <a rel="nofollow" href="https://www.cbgaindia.org/" target="_blank"><img src="https://indevjobs.org/public/assets/images/content/client-11.1.png" class="img-fluid" alt=""></a>
                        </div>
                    </div>
                    <div class="group">
                        <div class="item">
                            <a rel="nofollow" href="https://fzs.org/en/" target="_blank"><img src="https://indevjobs.org/public/assets/images/content/client-12.jpg" class="img-fluid" alt=""></a>
                        </div>
                    </div>
                    <div class="group">
                        <div class="item">
                            <a rel="nofollow" href="https://www.giz.de/en/html/index.html" target="_blank"><img src="https://indevjobs.org/public/assets/images/content/client-13.jpg" class="img-fluid" alt=""></a>
                        </div>
                    </div>
                    <div class="group">
                        <div class="item">
                            <a rel="nofollow" href="https://www.greenpeace.org/india/en/" target="_blank"><img src="https://indevjobs.org/public/assets/images/content/client-14.1.png" class="img-fluid" alt=""></a>
                        </div>
                    </div>
                    <div class="group">
                        <div class="item">
                            <a rel="nofollow" href="https://www.idea.int/" target="_blank"><img src="https://indevjobs.org/public/assets/images/content/client-15.jpg" class="img-fluid" alt=""></a>
                        </div>
                    </div>
                    <div class="group">
                        <div class="item">
                            <a rel="nofollow" href="https://www.iri.org/" target="_blank"><img src="https://indevjobs.org/public/assets/images/content/client-16.jpg" class="img-fluid" alt=""></a>
                        </div>
                    </div>
                    <div class="group">
                        <div class="item">
                            <a rel="nofollow" href="https://justassociates.org/" target="_blank"><img src="https://indevjobs.org/public/assets/images/content/client-17.1.png" class="img-fluid" alt=""></a>
                        </div>
                    </div>
                    <div class="group">
                        <div class="item">
                            <a rel="nofollow" href="https://jiyan.org/" target="_blank"><img src="https://indevjobs.org/public/assets/images/content/client-18.1.png" class="img-fluid" alt=""></a>
                        </div>
                    </div>
                    <div class="group">
                        <div class="item">
                            <a rel="nofollow" href="https://junxion.com/" target="_blank"><img src="https://indevjobs.org/public/assets/images/content/client-19.jpg" class="img-fluid" alt=""></a>
                        </div>
                    </div>
                    <div class="group">
                        <div class="item">
                            <a rel="nofollow" href="https://movingworlds.org/" target="_blank"><img src="https://indevjobs.org/public/assets/images/content/client-20.1.png" class="img-fluid" alt=""></a>
                        </div>
                    </div>
                    <div class="group">
                        <div class="item">
                            <a rel="nofollow" href="https://www.wcs.org/" target="_blank"><img src="https://indevjobs.org/public/assets/images/content/client-21.1.png" class="img-fluid" alt=""></a>
                        </div>
                    </div>
                    <div class="group">
                        <div class="item">
                            <a rel="nofollow" href="https://www.nationalityforall.org/" target="_blank"><img src="https://indevjobs.org/public/assets/images/content/client-22.1.png" class="img-fluid" alt=""></a>
                        </div>
                    </div>
                    <div class="group">
                        <div class="item">
                            <a rel="nofollow" href="https://priceofoil.org/" target="_blank"><img src="https://indevjobs.org/public/assets/images/content/client-23.1.png" class="img-fluid" alt=""></a>
                        </div>
                    </div>
                    <div class="group">
                        <div class="item">
                            <a rel="nofollow" href="https://www.opendoors.org/en-US/" target="_blank"><img src="https://indevjobs.org/public/assets/images/content/client-24.1.png" class="img-fluid" alt=""></a>
                        </div>
                    </div>
                    <div class="group">
                        <div class="item">
                            <a rel="nofollow" href="https://www.zoa-international.com/" target="_blank"><img src="https://indevjobs.org/public/assets/images/content/client-25.1.png" class="img-fluid" alt=""></a>
                        </div>
                    </div>
                    <div class="group">
                        <div class="item">
                            <a rel="nofollow" href="https://dorcas.org/south-sudan/dorcas-and-zoa-merge-country-offices-in-south-sudan/" target="_blank"><img src="https://indevjobs.org/public/assets/images/content/client-26.1.png" class="img-fluid" alt=""></a>
                        </div>
                    </div>
                    <div class="group">
                        <div class="item">
                            <a rel="nofollow" href="https://www.pactworld.org/country/thailand" target="_blank"><img src="https://indevjobs.org/public/assets/images/content/client-27.jpg" class="img-fluid" alt=""></a>
                        </div>
                    </div>
                    <div class="group">
                        <div class="item">
                            <a rel="nofollow" href="https://www.path.org/" target="_blank"><img src="https://indevjobs.org/public/assets/images/content/client-28.1.png" class="img-fluid" alt=""></a>
                        </div>
                    </div>
                    <div class="group">
                        <div class="item">
                            <a rel="nofollow" href="https://www.rti.org/" target="_blank"><img src="https://indevjobs.org/public/assets/images/content/client-29.jpg" class="img-fluid" alt=""></a>
                        </div>
                    </div>
                    <div class="group">
                        <div class="item">
                            <a rel="nofollow" href="https://plan-international.org/" target="_blank"><img src="https://indevjobs.org/public/assets/images/content/client-30.1.png" class="img-fluid" alt=""></a>
                        </div>
                    </div>
                    <div class="group">
                        <div class="item">
                            <a rel="nofollow" href="https://forourclimate.org/en/" target="_blank"><img src="https://indevjobs.org/public/assets/images/content/client31.1.png" class="img-fluid" alt=""></a>
                        </div>
                    </div>
                    <div class="group">
                        <div class="item">
                            <a rel="nofollow" href="https://www.redr.org.au/home" target="_blank"><img src="https://indevjobs.org/public/assets/images/content/client-32.1.png" class="img-fluid" alt=""></a>
                        </div>
                    </div>
                    <div class="group">
                        <div class="item">
                            <a rel="nofollow" href="https://taraclimate.org/" target="_blank"><img src="https://indevjobs.org/public/assets/images/content/client-33.1.png" class="img-fluid" alt=""></a>
                        </div>
                    </div>
                    <div class="group">
                        <div class="item">
                            <a rel="nofollow" href="https://sunriseproject.org/" target="_blank"><img src="https://indevjobs.org/public/assets/images/content/client-34.jpg" class="img-fluid" alt=""></a>
                        </div>
                    </div>
                    <div class="group">
                        <div class="item">
                            <a rel="nofollow" href="https://www.worldwildlife.org/" target="_blank"><img src="https://indevjobs.org/public/assets/images/content/client-35.jpg" class="img-fluid" alt=""></a>
                        </div>
                    </div>


                </section>

            </div>
        </div>
    </div>
</section>
<!-- <script src="https://kenwheeler.github.io/slick/slick/slick.js"></script> -->

<script>
    $(document).ready(function() {
        $(".owl-carousel1").owlCarousel({
            loop: true,
            margin: 0,
            nav: true,
            autoplay: true,
            autoplayHoverPause: true,
            navText: ["<i class='fa fa-angle-left'></i>", "<i class='fa fa-angle-right'></i>"],

            responsive: {
                0: {
                    items: 1,
                    nav: false,
                },
                600: {
                    items: 1,
                    nav: false,
                },
                1000: {
                    items: 1,
                    nav: true,
                    margin: 0
                }
            }
        });
    });
</script>


<script>
    $('#refreshcaptcha').click(function() {
        $.ajax({
            type: 'GET',
            url: 'https://indevjobs.org/captchaImage',
            success: function(data) {
                $("#newcaptcha").html('<img  src="https://indevjobs.org/captchaImage" />');
            }
        });
    });
</script>

<script>
    $(function() {
        setTimeout(function() {
            $("#hideDiv").fadeOut(1500);
        }, 5000)
    })
</script>


@endsection