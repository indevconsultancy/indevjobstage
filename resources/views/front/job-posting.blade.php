@extends('front.layouts.master')
@section('content')
<style>
   .invalid-feedback{
   color:red;
   }
   .fade{
   opacity:1;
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
            <h4>Job Posting</h4>
         </div>
         <div>
            <div class="ijobs_tittle_breadcrumb_wrapper">
               <ul>
                  <li><a href="https://indevjobs.org/">Home</a> <i class="fa fa-angle-right"></i></li>
                  <li>job Posting</li>
               </ul>
            </div>
         </div>
      </div>
   </div>
</div>
<div class="ijobs_first_sidebar_main_wrapper">
   <div class="container">
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="ijobs_listing_left_sidebar_wrapper">
               @includeIf("errors.message")
               <form method="get" action="{{ route('job-thank-you') }}" id="jobForm">
                  @csrf
                  <input type="hidden" name="rank" value="0">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="row">
            
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                		<div class="ijobs_listing_left_sidebar_wrapper">
                            <div class="row">
                            
                                        <div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">
                                             <!-- <div class="premium-wrapper">---->
											  <div class="features">
											      <div class="indevjobs" style="margin-left: 34%;">
                                                <h2>Pay Uses Paypal</h2>
                                               </div>
                                           </div>
												 <!---</div>--->
                                        </div>
                                      <div class="col-md-12">
                                    <div class="row job-post-row">
                                    </div>
                                    <ul class="job-posting-list ms-0"><br><br>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
				      
                  <button type="submit" name="Submit" class="submit-button">Submit</button>
                  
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
