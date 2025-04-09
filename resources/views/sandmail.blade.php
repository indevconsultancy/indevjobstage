@extends('front.layouts.master')
@section('content')
<?php
$areasOfWork = \App\Models\Work::where('status', '=', '1')->orderBy('name', 'asc')->get();
$countries = \App\Models\Country::where('status', '=', '1')->orderBy('name', 'asc')->get();
?>
<style>
  label {
    color: black;
    font-size: 14px;
  }

  .btn-danger {
    color: #fff;
    background-color: #ff0000;
    border-color: #ff0000;
  }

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

  .alert-success {
    margin-top: 1% !important;
    margin-right: 1% !important;
    margin-left: 1% !important;
    margin: auto;
  }

  .alert-danger {
    margin-top: 1% !important;
    margin-left: 1% !important;
    margin-right: 1% !important;
    margin: auto;
    color: #a94442 !important;
    background-color: #f2dede !important;
    border-color: #ebccd1 !important;
  }
</style>
<!-- <div class="ijobs_first_sidebar_main_wrapper"> -->
<div class="container">
  <div class="row my-1">
    <div class="col-md-9">
      <section class="content">
        <div class="container-fluid">
          <div class="row my-1">
            <?php
            $email = session()->get('email');
            // echo 'email'.$email;
            $otp = session()->get('otp');
            $email_for_edit = session()->get('email_for_edit');
            if (session()->get('email') == '') {
              echo "<script>history.back();</script>";
            }
            ?>

            <body class="bg-light">
              <div class="container py-1">
                <div class="card">
                  <div class="card-header" style="background-color: #ff0000;z-index: 0;">
                    <h3 class="text-center text-white">
                      Subscribe to Funding Alert
                    </h3>
                  </div>
                  @if ($errors->has('error') && $errors->first('error') === 'You are already a subscribed member. Would you like to update your preference?')
                  <div class="row alert alert-danger" id="errorMessage1" role="alert">
                    <div class="col-md-10">
                      <div>
                        {!! $errors->first('error') !!} <a href="https://indevjobs.org/edit_subscribe_funding/{{ $email_for_edit }}" ><u>Click Here to update your preference</u></a>
                      </div>
                    </div>
                    <div class="col-md-2">
                      <button style="padding-top: 13px;float: inline-end;color: black; font-size: 35px; border: none;background-color: transparent;" onclick="closeErrorMessage1()" class="fa-sharp fa-solid fa-xmark">&times;</button>
                    </div>
                  </div>

                  @elseif ($errors->has('error') && $errors->first('error') === 'Invalid OTP')
                  <div id="errorMessage2" class="alert alert-danger" role="alert">
                    {!! $errors->first('error') !!} <a href="https://indevjobs.org/subscribe_fundingg/{{ $email_for_edit }}"><u>Click here to resend OTP</u></a>
                    <button style="float: inline-end;color: black; font-size: 35px; border: none;background-color: transparent;" onclick="closeErrorMessage2()" class="fa-sharp fa-solid fa-xmark">&times;</button>
                  </div>
                  @elseif ($errors->has('error'))
                  <div id="errorMessage" class="alert alert-danger" role="alert">
                    {!! $errors->first('error') !!}
                    <button style="float: inline-end;color: black; font-size: 35px; border: none;background-color: transparent;" onclick="closeErrorMessage()" class="fa-sharp fa-solid fa-xmark">&times;</button>
                  </div>
                  @endif

                  <script>
                    function closeErrorMessage() {
                      var errorMessage = document.getElementById('errorMessage');
                      errorMessage.style.display = 'none';
                    }
                  </script>
                  <script>
                    function closeErrorMessage1() {
                      var errorMessage1 = document.getElementById('errorMessage1');
                      errorMessage1.style.display = 'none';
                    }
                  </script>
                  <script>
                    function closeErrorMessage2() {
                      var errorMessage2 = document.getElementById('errorMessage2');
                      errorMessage2.style.display = 'none';
                    }
                  </script>

                  @if($message = Session::get('success'))
                  <div id="errorMessage" class="alert alert-success alert-block">
                    <strong>{{ $message }}</strong>
                    <button style="float: inline-end;color: black; font-size: 35px; border: none;background-color: transparent;" onclick="closeErrorMessage()" class="fa-sharp fa-solid fa-xmark">&times;</button>
                  </div>
                  @endif
                  <script>
                    // Function to close the error message after 55 seconds
                    setTimeout(function() {
                      var errorMessage = document.getElementById('errorMessage');
                      if (errorMessage) {
                        errorMessage.style.display = 'none';
                      }
                    }, 5000); // 55000 milliseconds = 55 seconds
                  </script>
                  <form id="myForm" method="POST" action="{{ route('process.form') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="card-body">
                      <div class="row my-1">
                        <?php if (!empty($email) && empty($otp)) { ?>
                          <div class="col-md-10">
                            <label for="">Email ID</label>
                            <input type="email" name="email_id" id="email" value="{{ $email }}" class="form-control" readonly required>
                          </div>
                          <div class="col-md-10 mt-2">
                            <label for="">OTP</label>
                            <input type="number" min='0' name="otp" id="otp" class="form-control" required>
                            <input type="hidden" name="ses_email" value="<?= $email ?>">
                          </div>
                          <div class="col-md-2 mt-3">
                            <label for=""></label>
                            <button type="submit" name="save" value="2" class="btn btn-danger form-control openopt">Go</button>
                          </div>
                          <div class="col-md-12 mt-2">
                            <label for="message">Your Name</label>
                            <input type="text" name="" id="" class="form-control" readonly>
                          </div>

                          <div class="col-md-12 mt-2">
                            <label for="message">Organization Name</label>
                            <input type="text" name="" id="" class="form-control" readonly>
                            <input type="hidden" name="ses_email" value="<?= $email ?>">
                          </div>

                          <label style="margin-left: 5px;" class="mt-2" for="">Area of work</label><br>
                          @foreach($areasOfWork as $area)
                          <div class="col-md-6">
                            <div class="d-flex align-items-center w-100 mb-2">
                              <input type="checkbox" class="mt-0 me-2" name="" value="{{ $area->id }}" readonly="readonly" onclick="return false;">
                              <span style="color: black; font-weight: 500;"> {{ $area->name }}</span>
                            </div>
                          </div>
                          @endforeach

                          <!-- </div> -->
                          <div class="col-md-12 mt-2">
                            <label for="">Country


                            </label>
                            <select name="" readonly disabled class="form-control">
                              <!-- <option value="">Select Country</option> -->
                              <option value="india" selected>Select Country</option>
                            </select>
                          </div>

                          <!-- <div class="col-md-12 mt-2">
                            <label for="">Select State/ Province</label>
                            <div class="col-md-12">
                              <ul>
                                <li>
                                  <input id="" readonly type="checkbox" onclick="return false;">
                                  <label for="">Select All</label>
                                </li>
                                @php $a=1; $b=1; @endphp
                                @foreach($state as $row)
                                <div class="col-md-6">
                                  <li>
                                    <input readonly type="checkbox" id="{{$a++}}" name="" value="{{$row['state_id']}}" onclick="return false;">
                                    <label style="font-weight: 500; font-size: 13px;" for="{{$b++}}">{{$row['state_name']}}</label>
                                  </li>
                                </div>
                                @endforeach
                              </ul>
                            </div>
                          </div> -->

                          <div class="col-md-8">
                            <label for="" class="mt-2">What type of alert you need?</label>
                            <div class="row">
                              <div class="col-md-4">
                                <div class="d-flex align-items-center w-100 mb-2">
                                  <input class="mt-0 me-2" readonly onclick="return false;" type="checkbox" name="" id="" value="Email"><span style="color: black; margin-left: 5px; font-weight: 500; font-size: 13px;"> Email</span>
                                </div>
                              </div>
                              <div class="col-md-4">
                                <div class="d-flex align-items-center w-100 mb-2">
                                  <input class="mt-0 me-2" readonly onclick="return false;" type="checkbox" name="" id="" value=" WhatsApp"><span style="color: black; margin-left: 5px; font-weight: 500; font-size: 13px;"> WhatsApp</span>
                                </div>
                              </div>
                            </div>
                          </div>
                          <div class="col-md-4 mt-3 text-end align-self-end">
                            <label for=""></label>
                            <button disabled class="form-comtrol btn btn-danger">Submit</button>
                          </div>
                      </div>
                      <div class="row my-1">
                      <?php } elseif (!empty($email) && !empty($otp)) { ?>
                        <div class="col-md-12">
                          <label for="">Email ID</label>
                          <input type="email" name="" id="" value="{{ $email }}" class="form-control" readonly required>
                        </div>

                        <!-- <div class="col-md-2">
                                <button type="submit" name="save" value="1" class="btn btn-danger form-control openopt"> Get OTP</button>
                              </div> -->
                        <!-- 
                              <div class="col-md-12">
                                <label for="">OTP</label>
                                <input type="number" name="otp" id="otp" value="{{ $otp }}" readonly class="form-control" required>
                                <input type="hidden" name="ses_email" value="<?= $email ?>">
                              </div> -->

                        <div class="col-md-12 mt-2">
                          <label for="your_name">Your Name</label>
                          <input type="text" name="your_name" id="" class="form-control" required>
                          <!--@error('your_name')-->
                          <!--    <span class="text-danger">{{ $message }}</span>-->
                          <!--@enderror-->
                        </div>

                        <div class="col-md-12 mt-2">
                          <label for="organization_name">Organization Name</label>
                          <input type="text" name="organization_name" id="" class="form-control" required>
                          <input type="hidden" name="ses_email" value="<?= $email ?>">
                          <!--@error('organization_name')-->
                          <!--    <span class="text-danger">{{ $message }}</span>-->
                          <!--@enderror-->
                        </div>

                        <div class="belowerror">

                          <label class="mt-2" for="" style="margin-left: 5px;">Area of work</label><br>
                          @foreach($areasOfWork as $area)
                          <div class="col-md-6">
                            <div class="d-flex align-items-center w-100 mb-2">
                              <input type="checkbox" class="mt-0 me-2" name="area_name[]" value="{{ $area->id }}"><span style="color: black; font-weight: 500;"> {{ $area->name }}</span>
                            </div>
                          </div>
                          @endforeach
                        </div>

                        <!-- </div> -->
                        <div class="col-md-12 mt-2">
                          <label for="">Country</label>
                          <select class="form-control basic-select @error('country_id') is-invalid @enderror select2-search" name="country_id" data-live-search="true" data-live-search-style="startsWith" id="country_id">
                            <option value="">Select Country</option>
                            @foreach($countries as $countrydata)
                            <option value="{{ $countrydata->id }}">
                              {{ $countrydata->name }}
                            </option>
                            @endforeach
                          </select>
                        </div>

                        <div class="col-md-12 mt-2" id="stateProvinceContainer" style="display: none;">
                          <label for="">Select State/Province</label>
                          <div class="belowerror">
                            <div class="col-md-12">
                              <ul id="Dependcountry">
                                <li> <input id="selectAll" type="checkbox"> <label for='selectAll'>Select All</label></li>
                                @foreach($state as $row)
                                <div class="col-md-6">
                                  <li><input type="checkbox" id="state_id" name="state_id[]" value="{{$row['state_id']}}" /> <label style="font-weight: 500; font-size: 13px;" for="{{$row['state_id']}}">{{$row['state_name']}}</label></li>
                                </div>
                                @endforeach
                              </ul>
                            </div>
                          </div>
                        </div>

                        <div class="col-md-8">
                          <div class="belowerror">
                            <label for="" class="mt-2">What type of alert you need?</label><br>
                            <div class="col-md-4">
                              <div class="d-flex align-items-center w-100 mb-2">
                                <input type="checkbox" class="mt-0 me-2" name="alert_type[]" id="" value=" Email"><span style="color: black; margin-left: 5px; font-weight: 500; font-size: 13px;"> Email ID</span>
                              </div>
                            </div>
                            <div class="col-md-4">
                              <div class="d-flex align-items-center w-100 mb-2">
                                <input type="checkbox" class="mt-0 me-2" name="alert_type[]" id="" value=" WhatsApp"><span style="color: black; margin-left: 5px; font-weight: 500; font-size: 13px;"> WhatsApp</span>
                              </div>
                            </div>
                          </div>
                        </div>

                        <div class="col-md-4 mt-3 text-end align-self-end">
                          <button name="save" value="3" class=" add-data form-comtrol btn btn-danger">Submit</button>
                        </div>

                      <?php } else { ?>
                        <div class="col-md-10">
                          <label for="" style="margin-left: 5px;">Email ID</label>
                          <input type="email" name="email_id" id="email" class="form-control" required>
                        </div>
                        <div class="col-md-2" style="margin-top: 28px;">
                          <button type="submit" name="save" value="1" class="btn btn-danger form-control openopt"> Get OTP</button>
                        </div>
                        <div class="col-md-12 mt-2">
                          <label for="message">Your Name</label>
                          <input type="text" name="" id="" class="form-control" readonly>
                        </div>

                        <div class="col-md-12 mt-2">
                          <label for="message">Organization Name</label>
                          <input type="text" name="" id="" class="form-control" readonly>
                          <input type="hidden" name="ses_email" value="<?= $email ?>">
                        </div>

                        <label class="mt-2" for="" style="margin-left: 5px;">Area of work</label><br>
                        @foreach($areasOfWork as $area)
                        <div class="col-md-6">
                          <div class="d-flex align-items-center w-100 mb-2">
                            <input type="checkbox" class="mt-0 me-2" name="" value="{{ $area->id }}" readonly="readonly" onclick="return false;">
                            <span style="color: black;"> {{ $area->name }}</span>
                          </div>
                        </div>
                        @endforeach

                        <!-- </div> -->
                        <div class="col-md-12 mt-2">
                          <label for="">Country</label>
                          <select name="" readonly disabled class="form-control">
                            <!-- <option value="">Select Country</option> -->
                            <option value="india" selected>Select Country</option>
                          </select>
                        </div>

                        <!-- <div class="col-md-12 mt-2">
                            <label for="">Select State/ Province</label>
                            <div class="col-md-12">
                              <ul>
                                <li>
                                  <input id="" readonly type="checkbox" onclick="return false;">
                                  <label for="">Select All</label>
                                </li>
                                @php $a=1; $b=1; @endphp
                                @foreach($state as $row)
                                <div class="col-md-6">
                                  <li>
                                    <input readonly type="checkbox" id="{{$a++}}" name="" value="{{$row['state_id']}}" onclick="return false;">
                                    <label style="font-weight: 500; font-size: 13px;" for="{{$b++}}">{{$row['state_name']}}</label>
                                  </li>
                                </div>
                                @endforeach
                              </ul
                            </div>
                          </div> -->

                        <div class="col-md-8">
                          <label for="" class="mt-2">What type of alert you need?</label>
                          <div class="row">
                            <div class="col-md-4 ">
                              <div class="d-flex align-items-center w-100 mb-2">
                                <input class="mt-0 me-2" readonly onclick="return false;" type="checkbox" name="" id="" value="Email"><span style="color: black; margin-left: 0px; font-weight: 500; font-size: 13px;"> Email ID</span>
                              </div>
                            </div>
                            <div class="col-md-4">
                              <div class="d-flex align-items-center w-100 mb-2">
                                <input class="mt-0 me-2" readonly onclick="return false;" type="checkbox" name="" id="" value=" WhatsApp"><span style="color: black; margin-left: 0px; font-weight: 500; font-size: 13px;"> WhatsApp</span>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="col-md-4 mt-3 text-end align-self-end">
                          <!-- <label for=""></label> -->
                          <button disabled class="form-comtrol btn btn-danger">Submit</button>
                        </div>

                      <?php } ?>

                      </div>
                    </div>
                  </form>
                </div>
              </div>
      </section>
    </div>

  </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
  $(document).ready(function() {

    var oldState = "{{ old('state_id') }}";

    function loadStates(country_id) {
      $.ajax({
        url: "{{ route('getCountryStatedatechecck') }}",
        method: "POST",
        data: {
          _token: "{{ csrf_token() }}",
          country_id: country_id,
          ssstate: oldState
        },
        success: function(response) {
          $('#Dependcountry').html(response);

          if (oldState) {
            $('#state_id').val(oldState);
          }
        }
      });
    }

    var selectedCountry = $('#country_id').val();
    if (selectedCountry !== '') {
      loadStates(selectedCountry);
    }

    $("#country_id").change(function() {
      var country_id = $(this).val();
      loadStates(country_id);
    });
  });
</script>
<script>
  $(document).ready(function() {
    $(".openopt").on("click", function() {
      console.log("Button clicked"); // Check if the button click event is triggered
      $("#otpif").css("display", "block");
    });

    $("#selectAll").click(function() {
      $("ul input[type=checkbox]").prop("checked", $(this).prop("checked"));
    });

    $("ul input[type=checkbox]").click(function() {
      if (!$(this).prop("checked")) {
        $("#selectAll").prop("checked", false);
      }
    });
  });
</script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.3/jquery.validate.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.3/additional-methods.min.js"></script>
<style>
  label.error {
    color: red;
    font-size: 12px;
    margin-top: 5px;
  }
</style>
<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
<script>
  $(document).ready(function() {
    $.validator.addMethod("alphaOnly", function(value, element) {
      return this.optional(element) || /^[a-zA-Z\s]*$/.test(value);
    }, "Please enter only alphabetic characters.");
    $.validator.addMethod("noSpace", function(value, element) {
      return value == '' || value.trim().length != 0;
    }, "Starting with white spaces are not allowed.");
    $("form").validate({
      rules: {
        email_id: {
          required: true,
          email: true,
          noSpace: true
        },
        otp: {
          required: true,
          digits: true,
          noSpace: true
        },
        your_name: {
          required: true,
          alphaOnly: true,
          noSpace: true
        },
        organization_name: {
          required: true,
          noSpace: true
        },
        'area_name[]': {
          required: true
        },
        country_id: "required",
        'state_id[]': {
          required: true
        },
        'alert_type[]': {
          required: true
        }
      },
      // Specify validation error messages
      messages: {
        email_id: {
          required: "Please enter your Email ID",
          email: "Please enter a valid Email ID"
        },
        otp: {
          required: "Please enter your OTP",
          digits: "Please enter only digits for OTP"
        },
        your_name: {
          required: "Please enter your name",
          alphaOnly: "Please enter only alphabetic characters"
        },
        organization_name: {
          required: "Please enter your organization name",
          noSpace: "Starting with white spaces are not allowed"
        },
        organization_name: "Please enter your organization name",
        'area_name[]': "Please select at least one area of work",
        country_id: "Please select your country",
        'state_id[]': "Please select at least one state",
        'alert_type[]': "Please select at least one alert type"
      },

      submitHandler: function(form) {
        // swal("Success!", "", "success");
        form.submit();
      },
      errorPlacement: function(error, element) {
        if (element.attr("type") === "checkbox") {
          error.insertAfter(element.closest(".belowerror"));
        } else {
          error.insertAfter(element);
        }
      }
    });
  });
</script>

<script>
  $(document).ready(function() {
    $('#country_id').change(function() {
      var selectedCountry = $(this).val();
      if (selectedCountry !== '') {
        $('#stateProvinceContainer').show();
      } else {
        $('#stateProvinceContainer').hide();
      }
    });
  });
</script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Get the form element
        var form = document.getElementById('myForm');

        // Check if form exists
        if (form) {
            // Store initial form values
            var initialFormValues = {};

            // Loop through form fields and store their initial values
            for (var i = 0; i < form.elements.length; i++) {
                var element = form.elements[i];
                if (element.type !== 'submit') {
                    if (element.type === 'checkbox') {
                        initialFormValues[element.name] = element.checked;
                    } else {
                        initialFormValues[element.name] = element.value;
                    }
                }
            }

            // Listen for beforeunload event (when the user navigates away from the page)
            window.addEventListener('beforeunload', function() {
                // Loop through form fields
                for (var i = 0; i < form.elements.length; i++) {
                    var element = form.elements[i];
                    // Check if field value has changed from its initial value
                    if (element.type !== 'submit') {
                        if (element.type === 'checkbox' && element.checked !== initialFormValues[element.name]) {
                            // If checkbox value has changed, revert it back to initial state
                            element.checked = initialFormValues[element.name];
                        } else if (element.value !== initialFormValues[element.name]) {
                            // If it's not a checkbox and value has changed, clear the field value
                            element.value = '';
                        }
                    }
                }
            });
        }
    });
</script>

@endsection