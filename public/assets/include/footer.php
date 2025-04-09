<nav class="social">
  <ul>
    <li class="facebook"><a href="#">Facebook<i class="fa fa-facebook" aria-hidden="true"></i></a></li>
    <li class="linkedin"><a href="#">Linkedin<i class="fa fa-linkedin" aria-hidden="true"></i></a></li>
  </ul>
</nav>

 <!-- jp Newsletter Wrapper Start -->
    <div class="ijobs_main_footer_img_wrapper">   
        <!-- jp footer Wrapper Start -->
        <div class="ijobs_footer_main_wrapper">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="ijobs_bottom_footer_Wrapper">
                            <div class="row">
                                <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12">
                                    <div class="ijobs_bottom_footer_left_cont">
                                        <p>&copy; 2021 IndevJobs. All Rights Reserved. | Technology Partner: <a href="http://indevconsultancy.com/" target="_blank">  Indev Consultancy Pvt. Ltd</a></p>
                                    </div>
                                    <div class="ijobs_bottom_top_scrollbar_wrapper ">
                                        <a href="javascript:" id="back-to-top"><i class="fa fa-angle-up"></i></a>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
                                	<div class="ft-right-div">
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
    <script src="js/jquery_min.js"></script>
    <script src="js/jquery-ui-1.12.1.js"></script>
    <script src="js/bootstrap.js"></script>
    <script src="js/jquery.menu-aim.js"></script>
    <script src="js/jquery.countTo.js"></script>
    <script src="js/jquery.inview.min.js"></script>
    <script src="js/owl.carousel.js"></script>
    <script src="js/modernizr.js"></script>
    <script src="js/select2.full.min.js"></script>
    <script src="js/slick.js"></script>
    <script src="js/custom.js"></script>
    
    <script>
    $( function() {
      $( ".datepicker" ).datepicker({
		  selectMonth:true,
		  changeMonth: true,
		  changeYear: true
		  
	  });
    });
    </script>
    <script>
		
    	$("#edit-summary").click(function(){
			$('#summary').show();
			$(this).hide();
		});
		$("#hide-summary").click(function(){
			$('#summary').hide();
			$('#edit-summary').show();
		});
    </script>
    <script>
	   $('.header-search-toggle').click(function(){
		   //alert('hi...');
		   $(".header-search").toggleClass("active");
		   if($(".header-search").hasClass('active')){
			   $(this).html('<i class="fa fa-times"></i>');
		   }else{
			   $(this).html('<i class="fa fa-search"></i>');
		   }
	  });
		 // Focus
	  $('.text-field').focus(function() {
		if (true) {
	  
		  // Expand resoluts bar
		  setTimeout(function() {
			$('.resoult-tab').addClass('resoult-tab-active');
		  }, 199);
	  
		  // Ul title
		  setTimeout(function() { 
			$('.ul-title').animate({
			  opacity: 1
			}, 299);
		  }, 299);
		  // List fade in
		  setTimeout(function() {
			$('.li').addClass('li-active');
		  }, 0);
	  
		  // Icon
		  $('.search-icon').animate({
			opacity: .3
		  },69, 'linear', function() {
			// Icon
			$('.text-field').focusout(function() {
			  $('.search-icon').animate({
				opacity: 1
			  },69, 'linear',function() {
	  
				// Shrink resoluts bar
				setTimeout(function() {
				  $('.resoult-tab').removeClass('resoult-tab-active');
				}, 329);
	  
				// Ul title
				$('.ul-title').animate({
				  opacity: 0
				}, 299);
	  
				// List fade out
				setTimeout(function() {
				  $('.li').removeClass('li-active');
				}, 99);
				$('.li').animate({
				  opacity: 0
				}, 299);
			  });
			});
		  });
	  
		  // Text
		  $('.search-placeholder').animate({
			opacity: 0
		  }, 69, 'linear', function() {
	  
			// NO FOCUS
			$('.text-field').focusout(function() {
			  // if filled
			  if (true && $('.text-field').val().length >= 1 ) {
				$('.search-placeholder').css('opacity', '0');
				console.log('very valid');
			  } 
			  // if empty
			  else if (true && $('.text-field').val().length == 0 ) {
				$('.search-placeholder').animate({
				  opacity: 1
				},99);
				console.log('non valid');
			  }
			});
		  });
		  console.log('Focus');
		}
	  });
   </script>