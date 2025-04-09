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
    color: #a94442 !important;
    background-color: #f2dede !important;
    border-color: #ebccd1 !important;
    margin: auto;
  }
  .ijobs_first_sidebar_main_wrapper{
    min-height: calc(100vh - 2rem);
  }
</style>
<div class="ijobs_first_sidebar_main_wrapper">
  <div class="container">
    <div class="row my-1">
      <div class="col-md-9">
        <section class="content">
          <div class="container-fluid">
            <div class="row my-1">
              <?php
              $email = session()->get('email_id');
              $verifie_email = session()->get('email_for_edit');
              $otp = session()->get('otpp');
              $validotp = session()->get('otpv');
              ?>

              <body class="bg-light">
                <div class="container py-1">
                  <div class="card">
                    <div class="card-header" style="background-color: #ff0000;z-index: 0;">
                      <h3 class="text-center text-white">
                        Subscribe to Funding Alert
                      </h3>
                    </div>
                    @if ($errors->has('error'))
                    <div id="errorMessage" class="alert alert-danger" role="alert">
                      {{ $errors->first('error') }}
                      <!-- <i class="fa-sharp fa-solid fa-xmark" onclick="closeErrorMessage()"></i> -->
                      <button style="float: inline-end;color: black; font-size: 35px; border: none;background-color: transparent;" onclick="closeErrorMessage()" class="fa-sharp fa-solid fa-xmark">&times;</button>
                    </div>
                    @endif
                    <script>
                      function closeErrorMessage() {
                        var errorMessage = document.getElementById('errorMessage');
                        errorMessage.style.display = 'none';
                      }
                    </script>
                    
                    <?php
                    $show = "";
                    $message = Session::get('otpv');
                    if ($message != "" && $message = "otpv") {
                      $show = "display:none";
                    }
                    ?>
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
                    <form id="myForm" method="POST" action="{{ route('edit-form') }}" enctype="multipart/form-data">
                      @csrf
                      <div class="card-body">
                        <div class="row my-1">
                          <?php if (!empty($verifie_email)) { ?>
                            <div class="col-md-10" style="<?= $show; ?>">
                              <label for="">Email ID</label>
                              <input type="email" name="ses_email" id="email" value="{{ $verifie_email }}" class="form-control" readonly required>
                            </div>
                            <div class="col-md-10 mt-2" style="<?= $show; ?>">
                              <label for="">OTP</label>
                              <input type="number" min='0' name="otp" id="otp" class="form-control" required>
                              <input type="hidden" name="ses_email" value="<?= $verifie_email ?>">
                            </div>
                            <div class="col-md-2 mt-3" style="<?= $show ?>">
                              <label for=""></label>
                              <button type="submit" name="save" value="2" class="btn btn-danger form-control openopt">Get Details</button>
                            </div>
                            @if($message = Session::get('otpv'))

                            <div class="col-md-12">
                              <label for="">Email ID</label>
                              <input type="email" name="" id="" value="{{ $verifie_email }}" class="form-control" readonly required>
                            </div>
                            <div class="col-md-12 mt-2">
                              <label for="your_name">Your Name</label>
                              <input type="text" name="your_name" id="your_name" class="form-control" value="{{ old('your_name', $sendMail->your_name) }}" required>
                            </div>

                            <div class="col-md-12 mt-2">
                              <label for="organization_name">Organization Name</label>
                              <input type="text" name="organization_name" id="organization_name" class="form-control" value="{{ old('organization_name', $sendMail->organization_name) }}" required>
                              <input type="hidden" name="ses_email" value="<?= $email ?>">
                            </div>
                           
                            <div class="belowerror">
                          <label style="margin-left: 5px" class="mt-2" for="">Area of work</label><br>
                          @foreach($areasOfWork as $area)
                          <div class="col-md-6">
                          <div class="d-flex align-items-center w-100 mb-2">
                            <input type="checkbox" class="mt-0 me-2" name="area_name[]" value="{{ $area->id }}" @if(in_array($area->name, $names)) checked @endif>
                            <span style="color: black; font-weight: 500;">{{ $area->name }}</span>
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
                                <option value="{{ $countrydata->id }}" @if($countrydata->id == $sendMail->country_id) selected @endif>
                                  {{ $countrydata->name }}
                                </option>
                                @endforeach
                              </select>
                            </div>
                            <?php if (!empty($State)) { ?>
                              <div class="col-md-12 mt-2" id="">
                                <label for="">Select State/Province </label>
                                <div class="belowerror">
                                  <div class="col-md-12">
                                    <ul id="Dependcountry">
                                      <li>
                                        <input id="selectAll" type="checkbox">
                                        <label for='selectAll'>Select All</label>
                                      </li>
                                      <?php foreach ($state as $row) : ?>
                                        <div class="col-md-6">
                                          <li>
                                            <input type="checkbox" id="state_id" name="state_id[]" value="<?= $row->id ?>" <?php if (in_array($row->id, $State)) : ?> checked <?php endif; ?>>
                                            <label style="font-weight: 500; font-size: 13px;" for="<?= $row->id ?>"><?= $row->name ?></label>
                                          </li>
                                        </div>
                                      <?php endforeach; ?>
                                    </ul>
                                  </div>
                                </div>
                              </div>
                            <?php } ?>
                            <div class="col-md-8">
                              <div class="belowerror">
                                <label for="" class="">What type of alert you need?</label><br>
                                <div class="col-md-4">
                                  <input type="checkbox" name="alert_type[]" id="" value="Email" <?= (strpos($sendMail->alert_type, 'Email') !== false) ? 'checked' : ''; ?>>
                                  <label style="color: black; margin-left: 5px; font-weight: 500; font-size: 13px;"> Email ID</label>
                                </div>
                                <div class="col-md-4">
                                  <input type="checkbox" name="alert_type[]" id="" value="WhatsApp" <?= (strpos($sendMail->alert_type, 'WhatsApp') !== false) ? 'checked' : ''; ?>>
                                  <label style="color: black; margin-left: 5px; font-weight: 500; font-size: 13px;"> WhatsApp</label>
                                </div>
                              </div>
                              </div>
                              <div class="col-md-4 mt-3 text-end align-self-end">
                                <button name="save" value="3" class=" add-data form-comtrol btn btn-danger">Update</button>
                              </div>
                              @endif
                           
                            <div class="row my-1">
                            <?php } elseif (!empty($send)) { ?>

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

    // var selectedCountry = $('#country_id').val();
    // if (selectedCountry !== '') {
    //   loadStates(selectedCountry);
    // }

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
    $("form").validate({
      rules: {
        email_id: {
          required: true,
          email: true
        },
        otp: {
          required: true,
          digits: true
        },
        your_name: {
          required: true,
          alphaOnly: true // Add alphabet validation
        },
        organization_name: "required",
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
          required: "Please enter your email id",
          email: "Please enter a valid email id"
        },
        otp: {
          required: "Please enter your OTP",
          digits: "Please enter only digits for OTP"
        },
        your_name: {
          required: "Please enter your name",
          alphaOnly: "Please enter only alphabetic characters"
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