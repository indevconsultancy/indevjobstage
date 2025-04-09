   @extends('layouts.career')
   @section('content')
   <div class="single-news-page-area">
       <div class="container">
           <div class="row">
               <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12">
                   <div class="row">
                       <div class="view-area">
                           <div class="col-sm-10">
                               <h3 class="title-bg">{{ $catname }}</h3>
                           </div>
                           <div class="col-sm-2">
                               <!-- <a href="https://validator.w3.org/check?uri={{url()->current()}}" target="_blank"><img src="http://www.w3.org/Icons/valid-xhtml10" alt="Valid XHTML 1.0!" height="31" width="88" /></a> -->
                           </div>
                       </div>
                       <div class="col-md-12" style="text-align: center">
                           <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-7668498691138814" crossorigin="anonymous"></script>
                           <!-- unit1 -->
                           <ins class="adsbygoogle" style="display:inline-block;width:652px;height:76px" data-ad-client="ca-pub-7668498691138814" data-ad-slot="2595510656"></ins>
                           <script>
                               (adsbygoogle = window.adsbygoogle || []).push({});
                           </script>
                       </div>
                   </div>
                   <div class="list-category-section">
                       @foreach ($story as $storydata)
                       @php
                       $posturl = strtolower("career/".$storydata->StoryType['0']->Type['0']->slug."/".$storydata->slug);
                       @endphp
                       <div class="news-category">
                           <div class="news-img" style="background:url({{ asset('storage')}}/story/thumbnail/{{ $storydata->thumbnail }});">
                               <div class="overley">
                                   <div class="img-icon">
                                       <a href="{{ url('/'.$posturl) }}">
                                           <i class="fa fa-link"></i>
                                       </a>
                                   </div>
                               </div>
                           </div>
                           <div class="news-data">
                               <h3><a href="{{ url('/'.$posturl) }}">{{ $storydata->title }}</a></h3>
                               <div class="date-info">
                                   <span class="author"><i class="fa fa-user-o" aria-hidden="true"></i> <a href="#">{{ $storydata->Author->name }}</a></span>
                                   <span class="date"> <i class="fa fa-calendar-check-o" aria-hidden="true"></i> {{ $storydata->created_at }} </span>
                               </div>
                               <p>{{ $storydata->brief_intro }}</p>
                               <div class="row">
                                   <div class="col-sm-12 text-right">
                                       <a class="hvr-bounce-to-right read-more" href="{{ url('/'.$posturl) }}">Read More</a>
                                   </div>
                               </div>
                           </div>
                       </div>
                       @endforeach
                   </div>
                   <div class="row">
                       <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                           {{ $story->appends(request()->except('page'))->links('vendor.pagination.careerpagination') }}
                       </div>
                   </div>
               </div>
               @include('career.sidebar')
               <div class="col-sm-3 p-5">
                   <a href="https://validator.w3.org/check?uri={{url()->current()}}" target="_blank"><img src="http://www.w3.org/Icons/valid-xhtml10" alt="Valid XHTML 1.0!" height="31" width="88"></a>
               </div>
           </div>
       </div>
   </div>
   {{-- <script>
     (adsbygoogle = window.adsbygoogle || []).push({});
</script> --}}
   <!-- Blog Details Page end here -->
   @endsection