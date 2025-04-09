@extends('front.layouts.master')
@section('content')

<style>
    .ijobs_tittle_breadcrumb_wrapper li {
        margin-left: 20px;
        float: left;
        text-transform: none;

    }

    .orjob {
        color: #ff0000;
        /* -webkit-text-stroke-width: medium; */
        margin-bottom: 34px;
    }
   
    .free-btn {
        width: 225px;
    }

    /* The Modal (background) */
    .ebcf_modal {
        display: none;
        /* Hidden by default */
        position: fixed;
        /* Stay in place */
        z-index: 1;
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
        /* Enable scroll if needed */
        background-color: rgb(0, 0, 0);
        /* Fallback color */
        background-color: rgba(0, 0, 0, 0.4);
        /* Black w/ opacity */
    }

    /* Modal Content */
    .ebcf_modal-content {
        background-color: #fefefe;
        margin: auto;
        padding: 20px;
        border: 1px solid #888;
        width: 80%;
    }

    /* The Close Button */
    .ebcf_close {
        color: #aaaaaa;
        float: right;
        font-size: 28px;
        font-weight: bold;
    }

    .ebcf_close:hover,
    .ebcf_close:focus {
        color: #000;
        text-decoration: none;
        cursor: pointer;
    }

    .modal.modal-wide .modal-dialog {
        width: 90%;
    }
    .modal-lg{
        --bs-modal-width: 910px;
    }
    .desgin {
        font-family: system-ui;
        color: red;
    }

    .ijobs_listing_left_sidebar_wrapper h3 {
        color: #000000 !important;
        font-size: 215%;
    }
    .d-flex justify-content-between align-items-center{
        font-size: x-large;
    }
    /* .ijobs_bottom_footer_Wrapper {
    float: left;
    width: 100%;
    border-top: 1px dashed #cbcbcb;
    margin-top: 180px;
    padding-top: 12px;
    padding-bottom: 12px;
} */

.ijobs_listing_left_sidebar_wrapper {
    width: 100%;
    background: #ffffff;
/*    border: 1px solid #e9e9e9;*/
    padding: 20px 25px 20px 25px;
    margin-bottom: 20px;
}
</style>
<div class="breadcrumb-bg">
    <div class="container">
        <div class="breadcrumb-div mb-0">
            <div>
                <h4>Post a Premium Job</h4>
            </div>
            <div>
                <div class="ijobs_tittle_breadcrumb_wrapper">
                    <ul>
                        <li><a href="{{ url('/') }}">Home</a> <i class="fa fa-angle-right"></i></li>
                        <li>Post a Premium Job</li>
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
                <div class="row">

                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="ijobs_listing_left_sidebar_wrapper">
                            <div class="row">
                                <div class="col-sm-3"></div>
                                <div class="col-md-6 col-lg-6 col-sm-6 col-xs-6">
                                    <div class="free-wrapper">
                                        <div class="card-header">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div class="col-4">
                                                    <h3 class="fw-bold">Pay</h3>
                                                </div>
                                                <div class="col-4">
                                                    <b><h2 class="desgin">$80</h2></b>
                                                </div>
                                                <div class="col-4">
                                                    <h3 class="fw-bold">Using</h3>
                                                </div>
                                            </div>
                                            <div class="features">
                                                <form action="{{ route('payment') }}" method="post">
                                                    @csrf
                                                    <input type="hidden" name="amount" value="80">
                                                    <button type="submit" class="free-btn" style="margin-top: 5px;">PayPal / Credit Card / Debit Card</button>
                                                </form>
                                            </div>
                                           <!-- <div class="col-md-2 col-lg-2" style="margin-top: 10%; "> -->
                                                <h2 class="orjob text-center mt-4 mb-4"> - or - </h2>
                                            <!-- </div> -->
                                        <div class="features">
                                            <a id="mySizeChart"><button class="free-btn" style="margin-top: 1px;" data-toggle="modal" data-target="#myModal">Bank Transfer</button></a>

                                        </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- <div class="col-md-2 col-lg-2" style="margin-top: 10%; ">
                                    <h2 class="orjob text-center"> - or - </h2>
                                </div> -->
                                <!-- <div class="col-md-5 col-lg-5 col-sm-12 col-xs-12">
                                    <div class="premium-wrapper">
                                        <div class="card-header"> -->
                                        <!-- <div class="d-flex justify-content-between align-items-center">
                                                <div class="col-4">
                                                    <h3 class="fw-bold">Pay</h3>
                                                </div>
                                                <div class="col-4">
                                                    <h2 class="desgin">$80</h2>
                                                </div>
                                                <div class="col-4">
                                                    <h3 class="fw-bold">Using</h3>
                                                </div>
                                            </div>
                                        </div> -->
                                        <!-- <div class="features">
                                            <a id="mySizeChart"><button class="free-btn" style="margin-top: 32px;" data-toggle="modal" data-target="#myModal">Bank Transfer</button></a>

                                        </div> -->
                                    <!-- </div>
                                </div>

                            </div> -->
                        </div>
                    </div>
                </div>


            </div>
        </div>
    </div>


    <div class="modal" id="myModal">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">

                <!-- Modal body -->
                <div class="modal-body">
                    <div class="ijobs_listing_left_sidebar_wrapper">
                        <div class="row">
                            <div class="col-md-12">

                                <ul class="job-posting-list ms-0">
                                    <div class="ms-0">

                                        <table class="table-bordered payment-table mb-15" style="width: 100%;">
                                            <thead>

                                                </tr>
                                            </thead>
                                           <ul>
                                                <li>You a can pay <strong>USD 80</strong> by Paypal and send the job to <a
                                                    href="mailto:editor@indevjobs.org">editor@indevjobs.org</a></li>
                                                <li>You can do online transfer to the following details:</li>
                                            </ul>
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
                                                        <p>(payment should be routed either via CHIPS ABA 0002 OR FED ABA 021000021)
                                                        </p>
                                                        <p> for further credit to : HDFC Swift Address:-HDFCINBB</p>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>

                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal footer -->
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                </div>

            </div>
        </div>
    </div>

    <script>
        $('#myModal').modal({
            backdrop: 'static',
            keyboard: false
        });
    </script>






    @endsection