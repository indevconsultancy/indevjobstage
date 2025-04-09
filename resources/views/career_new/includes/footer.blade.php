<footer>   
<!--	<div class="footer-top-area">
        <div class="container">
            <div class="row">
               Footer About Section Start Here 
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="single-footer">
                    <h3>Quick Links</h3>
                    </div>
                </div>
                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                    <div class="">
                        
                        
                        <ul class="services">
                            <li><a href="#">Authors</a></li>
                            <li><a href="#">Submit Guest Blog</a></li>
                            <li><a href="#">Contact Us</a></li>
                        </ul>
                        
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 hidden-xs">
                    <div class="single-footer">
                      <p>As some wise man said "Do What You Love & Love What You Do" Career section of Indev is your Counsel to suggest pathways of success so that you DO It Right !!!</p> 
                    </div>
                </div>
                
                
                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 footer-m-b">
                    <div class="single-footer">
                        <ul class="mt-20 services">
                            <li><a href="http://www.indevconsultancy.com/">Indev Consultanncy</a></li>
                            <li><a href="http://mahaplus.com/">Mahaplus</a></li>
                            <li><a href="http://developmentnews.in">Development News</a></li>
                        </ul>
                        
                    </div>
                </div>
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="single-footer">
                      <div class="footer-social-media-area">
                            <nav>
                                <ul>
                                    <li><a href="https://www.facebook.com/indevjobs.org/"><i class="fa fa-facebook"></i></a></li>
                                    <li><a href="https://www.linkedin.com/company/indevjobs/"><i class="fa fa-linkedin" aria-hidden="true"></i></a></li>
                                    <li><a href="https://twitter.com/indevjobs"><i class="fa fa-twitter"></i></a></li>
                                    <li><a href="https://www.instagram.com/indev.consultancy/?hl=en"><i class="fa fa-instagram" aria-hidden="true"></i></a></li>
                                </ul>
                            </nav>
                        </div>
                     </div>
                </div>
            </div>
        </div>
    </div>     -->
    <div class="footer-bottom-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                    <div class="footer-bottom">
                        <p>Indevjobs.org  &copy; Copyrights 2023  </p>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12 text-md-right">
                    <!-- <div class="footer-bottom">
                        <p> Designed By: <a href="http://indevconsultancy.com/" target="_blank">Indev Consultancy Pvt. Ltd.</a></p>
                    </div> -->
                </div>
            </div>
        </div>
    </div>
</footer>

<div id="return-to-top">
    <span>Top</span>
</div>

    <!-- all js here -->
	<script src="{{ asset('assets/career/js/jquery.min.js')}}"></script>
    <script src="{{ asset('assets/career/js/jquery-ui.min.js')}}"></script>
    <script src="{{ asset('assets/career/js/bootstrap.min.js')}}"></script>
    <script src="{{ asset('assets/career/js/jquery.meanmenu.js')}}"></script>
    <script src="{{ asset('assets/career/js/wow.min.js')}}"></script>
    <script src="{{ asset('assets/career/js/owl.carousel.min.js')}}"></script>
    <script src="{{ asset('assets/career/js/jquery.magnific-popup.js')}}"></script>
    <script src="{{ asset('assets/career/js/jquery.counterup.min.js')}}"></script>
    <script src="{{ asset('assets/career/js/waypoints.min.js')}}"></script>
    <!-- main js -->
    <script src="{{ asset('assets/career/js/main.js')}}"></script>
    <!-- faq script -->
    <script>
        $(".faq-plus").on('click',function(){
            $(this).parent().parent().find('.faq-body').slideToggle();
        })
    </script>
    <script>
      function toggleIcon(icon) {
        $(icon).toggleClass('minus');
        if ($(icon).hasClass('minus')) {
          $(icon).text('-');
        } else {
          $(icon).text('+');
        }
      }
    </script>
</body>


</html>
