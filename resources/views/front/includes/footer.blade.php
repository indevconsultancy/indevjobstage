<div class="ijobs_main_footer_img_wrapper my-footer">
	<div class="ijobs_footer_main_wrapper">
		<div class="container">
			<div class="row">
				<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
					<div class="ijobs_bottom_footer_Wrapper">
						<div class="row">
							<div class="col-lg-8 col-md-8 col-sm-12 col-xs-12">
								<div class="ijobs_bottom_footer_left_cont">
									<p>&copy; 2021 IndevJobs. All Rights Reserved. <!--| Technology Partner: <a href="http://indevconsultancy.com/" target="_blank">  Indev Consultancy Pvt. Ltd</a></p>-->
								</div>
								<div class="ijobs_bottom_top_scrollbar_wrapper ">
									<a href="javascript:" id="back-to-top"><i class="fa fa-angle-up"></i></a>
								</div>
							</div>
							<div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
								<div class="ft-right-div">
									<div class="social-links me-4">
										<a href="https://www.facebook.com/indev.jobs.378/" target="_blank" class="fs-4 me-2"><i class="fa fa-facebook"></i></a>
										<a href="https://www.instagram.com/indev.jobs/" target="_blank" class="fs-4 me-2"><i class="fa fa-instagram"></i></a>
										<a href="https://www.linkedin.com/groups/1898204/" target="_blank" class="fs-4 me-2"><i class="fa fa-linkedin"></i></a>
										<a href="https://x.com/indevjobs" target="_blank" class="fs-4 me-2"><i class="fa fa-twitter"></i></a>
										<!-- <a href="https://youtube.com/yourchannel" target="_blank" class="fs-4 me-2"><i class="fa fa-youtube"></i></a> -->
									</div>
									<div>
										<a href="#" target="_blank">Disclaimer</a> | <a href="#" target="_blank">Privacy Policy</a>
									</div>
								</div>

							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<!-- jp footer Wrapper End -->

<!--main js file start-->
<script src="{{ asset('assets/js/jquery-ui-1.12.1.js')}}"></script>
<script src="{{ asset('assets/js/bootstrap.js')}}"></script>
<script src="{{ asset('assets/js/jquery.menu-aim.js')}}"></script>
<script src="{{ asset('assets/js/jquery.countTo.js')}}"></script>
<script src="{{ asset('assets/js/jquery.inview.min.js')}}"></script>
<script src="{{ asset('assets/js/owl.carousel.js')}}"></script>
<script src="{{ asset('assets/js/modernizr.js')}}"></script>
<script src="{{ asset('assets/js/select2.full.min.js')}}"></script>
<script src="{{ asset('assets/js/slick.js')}}"></script>
<script src="{{ asset('assets/js/jquery.sumoselect.min.js')}}"></script>
<script src="{{ asset('assets/js/jquery.validate.min.js')}}"></script>
<script src="{{ asset('assets/js/custom.js')}}"></script>
<script src="https://jeremyfagis.github.io/dropify/dist/js/dropify.min.js"></script>

<script>
	jQuery(function($) {
		var path = window.location.href;
		$("ul.navbar-nav a").each(function() {
			if (this.href === path) {
				$(this).parent().addClass("active");
				$(this).parent().parent().parent().addClass("active");
				$(this).addClass("active");
			}
		});
	});
</script>

<script>
	jQuery(document).ready(function() {
		jQuery('.partner-slider1').slick({
			draggable: false,
			slidesToShow: 4,
			infinite: true,
			slidesToScrol1: 1,
			autoplay: true,
			autoplaySpeed: 0,
			arrows: false,
			// prevArrow: "<button type='button' class='slick-prev pull-left'><i class='fa fa-angle-left' aria-hidden='true'></i></button>",
			// nextArrow: "<button type='button' class='slick-next pull-right'><i class='fa fa-angle-right' aria-hidden='true'></i></button>",
			speed: 3000,
			easing: 'linear',
			variableWidth: true,
			pauseOnHover: true,
			// slide: '.partner-slider1 .group',
			swipeToSlide: true,
		});
		jQuery('.partner-slider1').hover(function() {
			//jQuery('.slider').slick("slickSetOption", "slidesToScroll", 0, false);

		}, function() {
			//jQuery('.slider').slick("slickSetOption", "slidesToScroll", 1, false);                
		});
		jQuery('.partner-slider1 .item').hover(function() {
			var $neededSpace = (170 + 95);
			jQuery(this).removeClass('display-left');


			var $myPosX = ((jQuery('.partner-slider1').offset().left) + (jQuery('.partner-slider1').outerWidth(true))) - jQuery(this).offset().left;

			if ($myPosX < $neededSpace) {
				jQuery(this).addClass('display-left');

			}
		});
		jQuery('.prev').click(function() {
			alert("!");
			jQuery('.partner-slider1').slick('slickPrev');

		});
		jQuery('.next').hover(function() {
			jQuery('.partner-slider1').slick('slidesToScroll', 1, true, false);


		});

		// Custom carousel nav
		// jQuery('.our-partner-left').click(function() {
		// 	jQuery('.partner-slider1').slick('slickPrev');

		// });

		// jQuery('.our-partner-right').click(function(e) {
		// 	e.preventDefault();
		// 	jQuery('.partner-slider1').slick('slickNext');

		// });


	});
</script>
<script>
	var allslides = document.querySelector(".partner-slider1");
	for (var i = allslides.children.length; i >= 0; i--) {
		allslides.appendChild(allslides.children[Math.random() * i | 0]);
	};
</script>

<script>
	$('.mt-select, .login-mt-select').SumoSelect({
		selectAll: true,
	});
	$(document).ready(function() {
		var yearend = new Date().getFullYear();
		var yearstart = yearend - 18;
		var newstart = yearstart - 80;
		$('.datepicker').datepicker({
			changeMonth: true,
			changeYear: true,
			dateFormat: 'dd-mm-yy',
			yearRange: newstart + ":" + yearstart,
			maxDate: '-18y',
			autoclose: true,
		});
	});
	$(document).ready(function() {
		var yearend = new Date().getFullYear();
		var yearstart = yearend;
		var newstart = yearstart - 40;
		$('.datepicker_new').datepicker({
			changeMonth: true,
			changeYear: true,
			dateFormat: 'dd-mm-yy',
			yearRange: newstart + ":" + yearstart,
			maxDate: '0y',
			autoclose: true,
		});
	});
</script>
<script>
	$(document).ready(function() {
		var yearend = new Date().getFullYear();
		var yearstart = yearend;
		var newstart = yearstart;
		$('.datepicker_d').datepicker({
			changeMonth: true,
			changeYear: true,
			dateFormat: 'dd-mm-yy',
			yearRange: newstart + ":" + yearstart,
			//maxDate: '-18y',
			autoclose: true,
		});
	});
</script>
<script>
	$("#edit-summary").click(function() {
		$('#summary').show();
		$(this).hide();
	});
	$("#hide-summary").click(function() {
		$('#summary').hide();
		$('#edit-summary').show();
	});
</script>

<script>
	$('.multiple-select-select5').select2({
		placeholder: "Multiple country Selection",
		maximumSelectionLength: 6,
		closeOnSelect: false
	});
	$('.multiple-select-select4').select2({
		placeholder: "Multiple country Selection",
		maximumSelectionLength: 6,
		closeOnSelect: false
	});
	$('.multiple-select-select3').select2({
		placeholder: "Multiple State Selection",
		maximumSelectionLength: 6,
		closeOnSelect: false
	});
	$('.multiple-select-select2').select2({
		placeholder: "Multiple Skill Selection",
		maximumSelectionLength: 6,
		closeOnSelect: false
	});

	$("#msform").validate({
		rules: {
			name: "required",
			country: "required",
			country_id: "required",
			email: {
				required: true,
				email: true
			},
			phone: {
				required: true,
				number: true,
				maxlength: 10,
				minlength: 10
			},
			job_type: "required",
			fundind_type: "required",
		},
		messages: {
			name: "Please specify your namee",
			email: "Please enter a valid email id",
			country_id: "Please select your country",
			phone: "Please enter a valid phone number",

		}
	})
	// jobseeker validation
	$.validator.addMethod('filesize', function(value, element, arg) {
		if (element.files[0].size <= arg) {
			return true;
		} else {
			return false;
		}
	});
	$("#jsform2").validate({
		rules: {
			dob: "required",
			gender: "required",
			skill_sets: "required",
			experience_id: "required",
			qualification_id: "required",
			pic: {
				required: false,
				// extension: "jpg | jpeg | png",
				// filesize : 100,
				//accept:"image/jpeg,image/png",
				//filesize: 100   //max size 100 kb
			},
			cv: {
				required: true,
			},
		},
		messages: {
			dob: "Please specify your date of birth",
			gender: "Please specify your gender",
			skill_sets: "Please select atleast one skill",
			phone: "Please enter a valid phone number",
			experience_id: "Please specify your experience",
			qualification_id: "Please specify your qualification",
			// pic: {
			// required: 'This field is required',
			// extension: "Please Select a valid extention",
			// filesize: 'max size must be equal to or less than 100 kb'
			// },
		}
	})

	$.validator.addMethod("specialChars", function(value, element) {
		var regex = new RegExp("^[a-zA-Z ]+$");
		var key = value;

		if (!regex.test(key)) {
			return false;
		}
		return true;
	}, "please use only alphanumeric or alphabetic characters");
	$("#regform").validate({
		rules: {
			full_name: {
				required: true,
				specialChars: true
			},
			country: "required",
			country_id: "required",
			state_id: "required",
			captcha: "required",
			qualification_id: "required",
			gender: "required",
			experance_id: "required",
			mobile_number: {
				required: true,
				number: true,
				maxlength: 10,
				minlength: 10
			},
			email: {
				required: true,
				email: true
			},
		},
		messages: {
			full_name: "Please specify your name.",
			email: "Please enter a valid email ID.",
			country_id: "Please select your country.",
			state_id: "Please select your State/Province/City.",
			mobile_number: "Please enter a valid mobile number.",
			experience_id: "Please specify your experience",
			qualification_id: "Please specify your qualification",
			gender: "Please specify your gender",
			captcha: "Please enter captcha.",
		}

	})
	$.validator.addMethod("pwcheck", function(value) {
		return /^[A-Za-z0-9\d=!\-@._*#$]*$/.test(value) // consists of only these
			&&
			/[a-z]/.test(value) // has a lowercase letter
			&&
			/\d/.test(value) // has a digit
	});
	$("#cngform").validate({
		rules: {
			new_password: {
				required: true,
				pwcheck: true,
				minlength: 8
			},
			confirm_password: {
				required: true,
				equalTo: "#new_password"
			},
		},
		messages: {
			new_password: {
				required: "Please provide a password",
				minlength: "Your password must be at least 8 characters long",
				pwcheck: "Password must contain special character, number, text, and minimum length should be 8"
			},
			confirm_password: {
				required: "Please provide a password",
				equalTo: "Please enter the same password as above"
			},

		}

	})
	/////
	$.validator.addMethod("pwcheck", function(value) {
		return /^[A-Za-z0-9\d=!\-@._*#$]*$/.test(value) // consists of only these
			&&
			/[a-z]/.test(value) // has a lowercase letter
			&&
			/\d/.test(value) // has a digit
	});
	$("#lgform").validate({
		rules: {
			email: {
				required: true,
				email: true,

			},
			captcha: "required",
		},
		messages: {
			email: "Please enter a valid email id.",
			password: "Please enter a valid password.",
			captcha: "Please enter captcha."
		}

	})
	//////
	$("#rstform").validate({
		rules: {
			password: {
				required: true,
				pwcheck: true,
				minlength: 8
			},
			password_confirmation: {
				required: true,
				equalTo: "#password"
			},
		},
		messages: {
			password: {
				required: "Please provide a password",
				minlength: "Your password must be at least 8 characters long",
				pwcheck: "Password must contain special character, number, text, and minimum length should be 8"
			},
			password_confirmation: {
				required: "Please provide a password",
				equalTo: "Please enter the same password as above"
			},

		}

	})
	$('#send-can-email').attr("disabled", "disabled");
	$('#jobseeker-select input[type=checkbox]').change(function() {
		//alert('running');
		slected_can = Array();
		$("#jobseeker-select input[type=checkbox]:checked").each(function() {
			slected_can.push($(this).val());
		});
		var total_count = $('#jobseeker-select').find('input[name="jobseeker_candidate[]"]:checked').length;
		if (total_count > 0) {
			$('#send-can-email').removeAttr("disabled");
		} else {
			$('#send-can-email').attr("disabled", "disabled");
		}
		$('#selected-profile').html(total_count);
		$('#jobseeker-select input[name="profiles"]').val(slected_can);

		// console.log(slected_can);
		// console.log(total_count);
	});
</script>

<script>
	$('.dropify').dropify();
</script>
<script>
	$('.dropify-dp').dropify({
		messages: {
			'default': 'Drag and drop a file here or click',
			'replace': 'Drag and drop or click to replace',
			'remove': 'Remove',
			'error': 'the file size is too big please select less than 100kb'
		}
	});
	$('.dropify-cv').dropify({
		messages: {
			'default': 'Drag and drop a file here or click',
			'replace': 'Drag and drop or click to replace',
			'remove': 'Remove',
			'error': 'the file size is too big please select less than 300kb'
		}
	});
</script>
<script>
	dob = new Date($('#agetext').attr('value'));
	var today = new Date();
	var age = Math.floor((today - dob) / (365.25 * 24 * 60 * 60 * 1000));
	//alert(dob);
	$('#agetext').text(age);
	$(document).ready(function() {
		(function(a) {
			a.fn.gdocsViewer = function(b) {
				var c = {
					width: "100%",
					height: "1200"
				};
				if (b) {
					a.extend(c, b)
				}
				return this.each(function() {
					var d = a(this).attr("href");
					var e = d.substring(d.lastIndexOf(".") + 1);
					if (/^(tiff|pdf|ppt|pps|doc|docx)$/.test(e)) {
						a(this).after(function() {
							var g = a(this).attr("id");
							var f = (typeof g !== "undefined" && g !== false) ? g + "-gdocsviewer" : "";
							return '<div id="' + f + '" class="gdocsviewer"><iframe id="iframe-doc" src="https://docs.google.com/viewer?embedded=true&url=' + encodeURIComponent(d) + '" width="' + c.width + '" height="' + c.height + '" style="border: none;"></iframe></div>'
						})
					}
				})
			}
		})(jQuery);
		//$('a.embed').gdocsViewer();
		$('a.embed').gdocsViewer();


		var head = $("#iframe-doc").contents().find("head");
		var css = '<style type="text/css">' +
			'.ndfHFb-c4YZDc-Wrql6b{background:white}; ' +
			'</style>';
		$(head).append(css);
	});
	$('.agecal').each(function() {
		dob = new Date($(this).attr('value'));
		var today = new Date();
		var age = Math.floor((today - dob) / (365.25 * 24 * 60 * 60 * 1000));
		//alert(dob);
		$(this).text(age);
	});

	$('body').on('focus', ".datepicker_new", function() {
		$(this).datepicker();
	});
	$('body').on('focus', ".datepicker_d", function() {
		$(this).datepicker();
	});
	$('body').on('focus', ".datepicker", function() {
		$(this).datepicker();
	});


	$.validator.addMethod("specialChars", function(value, element) {
		var regex = new RegExp("^[a-zA-Z ]+$");
		var key = value;

		if (!regex.test(key)) {
			return false;
		}
		return true;
	}, "please use only alphanumeric or alphabetic characters");
	$("#recuform").validate({
		rules: {
			full_name: {
				required: true,
				specialChars: true
			},
			country: "required",
			country_id: "required",
			captcha: "required",
			organization: "required",
			mobile_number: {
				required: true,
				number: true,
				maxlength: 10,
				minlength: 10
			},
			email: {
				required: true,
				email: true
			},
		},
		messages: {
			full_name: "Please specify your name.",
			email: "Please enter a valid email ID.",
			country_id: "Please select your country.",
			organization: "Please enter your organization.",
			mobile_number: "Please enter a valid mobile number.",
			captcha: "Please enter captcha.",
		}

	})
</script>
<script>
	$('#recUpdate').on('click', function() {
		//	alert("hii");
		var rec_name = $('#cperson_name').val();
		var org_name = $('#org_name').val();
		var recmobil = $('#recmobil').val();
		var recemail = $('#recemail').val();
		$.ajax({
			headers: {

				'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
			},
			url: "{{ url('/editrec') }}",
			type: "post",
			data: {
				cperson_name: $('#cperson_name').val(),
				org_name: $('#org_name').val(),
				recmobil: $('#recmobil').val(),
				recemail: $('#recemail').val(),
				_token: '{{ csrf_token() }}'
			},
			success: function(Result) {
				// alert(Result.status);
				if (Result.status) {
					localStorage.setItem("Status", Result.status)
					window.location.reload();
				}

			}
		})
	});
</script>
<script src="{{ asset('assets/toastr/toastr.min.js')}}"></script>
<link rel="stylesheet" type="text/css" href="{{ asset('assets/toastr/toastr.min.css')}}" />
<script>
	$(document).ready(function() {
		//get it if Status key found
		// console.log(localStorage.getItem("Status"));
		if (localStorage.getItem("Status")) {
			toastr.success('Data updated successfully', ' Alert', {
				timeOut: 5000
			});
			localStorage.clear();
		}
	});
</script>
<script>
	$("#recmobil").on("keypress keyup blur", function(event) {
		$(this).val($(this).val().replace(/[^\d].+/, ""));
		if ((event.which < 48 || event.which > 57)) {
			event.preventDefault();
		}
	});
</script>
<script>
	//   const inputField = document.getElementById('org_name','c_person');
	//   const errorMessage = document.getElementById('error-message');

	const nameInput = document.getElementById('org_name');
	const cInput = document.getElementById('cperson_name');
	const mobileInput = document.getElementById('recmobil');

	const nameError = document.getElementById('name-error');
	const emailError = document.getElementById('c-error');
	const passwordError = document.getElementById('mobile-error');

	function validateName() {
		if (nameInput.value.trim() === '') {
			nameError.style.display = 'block';
		} else {
			nameError.style.display = 'none';
		}
	}

	function validateCp() {
		if (cInput.value.trim() === '') {
			emailError.style.display = 'block';
		} else {
			emailError.style.display = 'none';
		}
	}

	function validatemobile() {
		if (mobileInput.value.trim() === '') {
			passwordError.style.display = 'block';
		} else {
			passwordError.style.display = 'none';
		}
	}
	nameInput.addEventListener('input', validateName);
	cInput.addEventListener('input', validateCp);
	mobileInput.addEventListener('input', validatemobile);
</script>
<script>
	function FilterValidate(rr) {
		const myButton = document.getElementById('filter-submit');
		if (rr != '') {
			// Remove the disabled attribute
			myButton.removeAttribute('disabled');
		} else {
			// Add the disabled attribute
			myButton.setAttribute('disabled', true);
		}
	}
</script>

<!-- faq script
<script>
        $(".faq-plus").on('click',function(){
            $(this).parent().parent().find('.faq-body').slideToggle();
        })
    </script> -->
</body>

</html>