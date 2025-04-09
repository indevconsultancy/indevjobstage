<!doctype html>
<html class="no-js" lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>@yield('title',"Career in NGO's - Career in Development Sector")</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta name="description" content="@yield('title','Career in Development Sector')">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="canonical" href="{{url()->current()}}">

    <meta name=author content="Indev Jobs">
    <meta name="robots" content="noodp,noydir">
    <meta name="Language" content="English">
    <meta name='rating' content='General'>
    <meta name='revisit-after' content='7 days'>
    <meta name="YahooSeeker" content="INDEX, FOLLOW">
    <meta name="msnbot" content="INDEX, FOLLOW">
    <meta name="allow-search" content="yes">
    <meta name="MobileOptimized" content="320">

    <link rel="shortcut icon" type="image/png" href="{{ asset('assets/images/header/favicon.ico')}}">
    <link rel="stylesheet" href="{{ asset('assets/career/css/bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{ asset('assets/career/css/font-awesome.min.css')}}">
    <link rel="stylesheet" href="{{ asset('assets/career/css/animate.css')}}">
    <link rel="stylesheet" href="{{ asset('assets/career/css/hover-min.css')}}">
    <link rel="stylesheet" href="{{ asset('assets/career/css/magnific-popup.css')}}">
    <link rel="stylesheet" href="{{ asset('assets/career/css/meanmenu.min.css')}}">
    <link rel="stylesheet" href="{{ asset('assets/career/css/owl.carousel.css')}}">
    <link rel="stylesheet" href="{{ asset('assets/career/style.css')}}">
    <link rel="stylesheet" href="{{ asset('assets/career/css/responsive.css')}}">
    <script src="{{ asset('assets/career/js/modernizr-2.8.3.min.js')}}"></script>

    <script type="application/ld+json">
        {

            "@context": "https://schema.org",
            "@type": "NewsArticle",
            "headline": "{{$storydata->title}}",
            "image": "{{asset('storage')}}/story/thumbnail/{{ $storydata->thumbnail }}",
            "author": {
                "@type": "Person",
                "name": "{{ $storydata->Author->name }}"
            },

            "publisher": {
                "@type": "Organization",
                "name": "indevjobs",
                "logo": {
                    "@type": "ImageObject",
                    "url": "https://indevjobs.org/public/assets/images/header/logo2.png"
                }
            },
            "datePublished": "{{$storydata->created_at}}"
        }
    </script>
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-558609-5"></script>

    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());
        gtag('config', 'UA-558609-5');
    </script>


    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "FAQPage",
            "mainEntity": [

                <?php
                foreach ($faqs as $faq) { ?>

                    {
                        "@type": "Question",
                        "name": "<?= $faq->question; ?>",
                        "acceptedAnswer": {
                            "@type": "Answer",
                            "text": "<?= $faq->answer; ?>"
                        }
                    },
                <?php
                }
                ?>
            ]
        }
    </script>

</head>

<body>
    <header>

        <!-- <div class="header-top-area">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
                        <div class="header-top-left">
                            <ul>
                                <li><a href="{{ url('/') }}">Indev Jobs</a></li>
                                <li><a href="#">About Career Corner</a></li>
                                <li><a href="#">Authors</a></li>
                                <li><a href="#">Submit Guest Blog</a></li>
                                <li><a href="contact.php">Contact Us</a></li>
                            </ul>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                        <div class="social-media-area">
                            <nav>
                                <ul>
                                    <li><a href="https://www.facebook.com/indevjobs.org/" class="active"><i class="fa fa-facebook"></i></a></li>
                                    <li><a href="https://twitter.com/indevjobs"><i class="fa fa-twitter"></i></a></li>
                                    <li><a href="https://www.linkedin.com/company/indevjobs/"><i class="fa fa-linkedin" aria-hidden="true"></i></a></li>
                                    <li><a href="https://www.instagram.com/indev.consultancy/?hl=en"><i class="fa fa-instagram" aria-hidden="true"></i></a></li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div> -->

        <div class="header-middle-area">
            <div class="container">
                <div class="row">
                    <div class="col-lg-2 col-md-2 col-sm-12 col-xs-12">
                        <div class="logo-area">
                            <a href="{{ url('/career') }}"><img src="{{ asset('assets/career/images/logo.png')}}" alt="logo"></a>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-3 col-sm-12 col-xs-12">
                        <div class="logo-area">
                            <h2>Career in Development Sector
                                <br> <small>Let's Learn ...</small>
                            </h2>
                        </div>
                    </div>
                    <div class="col-lg-7 col-md-7 col-sm-12 col-xs-12">
                    </div>
                </div>
            </div>
        </div>

        <div class="header-bottom-area" id="sticky">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="navbar-header">
                            <div class="col-sm-10 col-xs-6 padding-null">
                                <div class="logo-area mobile-view">
                                    <a href="{{ url('/') }}"><img src="{{ asset('assets/career/images/logo.png')}}" alt="logo"></a>
                                </div>
                            </div>

                            <div class="col-sm-2 col-xs-6 hidden-desktop text-right search">
                                <button class="navbar-toggle" type="button" data-toggle="collapse" data-target=".navbar-collapse">
                                    <span class="sr-only">Toggle navigation</span>
                                    <span class="icon-bar"></span>
                                    <span class="icon-bar"></span>
                                    <span class="icon-bar"></span>
                                </button>
                                <form class="top-search-box">
                                    <input type="search">
                                    <i class="fa fa-search"></i>
                                </form>
                            </div>
                        </div>
                        <div class="main-menu navbar-collapse collapse">
                            <nav>
                                <ul>
                                    <li><a href="{{ url('/career') }}" class="home">Home </a></li>
                                    <li><a href="{{ url('career/career-counsel') }}">Career Counsel</a></li>
                                    <li><a href="{{ url('career/tips-tricks') }}">Tips & Tricks</a></li>
                                    <li><a href="{{ url('career/perspective') }}">Perspective</a></li>
                                    <li><a href="{{ url('career/social-innovations') }}">Social Innovations</a></li>
                                    <li><a href="{{ url('career/uncategorized') }}">Uncategorized</a></li>
                                    <!-- <li><a href="{{ url('career/videos') }}">Videos</a></li> -->
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>