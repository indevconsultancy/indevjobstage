<footer>
    <div class="footer-bottom-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                    <div class="footer-bottom">
                        <p>Indevjobs.org &copy; Copyrights 2023 </p>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12 text-md-right">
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
    $(".faq-plus").on('click', function() {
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