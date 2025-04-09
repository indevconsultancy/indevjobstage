   @extends('layouts.career')
   @section('content')
   <style>
       .imagewrap {
           float: right;
           padding: 14px;
       }

       .imagewrapleft {
           float: left;
           padding: 14px;
       }

       .list-style {
           text-align: justify;
           list-style-type: inherit;
           font-family: Montserrat, sans-serif;
           font-size: 13px;
       }

       .list-styleing {
           text-align: justify;
           list-style-type: inherit;
           font-family: Montserrat, sans-serif;
           font-size: 12px;
       }

       fieldset {
           padding: 35px !important;
           margin: 3px !important;
           border: 1px solid #ddd !important;
           min-width: 11px !important;
       }

       legend {
           display: block !important;
           width: 9% !important;
           min-inline-size: max-content;
           padding: 0 !important;
           margin-bottom: 0 !important;
           font-size: 26px !important;
           font-weight: 600;
           line-height: inherit !important;
           color: #333 !important;
           border: 0 !important;
           border-bottom: 0 !important;
       }

       .buttonmb {
           margin-bottom: 20px;
       }

       .bgbro {
           border: 1px solid #ddd;
       }

       .p-with {
           font-weight: 600;
           text-decoration-line: underline;
       }

       .faq-body li {
           margin-bottom: 19px;

       }

       .header12 {
           /* border-radius: 10px 10px 0px 0px; */
           padding: 5px 0px;
           background-color: #5d8abd;
           margin-top: 10px;
           width: 100%;
           display: flex;
           justify-content: start;
           align-content: center !important;
           padding-left: 20px;
       }

       .header12 h2 {
           color: #fff !important;
           margin: 0px !important;
       }

       .then {
           margin-bottom: 20px;
       }
   </style>
   <div class="single-news-page-area ">
       <div class="container">
           <div class="row">
               <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12">
                   <div class="buttonmb">
                       <fieldset>
                           <legend>Latest</legend>
                           <div class="row">
                               <div class="col-12 content">
                                   <p> <strong><span style="font-size:19px"><span style="font-family:&quot;Calibri Light&quot;,sans-serif">1. Do proper research and create an outline</span></span></strong>
                                   </p>
                                   <div class="imagewrap">
                                       <img src="https://images.pexels.com/photos/159866/books-book-pages-read-literature-159866.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1" width="130px">

                                   </div>
                                   <p style="text-align:justify"><span style="font-size:13px"><span style="font-family:Montserrat, sans-serif">If you want to make your essay impressive, you have to do proper research to back it up. The emphasis is not just on doing research but on doing it properly. Improper research is worse than no research.This would lead you to unintentionally (but inevitably) commit unintentional plagiarism. Utilizing research in moderation basically pertains to the same stuff that we’ve mentioned above. But writing an impressive one can be even tougher.Writing an essay can be tough and time-consuming</span></span></p>
                                   <p class="p-with">What is Paraphrasing?</p>
                                   <ul class="list-styleing">
                                       <li>The process of explaining someone else written work in different words without changing the context is called paraphrasing. It involves changing words with synonyms and restructuring sentences to keep the intent intact.</li>
                                       <li>For students, paraphrasing can be beneficial in different scenarios other than eliminating plagiarism. But as you know, this article is all about avoiding plagiarism. We will stick to it.</li>
                                   </ul>

                               </div>
                           </div>
                       </fieldset>
                   </div>
                   <div class="buttonmb">
                       <div class="row">
                           <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 life-style text-center contents">
                               <div class="ads" style="overflow: hidden">
                                   @include('ads.unit1')
                               </div>
                           </div>
                       </div>
                   </div>
                   <div class="buttonmb">
                       <fieldset>
                           <legend>Tips & Tricks</legend>
                           <div class="row">
                               <div class="col-12 content">
                                   <ul class="list-style">
                                       <li>Israel open to Gaza fighting pauses for entry of aid & exit of hostages, not ceasefire</li>
                                       <li>Rishi Sunak makes pre-election pitch in first King's Speech since 1951</li>
                                       <li>Mathews became the first batsman to be dismissed timed out in international cricket.</li>
                                       <li>Former Indian cricket selector Dilip Vengsarkar recalled the first time he saw Virat Kohli play </li>
                                   </ul>
                               </div>
                           </div>
                       </fieldset>
                   </div>
                   <div class="buttonmb">
                       <fieldset>
                           <legend>Opinione</legend>
                           <div class="row ">
                               <div class="col-12 content">
                                   <p> <strong><span style="font-size:19px"><span style="font-family:&quot;Calibri Light&quot;,sans-serif">1. Do proper research and create an outline</span></span></strong>
                                   </p>
                                   <div class="imagewrap">
                                       <img src="/resources/views/career/kedar.png" width="130px" class="bgbro">

                                   </div>
                                   <p style="text-align:justify"><span style="font-size:13px"><span style="font-family:Montserrat, sans-serif">If you want to make your essay impressive, you have to do proper research to back it up. The emphasis is not just on doing research but on doing it properly. Improper research is worse than no research.This would lead you to unintentionally (but inevitably) commit unintentional plagiarism. Utilizing research in moderation basically pertains to the same stuff that we’ve mentioned above. But writing an impressive one can be even tougher.Writing an essay can be tough and time-consuming</span></span>
                                   </p>
                               </div>
                           </div>
                       </fieldset>
                   </div>
               </div>
               <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
                   <div class="faq-wrapper" style="background-color: #101010">
                       <div class="header1" style="background-color: #101010">
                           <h2>Do You Know</h2>
                       </div>
                       <div class="faq-inner">
                           <div class="faq-item">
                               <div class="faq-body" style="font-size: 13px;display: block;">
                                   <ul class="list-style">
                                       <li>Israel open to Gaza fighting pauses for entry of aid & exit of hostages, not ceasefire</li>
                                       <li>Rishi Sunak makes pre-election pitch in first King's Speech since 1951</li>
                                       <li>Mathews became the first batsman to be dismissed timed out in international cricket.</li>
                                       <li>Former Indian cricket selector Dilip Vengsarkar recalled the first time he saw Virat Kohli play </li>
                                   </ul>
                               </div>
                           </div>
                           <hr>
                       </div>
                   </div>
                   <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 life-style mb-5 text-center then">
                       <div class="ads" style="overflow: hidden">
                           <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-7668498691138814" crossorigin="anonymous"></script>
                           <!-- Ad in FAQ Section of Indevjobs story -->
                           <ins class="adsbygoogle" style="display:block" data-ad-client="ca-pub-7668498691138814" data-ad-slot="3456705331" data-ad-format="auto" data-full-width-responsive="true"></ins>
                           <script>
                               (adsbygoogle = window.adsbygoogle || []).push({});
                           </script>
                       </div>
                   </div>

                   <div class="faq-wrapper">
                       <div class="header12" style="background-color: #101010">
                           <h2>Catun</h2>
                       </div>
                       <div class="faq-inner">
                           <div class="faq-item">
                               <div class="faq-body" style="font-size: 13px;display: block;">
                                   <ul class="list-style">
                                       <li>I would appreciate, if this can be completed by today.</li>
                                       <li>Things can be made better, You need to help your team in understanding the issue in details.</li>
                                       <li>We need to have enough human resources in buffer to deal with emerging capacity constraint.</li>
                                       <li>I see lot of you are sitting together for project meeting – is it necessary?? </li>
                                   </ul>
                               </div>
                           </div>
                           <hr>
                       </div>
                   </div>

               </div>
           </div>
       </div>
   </div>
   {{-- <script>
     (adsbygoogle = window.adsbygoogle || []).push({});
</script> --}}
   <!-- Blog Details Page end here -->
   @endsection