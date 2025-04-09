@extends('front.layouts.master')
@section('content')

<div class="breadcrumb-bg">
    <div class="container">
        <div class=" breadcrumb-div mb-0">
            <div>
                <h4>One Month Premium Job</h4>
            </div>
            <div>
                <div class="ijobs_tittle_breadcrumb_wrapper">
                    <ul>
                        <li><a href="{{ url('/') }}">Home</a> <i class="fa fa-angle-right"></i></li>
                        <li>One Month Premium Job </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="ijobs_first_sidebar_main_wrapper">
    <div class="container">
        <div class="row">
            <div class="col-lg-9 col-md-9 col-sm-12 col-xs-12">
                <div class="row">
            
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                		<div class="ijobs_listing_left_sidebar_wrapper">
                            <div class="row">
                                <div class="col-md-12">
                                    <ul class="job-posting-list">
                                    	<li><a href="{{ url('/post-free-job') }}">Post a free Job</a></li>
                                        <li><a href="#" >Post a Premium Job</a><br />
                                        	<h5 class="mb-15 mt-15">You can pay <strong>USD 80</strong> by Paypal and send the job to <a
                                                    href="mailto:editor@indevjobs.org">editor@indevjobs.org</a></h5>
                                        	<h5 class="mb-15">or</h5>
                                            <h5 class="mb-15">You can do online transfer to the following details:</h5>
                                            
                                            <div >
                                            	<table class="table-bordered payment-table mb-15" style="width: 100%;">
                                                    <thead>
                                                        <tr>
                                                            <th colspan="2">Payment Instruction:</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <th>Name of the Company :</th>
                                                            <td>
                                                                <p><strong>Indev Consultancy Pvt. Ltd.</strong></p>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Account Number :</th>
                                                            <td>
                                                                <p>05882020000171</p>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>IFSC Code :</th>
                                                            <td>
                                                                <p>HDFC0000588</p>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Bank Address :</th>
                                                            <td>
                                                                <p><strong>HDFC Bank Ltd.</strong><br>Plot No.8, Sector-4, R K Puram, Opp
                                                                    Capital Court Building, New Delhi- 110022 India</p>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Instruction for International Transfer :</th>
                                                            <td>
                                                                <p>U.S. Dollars : Payments should be made To JPMorgan Chase Bank, New York
                                                                </p>
                                                                <p>(Payment should be routed either via CHIPS ABA 0002 OR FED ABA 021000021)
                                                                </p>
                                                                <p> for further credit to : HDFC Swift Address:-HDFCINBB</p>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </li>
                                        <li>To know about unlimited job posting write to <a
                                                    href="mailto:editor@indevjobs.org">editor@indevjobs.org</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                
                    <?php /*?><div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="ijobs_downlord_main_wrapper">
                            <div class="ijobs_downlord_img_overlay"></div>
                            <div class="container">
                                <div class="row">
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                        <div class="ss_download_wrapper_details">
                                            <h1><span>For free </span><br>Jobs Posting</h1>
                                            <a href="#" class="click-btn"><i class="fa fa-angle-right"
                                                    aria-hidden="true"></i> Click Here</a>
                                            <p>For premium jobs posting, Please send the job detail to <a
                                                    href="#">editor@indevjobs.org</a> </p>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <div class="cc_featured_product_main_wrapper">
                                    <div class="ijobs_hiring_heading_wrapper ijobs_job_post_heading_wrapper mb-25">
                                        <h2>Costing</h2>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                                <div class="pricing_box_wrapper">
                                    <div class="box_heading_wrapper">
                                        <h4>For 1 Month</h4>
                                    </div>
                                    <div class="price_box_wrapper">
                                        <div class="price_box">
                                            <h1><span>USD</span>80</h1>
                                        </div>
                                        <p>(Or equivalent in national currency)</p>
                                    </div>
                                    <div class="pricing_cont_wrapper">
                                        <div class="pricing_cont">
                                            <ul>
                                                <li><i class="fa fa-check-circle"></i> 1 Job Posting</li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="pricing_btn_wrapper">
                                        <div class="pricing_btn">
                                            <ul>
                                                <li><a href="#"><i class="fa fa-plus-circle"></i> Get Started</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="ijobs_pricing_label_wrapper">
                                        <i class="fa fa-star"></i>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                                <div class="pricing_box_wrapper">
                                    <div class="box_heading_wrapper">
                                        <h4>For 1 Year</h4>
                                    </div>
                                    <div class="price_box_wrapper">
                                        <div class="price_box">
                                            <h1><span>USD</span>500</h1>
                                        </div>
                                        <p>(Or equivalent in national currency)</p>
                                    </div>
                                    <div class="pricing_cont_wrapper">
                                        <div class="pricing_cont">
                                            <ul>
                                                <li><i class="fa fa-check-circle"></i> Unlimied Job Posting</li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="pricing_btn_wrapper">
                                        <div class="pricing_btn">
                                            <ul>
                                                <li><a href="#"><i class="fa fa-plus-circle"></i> Get Started</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="ijobs_pricing_label_wrapper">
                                        <i class="fa fa-star"></i>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="ijobs_listing_left_sidebar_wrapper">

                            <div class="row">
                                <div class="col-md-8">
                                    <div class="cc_featured_product_main_wrapper pb-0">
                                        <div class="ijobs_hiring_heading_wrapper ijobs_job_post_heading_wrapper mb-3">
                                            <h2>Pay with PayPal </h2>
                                        </div>
                                        <div class="clearfix"></div>
                                        <p class="mt-20">One Month Premium Job Posting:</p>
                                    </div>
                                    <h2 class="mt-15 mb-15 text-theme-colored">$80.00</h2>
                                    <a class="pricing_cart" href="#"><i class="fa fa-cart-plus"></i> Add to Cart</a>
                                </div>

                                <div class="col-md-4">
                                    <div class="paypal-box"><img
                                            src="https://indevjobs.org/public/assets/images/PayPal-Logo-1.png"
                                            class="img-responsive"></div>
                                </div>
                            </div>


                        </div>

                        <div class="ijobs_listing_left_sidebar_wrapper">

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="cc_featured_product_main_wrapper">
                                        <div class="ijobs_hiring_heading_wrapper ijobs_job_post_heading_wrapper mb-3">
                                            <h2>Offline Payments </h2>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <table class="table-bordered payment-table">
                                <thead>
                                    <tr>
                                        <th colspan="2">Payment Instruction:</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <th>Name of the Company :</th>
                                        <td>
                                            <p><strong>Indev Consultancy Pvt. Ltd.</strong></p>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Account Number :</th>
                                        <td>
                                            <p>05882020000171</p>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>IFSC Code :</th>
                                        <td>
                                            <p>HDFC0000588</p>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Bank Address :</th>
                                        <td>
                                            <p><strong>HDFC Bank Ltd.</strong><br>PlatNo.8, Sector-4, RKPuram, Opp
                                                Capital Court Building, New Delhi- 110022</p>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Instruction for International Transfer :</th>
                                        <td>
                                            <p>U.S. Dollars : Payments should be made To JPMorgan Chase Bank, New York
                                            </p>
                                            <p>(payment should be routed either via CHIPS ABA 0002 OR FED ABA 021000021)
                                            </p>
                                            <p> for further credit to : HDFC Swift Address:-HDFCINBB</p>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <div class="cc_featured_product_main_wrapper  mb-30">
                                <div class="ijobs_hiring_heading_wrapper ijobs_job_post_heading_wrapper mt-30">
                                    <h2>Why to go for premium job posting</h2>
                                </div>
                            </div>

                            <ul class="mb-30 mt-50">
                                <li> Your job will reach to around 50,000 development professional registered in our
                                    linkedin group</li>
                                <li> It will get a premium place in indevjobs.org home page</li>
                                <li> Preminum job will reach to all newsletter subscriber </li>
                                <li> Proactive promotion are done in all of our social media channels</li>
                                <li> Customised alert are sent to the subscribers based on skill set matching</li>
                            </ul>
                        </div>
                    </div><?php */?>

                </div>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">
                <div class="ijobs_first_right_sidebar_main_wrapper">
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="ijobs_add_resume_wrapper">
                                <div class="ijobs_add_resume_img_overlay"></div>
                                <div class="ijobs_add_resume_cont">
                                    <img src="https://indevjobs.org/public/assets/images/header/logo.png"
                                        alt="logo">
                                    <h4>Write for Indevjobs and Get global outreach</h4>
                                    <ul>
                                        <li><a href="mailto:editor@indevjobs.org"><i class="fa fa-envelope"></i> editor@indevjobs.org</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                   <?php /* ?>     <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <a href="#" class="mt-30 btn btn-side">Job Seekers Sign Up</a>
                        </div><?php */ ?>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="ijobs_rightside_career_wrapper mt-30">
                                <div class="ijobs_rightside_career_heading">
                                    <h4>On Facebook</h4>
                                </div>
                                <div class="ijobs_rightside_career_main_content ">
                                    <div class="fb-page" data-href="https://www.facebook.com/indevjobs.org/"
                                        data-tabs="timeline" data-width="" data-height="" data-small-header="true"
                                        data-adapt-container-width="true" data-hide-cover="true"
                                        data-show-facepile="false"></div>
                                </div>

                            </div>
							<a href="https://validator.w3.org/check?uri=https://www.indevconsultancy.com/business-development-executive-at-indev.php"  target="_blank"><img src="http://www.w3.org/Icons/valid-xhtml10" alt="Valid XHTML 1.0!" height="31" width="88" /></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>








@endsection
