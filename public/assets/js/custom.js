(function($){
  "use strict";
  
    jQuery(document).ready(function(){
		
		if (jQuery('#back-to-top').length) {
			var scrollTrigger = 100, // px
				backToTop = function () {
					var scrollTop = jQuery(window).scrollTop();
					if (scrollTop > scrollTrigger) {
						jQuery('#back-to-top').removeClass('show');
					} else {
						jQuery('#back-to-top').addClass('show');
					}
				};
			backToTop();
			jQuery(window).on('scroll', function () {
				backToTop();
			});
			jQuery('#back-to-top').on('click', function (e) {
				e.preventDefault();
				jQuery('html,body').animate({
					scrollTop: 0
				}, 700);
			});
		}
		
		
		
		
	jQuery(window).bind('scroll',function() {
		var navHeight = 80;// custom nav height
		(jQuery(window).scrollTop() > navHeight) ? jQuery('.gc_main_menu_wrapper').addClass('menu_fixed') : jQuery('.gc_main_menu_wrapper').removeClass('menu_fixed');
		if(jQuery( ".gc_main_menu_wrapper" ).hasClass( "menu_fixed" )){
			jQuery(".ijobs_first_sidebar_main_wrapper").css('padding-top','80px');
			jQuery('.gc_logo img').attr("src","https://indevjobs.org/public/assets/images/header/logo2.png")
		}else{
			jQuery('.gc_logo img').attr("src","https://indevjobs.org/public/assets/images/header/logo2.png");
			jQuery(".ijobs_first_sidebar_main_wrapper").css('padding-top','');
		}
	  });
	
		
		var adata = [
			{
				id: 0,
				text: 'Addis Ababa'
			},
			{
				id: 1,
				text: 'United State'
			},
			{
				id: 2,
				text: 'Delhi, India'
			},
			{
				id: 3,
				text: 'Bokaro, Jharkhand - India'
			},
			{
				id: 4,
				text: 'Ranchi, Jharkhand - India'
			},
			{
				id: 5,
				text: 'Addis Ababa'
			},
			{
				id: 6,
				text: 'United State'
			},
			{
				id: 7,
				text: 'Delhi, India'
			},
			{
				id: 8,
				text: 'Bokaro, Jharkhand - India'
			},
			{
				id: 9,
				text: 'Ranchi, Jharkhand - India'
			}
		];
		
		var country_list = ["Afghanistan","Albania","Algeria","Andorra","Angola","Anguilla","Antigua &amp; Barbuda","Argentina","Armenia","Aruba","Australia","Austria","Azerbaijan","Bahamas"
		,"Bahrain","Bangladesh","Barbados","Belarus","Belgium","Belize","Benin","Bermuda","Bhutan","Bolivia","Bosnia &amp; Herzegovina","Botswana","Brazil","British Virgin Islands"
		,"Brunei","Bulgaria","Burkina Faso","Burundi","Cambodia","Cameroon","Cape Verde","Cayman Islands","Chad","Chile","China","Colombia","Congo","Cook Islands","Costa Rica"
		,"Cote D Ivoire","Croatia","Cruise Ship","Cuba","Cyprus","Czech Republic","Denmark","Djibouti","Dominica","Dominican Republic","Ecuador","Egypt","El Salvador","Equatorial Guinea"
		,"Estonia","Ethiopia","Falkland Islands","Faroe Islands","Fiji","Finland","France","French Polynesia","French West Indies","Gabon","Gambia","Georgia","Germany","Ghana"
		,"Gibraltar","Greece","Greenland","Grenada","Guam","Guatemala","Guernsey","Guinea","Guinea Bissau","Guyana","Haiti","Honduras","Hong Kong","Hungary","Iceland","India"
		,"Indonesia","Iran","Iraq","Ireland","Isle of Man","Israel","Italy","Jamaica","Japan","Jersey","Jordan","Kazakhstan","Kenya","Kuwait","Kyrgyz Republic","Laos","Latvia"
		,"Lebanon","Lesotho","Liberia","Libya","Liechtenstein","Lithuania","Luxembourg","Macau","Macedonia","Madagascar","Malawi","Malaysia","Maldives","Mali","Malta","Mauritania"
		,"Mauritius","Mexico","Moldova","Monaco","Mongolia","Montenegro","Montserrat","Morocco","Mozambique","Namibia","Nepal","Netherlands","Netherlands Antilles","New Caledonia"
		,"New Zealand","Nicaragua","Niger","Nigeria","Norway","Oman","Pakistan","Palestine","Panama","Papua New Guinea","Paraguay","Peru","Philippines","Poland","Portugal"
		,"Puerto Rico","Qatar","Reunion","Romania","Russia","Rwanda","Saint Pierre &amp; Miquelon","Samoa","San Marino","Satellite","Saudi Arabia","Senegal","Serbia","Seychelles"
		,"Sierra Leone","Singapore","Slovakia","Slovenia","South Africa","South Korea","Spain","Sri Lanka","St Kitts &amp; Nevis","St Lucia","St Vincent","St. Lucia","Sudan"
		,"Suriname","Swaziland","Sweden","Switzerland","Syria","Taiwan","Tajikistan","Tanzania","Thailand","Timor L'Este","Togo","Tonga","Trinidad &amp; Tobago","Tunisia"
		,"Turkey","Turkmenistan","Turks &amp; Caicos","Uganda","Ukraine","United Arab Emirates","United Kingdom","Uruguay","Uzbekistan","Venezuela","Vietnam","Virgin Islands (US)"
		,"Yemen","Zambia","Zimbabwe"];
		
		jQuery(".locations").select2({
		  data: adata,
		  selectOnClose: false
		});
		jQuery(".country").select2({
		  data: country_list,
		  selectOnClose: false,
		  maximumSelectionLength: 4,
		  minimumSelectionLength: 0,
		})
		jQuery(".country-single").select2({
		  data: country_list,
		  selectOnClose: false,
		  maximumSelectionLength: 1,
		  minimumSelectionLength: 0,
		})
		jQuery('.select-2').select2({
		  selectOnClose: false
		});

    });
  // Preloader 
	jQuery(window).on('load', function() {
		jQuery("#status").fadeOut();
		jQuery("#preloader").delay(350).fadeOut("slow");
	});
  
	// on ready function
	jQuery(document).ready(function($) {
	var $this = $(window);


	//show hide login form js
	$('#search_button').on("click", function(e) {
		$('#search_open').slideToggle();
		e.stopPropagation(); 
	});

	$(document).on("click", function(e){
		if(!(e.target.closest('#search_open'))){	
			$("#search_open").slideUp();   		
		}
   });
   
   

   //------------------------ OWL JS Start --------------------//
   
   
   $(document).ready(function() {
              $('.ijobs_tittle_slider_content_wrapper .owl-carousel').owlCarousel({
                loop: true,
                margin: 10,
				autoplay:true,
                responsiveClass: true,
				navText : ['<i class="fa fa-chevron-left" aria-hidden="true"></i>','<i class="fa fa-chevron-right" aria-hidden="true"></i>'],
				/*animateOut: 'bounceInDown',
				animateIn: 'bounceInDown',*/
                responsive: {
                  0: {
                    items: 1,
                    nav: true
                  },
                  600: {
                    items: 2,
                    nav: true
                  },
                  1000: {
                    items: 3,
                    nav: true,
                    loop: true,
                    margin: 10
                  }
                }
              })
            })
			
			
			$(document).ready(function() {
              $('.ijobs_hiring_slider_wrapper .owl-carousel').owlCarousel({
                loop: true,
                margin: 10,
				autoplay:true,
                responsiveClass: true,
				smartSpeed: 1200,
				navText : ['<i class="fa fa-arrow-left" aria-hidden="true"></i>','<i class="fa fa-arrow-right" aria-hidden="true"></i>'],
                responsive: {
                  0: {
                    items: 1,
                    nav: true
                  },
                  600: {
                    items: 2,
                    nav: true
                  },
                  1000: {
                    items: 4,
                    nav: true,
                    loop: true,
                    margin: 20
                  }
                }
              })
            })
			// Featured Products Js
				$('.ss_featured_products .owl-carousel').owlCarousel({
					loop:true,
					margin:0,
					nav:true,
					autoplay:true,
					navText:["PREV" , "NEXT"],
					dots:true,
					smartSpeed: 1200,
					responsive:{
						0:{
							items:1
						},
						600:{
							items:1
						},
						1000:{
							items:1
						}
					}
				});
				
				
				$(document).ready(function() {
              $('.ijobs_spotlight_slider_wrapper .owl-carousel').owlCarousel({
                loop: true,
                margin: 0,
				autoplay:true,
                responsiveClass: true,
				smartSpeed: 1200,
				navText : ['<i class="fa fa-arrow-left" aria-hidden="true"></i>','<i class="fa fa-arrow-right" aria-hidden="true"></i>'],
                responsive: {
                  0: {
                    items: 1,
                    nav: true
                  },
                  600: {
                    items: 1,
                    nav: true
                  },
                  1000: {
                    items: 1,
                    nav: true,
                    loop: true,
                    margin: 0
                  }
                }
              })
            })
			
			$(document).ready(function() {
              $('.ijobs_best_deal_slider_wrapper .owl-carousel').owlCarousel({
                loop: true,
                margin: 10,
				autoplay:true,
                responsiveClass: true,
				smartSpeed: 1200,
				navText : ['<i class="fa fa-arrow-left" aria-hidden="true"></i>','<i class="fa fa-arrow-right" aria-hidden="true"></i>'],
                responsive: {
                  0: {
                    items: 1,
                    nav: true
                  },
                  600: {
                    items: 1,
                    nav: true
                  },
                  1000: {
                    items: 1,
                    nav: true,
                    loop: true,
                    margin: 20
                  }
                }
              })
            })
			
			$(document).ready(function() {
              $('.ijobs_client_slider_wrapper .owl-carousel').owlCarousel({
                loop: true,
                margin: 10,
				autoplay:true,
                responsiveClass: true,
				smartSpeed: 1200,
				navText : ['<i class="fa fa-arrow-left" aria-hidden="true"></i>','<i class="fa fa-arrow-right" aria-hidden="true"></i>'],
                responsive: {
                  0: {
                    items: 1,
                    nav: true
                  },
                  600: {
                    items: 1,
                    nav: true
                  },
                  1000: {
                    items: 1,
                    nav: true,
                    loop: true,
                    margin: 20
                  }
                }
              })
            })
			
			$(document).ready(function() {
              $('.partner-carousel.owl-carousel').owlCarousel({
                rewind:true,
				loop: false,
                margin: 20,
				autoplay:true,
                responsiveClass: true,
				smartSpeed: 1200,
				nav: true,
				dots:false,
				navText : ['<i class="fa fa-arrow-left" aria-hidden="true"></i>','<i class="fa fa-arrow-right" aria-hidden="true"></i>'],
                responsive: {
                  0: {
                    items: 3,
                    nav: true
                  },
                  600: {
                    items: 3,
                    nav: true
                  },
                  1000: {
                    items: 6,
                    
                  }
                }
              })
            })
			
			/*$(document).ready(function() {
              $('.side-carousel.owl-carousel').owlCarousel({
                rewind:true,
				loop: false,
                margin: 20,
				autoplay:true,
                responsiveClass: true,
				smartSpeed: 1200,
				nav: true,
				dots:false,
				animateOut: 'slideOutUp',
  				animateIn: 'slideInUp',
				navText : ['<i class="fa fa-arrow-left" aria-hidden="true"></i>','<i class="fa fa-arrow-right" aria-hidden="true"></i>'],
                responsive: {
                  0: {
                    items: 1,
                    nav: true
                  },
                  600: {
                    items: 1,
                    nav: true
                  },
                  1000: {
                    items: 2,
                    
                  }
                }
              })
            })*/
			$('.side-carousel').slick({
				  infinite: true,
				  slidesToShow: 2,
				  vertical: true,
				  slidesToScroll: 1,
				  arrows: true,
				  autoplay: true,
				  speed: 1000,
				  autoplaySpeed: 5000,
				  prevArrow: '<button class="slide-arrow prev-arrow"> <i class="fa fa-arrow-left"></i></button>',
                  nextArrow: '<button class="slide-arrow next-arrow"> <i class="fa fa-arrow-right"></i></button>',
				  responsive: [
						{
						  breakpoint: 1200,
						  settings: {
							slidesToShow: 2,
							slidesToScroll: 1
						  }
						},
						{
						  breakpoint: 1008,
						  settings: {
							slidesToShow: 2,
							slidesToScroll: 1
						  }
						}
	
				   ]
			});
			$('.side-profile').slick({
				  infinite: true,
				  slidesToShow: 2,
				  vertical: true,
				  slidesToScroll: 1,
				  arrows: true,
				  autoplay: true,
				  speed: 1000,
				  autoplaySpeed: 7000,
				  prevArrow: '<button class="slide-arrow prev-arrow"> <i class="fa fa-arrow-left"></i></button>',
                  nextArrow: '<button class="slide-arrow next-arrow"> <i class="fa fa-arrow-right"></i></button>',
				  responsive: [
						{
						  breakpoint: 1200,
						  settings: {
							slidesToShow: 2,
							slidesToScroll: 1
						  }
						},
						{
						  breakpoint: 1008,
						  settings: {
							slidesToShow: 2,
							slidesToScroll: 1
						  }
						}
	
				   ]
			});
			$('.article-sld').slick({
				  infinite: true,
				  slidesToShow: 1,
				  vertical: false,
				  slidesToScroll: 1,
				  arrows: true,
				  autoplay: true,
				  speed: 1000,
				  autoplaySpeed: 5000,
				  prevArrow: '<button class="slide-arrow prev-arrow"> <i class="fa fa-arrow-left"></i></button>',
                  nextArrow: '<button class="slide-arrow next-arrow"> <i class="fa fa-arrow-right"></i></button>',
				  responsive: [
						{
						  breakpoint: 1200,
						  settings: {
							slidesToShow: 1,
							slidesToScroll: 1
						  }
						},
						{
						  breakpoint: 1008,
						  settings: {
							slidesToShow: 1,
							slidesToScroll: 1
						  }
						}
	
				   ]
			});
			 //-----js chat box --------//
	$(function() {
  var INDEX = 0; 
  $("#chat-submit").on('click', function(e) {
    e.preventDefault();
    var msg = $("#chat-input").val(); 
    if(msg.trim() == ''){
      return false;
    }
    generate_message(msg, 'self');
    var buttons = [
        {
          name: 'Existing User',
          value: 'existing'
        },
        {
          name: 'New User',
          value: 'new'
        }
      ];
    setTimeout(function() {      
      generate_message(msg, 'user');  
    }, 1000)
    
  })
  
  function generate_message(msg, type) {
    INDEX++;
    var str="";
    str += "<div id='cm-msg-"+INDEX+"' class=\"chat-msg "+type+"\">";
    str += "          <span class=\"images/content/ct.png\">";
    str += "            <img src=\"images/content/ct.png\">";
    str += "          <\/span>";
    str += "          <div class=\"cm-msg-text\">";
    str += msg;
    str += "          <\/div>";
    str += "        <\/div>";
    $(".chat-logs").append(str);
    $("#cm-msg-"+INDEX).hide().fadeIn(300);
    if(type == 'self'){
     $("#chat-input").val(''); 
    }    
    $(".chat-logs").stop().animate({ scrollTop: $(".chat-logs")[0].scrollHeight}, 1000);    
  }  
  
  function generate_button_message(msg, buttons){    
    /* Buttons should be object array 
      [
        {
          name: 'Existing User',
          value: 'existing'
        },
        {
          name: 'New User',
          value: 'new'
        }
      ]
    */
    INDEX++;
    var btn_obj = buttons.map(function(button) {
       return  "              <li class=\"button\"><a href=\"javascript:;\" class=\"btn btn-primary chat-btn\" chat-value=\""+button.value+"\">"+button.name+"<\/a><\/li>";
    }).join('');
    var str="";
    str += "<div id='cm-msg-"+INDEX+"' class=\"chat-msg user\">";
    str += "          <span class=\"images/content/ct2.png\">";
    str += "            <img src=\"images/content/ct2.png\">";
    str += "          <\/span>";
    str += "          <div class=\"cm-msg-text\">";
    str += msg;
    str += "          <\/div>";
    str += "          <div class=\"cm-msg-button\">";
    str += "            <ul>";   
    str += btn_obj;
    str += "            <\/ul>";
    str += "          <\/div>";
    str += "        <\/div>";
    $(".chat-logs").append(str);
    $("#cm-msg-"+INDEX).hide().fadeIn(300);   
    $(".chat-logs").stop().animate({ scrollTop: $(".chat-logs")[0].scrollHeight}, 1000);
    $("#chat-input").attr("disabled", true);
  }
  
  $(document).delegate(".chat-btn", "click", function() {
    var value = $(this).attr("chat-value");
    var name = $(this).html();
    $("#chat-input").attr("disabled", false);
    generate_message(name, 'self');
  })
  
  $("#chat-circle").on('click', function() {    
    $("#chat-circle").toggle('scale');
    $(".chat-box").toggle('scale');
  })
  
  $(".chat-box-toggle").on('click', function() {
    $("#chat-circle").toggle('scale');
    $(".chat-box").toggle('scale');
  })
  
})
			
			//------------------------ OWL JS End--------------------//
			
			
	//-------------------------------------------------------
    // counter-section
    //-------------------------------------------------------
	
    $('.ijobs_counter_main_wrapper').on('inview', function(event, visible, visiblePartX, visiblePartY) {
        if (visible) {
            $(this).find('.timer').each(function () {
                var $this = $(this);
                $({ Counter: 0 }).animate({ Counter: $this.text() }, {
                    duration: 2000,
                    easing: 'swing',
                    step: function () {
                        $this.text(Math.ceil(this.Counter));
                    }
                });
            });
            $(this).off('inview');
        }
    });
   
   
   
	
	});
})();   