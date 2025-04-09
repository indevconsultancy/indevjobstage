@extends('layouts.admin')
@section('content')
<style>
   .swal-footer {
      display: flex;
      justify-content: center;
   }

   .swal-button {
      margin: 5px;
   }

   .swal-text {
      font-size: 1.0rem !important;
      font-family: Georgia, serif;
   }

   .swal-title {
      font-size: 1.6rem !important;
   }
</style>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
   <!-- Content Header (Page header) -->
   <section class="content-header">
      <div class="container-fluid">
         <div class="row mb-2">
            <div class="col-sm-10">
               @includeIf("errors.message")
               <h1>Subscriber Details</h1>
            </div>
            <!-- <div class="col-sm-2"> -->
            <!-- <a href="{{ route('jobseeker.create') }}" class="btn btn-block btn-primary">Add New</a> -->
            <!-- <a href="" class="btn btn-block btn-primary">Add New</a> -->
            <!-- </div> -->
         </div>
      </div>
   </section>
   <!-- Filter Start -->
   <section class="content">

      <section class="content">
         <div class="container-fluid">
            <div class="row">
               <div class="col-md-12">
                  <div class="card">
                     <div class="card-body">
                        <div class="table-responsive">

                           <div class="card-body">

                              <div class="table-responsive">
                                 <table class="table table-borderless fs--1">
                                    <tbody>
                                       <tr>
                                          <td class="card-title fw-bold" style="width: 150px;">Name</td>
                                          <td class="fw-bold">:</td>
                                          <td class="text-capitalize">{{ $sendMail->your_name }}</td>
                                       </tr>
                                       <tr>
                                          <td class="card-title fw-bold">Email ID</td>
                                          <td class="fw-bold">:</td>
                                          <td>{{ $sendMail->email_id }}</td>
                                       </tr>
                                       <tr>
                                          <td class="card-title fw-bold">Organization Name</td>
                                          <td class="fw-bold">:</td>
                                          <td class="text-capitalize">{{ $sendMail->organization_name }}</td>
                                       </tr>
                                       <tr>
                                          <td class="card-title fw-bold">Country</td>
                                          <td class="fw-bold">:</td>
                                          <td>{{ $countryName }}</td>
                                       </tr>
                                       <tr>
                                           <td class="card-title fw-bold">States</td>
                                          <td class="fw-bold">:</td>
                                    
                                          <td>
                                             @foreach ($State as $state)
                                             {{ $state }}
                                             @if (!$loop->last)
                                             , 
                                             @endif
                                             @endforeach
                                          </td>
                                       </tr>
                                       <tr>
                                          <td class="card-title fw-bold">Alert Type</td>
                                          <td class="fw-bold">:</td>
                                          <!-- <td>{{ $sendMail->alert_type }}</td> -->
                                          <td>{{ str_replace(',', ', ', $sendMail->alert_type) }}</td>

                                       </tr>
                                       </tr>
                                       <tr>
                                          <td class="card-title fw-bold">Areas of Work</td>
                                          <td class="fw-bold">:</td>
                                          <td>
                                             @foreach ($names as $name)
                                             @if($loop->index>0) ,
                                             @endif
                                             {{ $name }}
                                             @endforeach
                                          </td>
                                       </tr>
                                    </tbody>
                                 </table>
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="d-flex align-items-center justify-content-between">
                        <div class="card-footer clearfix bg-white">
                        </div>

                     </div>
                  </div>

      </section>
</div>
<script src="{{ asset('assets/toastr/toastr.min.js')}}"></script>
<link rel="stylesheet" type="text/css" href="{{ asset('assets/toastr/toastr.min.css')}}" />
@endsection