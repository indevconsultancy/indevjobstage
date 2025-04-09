@extends('front.layouts.master')
@section('content')
<style>
   .invalid-feedback {
      color: red;
   }

   .fade {
      opacity: 1;
   }

   .submit-button {
      background: #f00;
      border: 1px solid #f00;
      border-radius: 3px;
      padding: 6px 15px;
      color: #fff;
      min-width: 80px;
      transition: all .3s ease-in-out;
      margin-left: 91%;
   }
</style>
<div class="breadcrumb-bg">
   <div class="container">
      <div class=" breadcrumb-div mb-0">
         <div>
            <h4>Thank You</h4>
         </div>
         <div>
            <div class="ijobs_tittle_breadcrumb_wrapper">
               <ul>
                  <li><a href="https://indevjobs.org/">Home</a> <i class="fa fa-angle-right"><a href="https://indevjobs.org/add-premiumjob">Add A Free Job</a> <i class="fa fa-angle-right"></i></li>
                  <li></i></li>
                  <li>Thank You</li>
               </ul>
            </div>
         </div>
      </div>
   </div>
</div>
<div class="ijobs_first_sidebar_main_wrapper">
   <div class="container">
      <div class="row">
         <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
            <div class="ijobs_listing_left_sidebar_wrapper" style="margin-left: 52%;">
               @includeIf("errors.message")
               <form method="get" action="{{ route('job-thank-you') }}" id="jobForm">
                  @csrf
                  <input type="hidden" name="rank" value="0">
                  <div class="card-body p-4">
                     <div class="success-checkmark">
                        <div class="check-icon">
                           <span class="icon-line line-tip"></span>
                           <span class="icon-line line-long"></span>
                           <div class="icon-circle"></div>
                           <div class="icon-fix"></div>
                        </div>
                     </div>
                     <p class="text-center"><strong class="text-success mb-3"></strong></p>
                     <h1 class="fw-bold text-center">Thank You !</h1><br>
                     <strong class="text-center d-block">Thanks for posting the job we will make the job line after a quiae moderation.</strong>
                     <span class="text-center d-block">Go to <a href="add-premiumjob" style="color:blue;">Post Job</a></span>
                  </div>
            </div>
            <!-- /.card-body -->
            <!-- /.card -->
            <!-- Modal for City -->

         </div>
      </div>
   </div>
</div>
<script src="{{ asset('assets/admin/plugins/ckeditor/ckeditor.js')}}"></script>

@endsection