@extends('front.layouts.master')
@section('content')
<style type="text/css">
body{
	overflow-x:hidden;
}
.med-box {
    max-width: 700px;
    margin: 0 auto;
    padding: 50px;
    text-align: center;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-height: 400px;
	background: #ffffff;
    border: 1px solid #e9e9e9;
}
.med-box .cc_featured_product_main_wrapper {
    text-align: center;
    display: flex;
    justify-content: center;
    align-items: center;
    padding-bottom: 38px;
}
.med-box .cc_featured_product_main_wrapper .ijobs_hiring_heading_wrapper h2:before {
    left: 35%;
}
.med-box .cc_featured_product_main_wrapper .ijobs_hiring_heading_wrapper h2:after {
    left: 41%;
}
.med-box .main-btn{
    margin-top: 20px;
}
</style>

<div class="ijobs_first_sidebar_main_wrapper">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 col-md-12">
            	
                	<div class="med-box">
                
                    <div class="cc_featured_product_main_wrapper">
                        <div class="ijobs_hiring_heading_wrapper ijobs_job_post_heading_wrapper mb-3">
                            <h2>Thank You for the Subscription</h2>
                        </div>
                    </div>
                    <p>Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn't receive the email, we will gladly send you another. </p>
                    <a href="#" class="btn btn-primary main-btn">Resend Verification Email</a>
                   
                    </div>                    
                
            </div>
        </div>
    </div>
</div>



@endsection