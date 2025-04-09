<footer class="main-footer">
  <strong>Copyright &copy; 2014-2021 <a href="https://indevjobs.org/">Indevjobs</a>.</strong>
  All rights reserved.
  <div class="float-right d-none d-sm-inline-block">
    <b>Version</b> 3.2.0
  </div>
</footer>

<!-- Control Sidebar -->
<aside class="control-sidebar control-sidebar-dark">
  <!-- Control sidebar content goes here -->
</aside>
<!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->

<!-- jQuery -->
<script src="{{ asset('assets/admin/plugins/jquery/jquery.min.js')}}"></script>
<!-- jQuery UI 1.11.4 -->
<script src="{{ asset('assets/admin/plugins/jquery-ui/jquery-ui.min.js')}}"></script>
<!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
<script>
  $.widget.bridge('uibutton', $.ui.button)
</script>
<!-- Bootstrap 4 -->
<script src="{{ asset('assets/admin/plugins/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
<!-- ChartJS -->
<script src="{{ asset('assets/admin/plugins/chart.js/Chart.min.js')}}"></script>
<!-- jQuery Knob Chart -->
<script src="{{ asset('assets/admin/plugins/jquery-knob/jquery.knob.min.js')}}"></script>
<!-- daterangepicker -->
<script src="{{ asset('assets/admin/plugins/moment/moment.min.js')}}"></script>
<script src="{{ asset('assets/admin/plugins/daterangepicker/daterangepicker.js')}}"></script>
<script src="{{ asset('assets/admin/plugins/select2/js/select2.full.min.js')}}"></script>
<!-- Tempusdominus Bootstrap 4 -->
<script src="{{ asset('assets/admin/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js')}}"></script>
<!-- Summernote -->
<script src="{{ asset('assets/admin/plugins/summernote/summernote-bs4.min.js')}}"></script>
<!-- overlayScrollbars -->
<script src="{{ asset('assets/admin/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js')}}"></script>
<!-- AdminLTE App -->
<script src="{{ asset('assets/admin/dist/js/adminlte.js')}}"></script>
<!-- AdminLTE for demo purposes -->
<script src="{{ asset('assets/admin/dist/js/demo.js')}}"></script>
<!-- AdminLTE dashboard demo (This is only for demo purposes) -->
<!--<script src="{{ asset('assets/admin/dist/js/pages/dashboard.js')}}"></script> -->
<!-- jQuery -->
<script src="{{ asset('assets/js/bootstrap-select.js')}}"></script>
<script src="{{ asset('assets/admin/plugins/multiselect/multiselect.js')}}"></script>

<script src="{{ asset('assets/admin/plugins/jquery-validation/jquery.validate.min.js')}}"></script>
<script src="{{ asset('assets/admin/plugins/jquery-validation/additional-methods.min.js')}}"></script>
<!-- ckeditor -->
<script>
  $('#editor').summernote({
    toolbar: [
      ['style', ['style']],
      ['font', ['bold', 'italic', 'underline', 'superscript', 'subscript', 'strikethrough', 'clear']],
      ['fontname', ['Vodafone Rg']],
      ['fontsize', ['16']],
      ['color', ['color']],
      ['para', ['ul', 'ol', 'paragraph']],
      ['height', ['height']],
      ['table', ['table']],
      ['insert', ['link', 'picture', 'video', 'hr']],
      ['view', ['codeview']]
    ],
    fontSize: 16,
    placeholder: '',
    tabsize: 2,
    height: 300
  });
</script>
<!-- <script src="{{ asset('assets/admin/plugins/ckeditor/ckeditor.js')}}"></script>
<script>
  CKEDITOR.replace('editor');
</script> -->

<script>
  $(document).ready(function() {
    $("#country").change(function() {
      var country_id = $(this).val();
      $.ajax({
        url: "{{ route('getCountryStateList') }}",
        method: "POST",
        data: {
          _token: "{{ csrf_token() }}",
          id: country_id
        },
        success: function(response) {

          $('#state').html(response);
        }
      });
    });
  });

  $(document).ready(function() {
    $("#countryarr").change(function() {
      $('#statearr').html('');
      var country_id = $(this).val();
      $.ajax({
        url: "{{ route('getCountryStateListarr') }}",
        method: "POST",
        data: {
          _token: "{{ csrf_token() }}",
          id: country_id
        },
        success: function(response) {

          $('#statearr').html(response);
        }
      });
    });
  });
</script>

<script>
  $(document).ready(function() {
    $('.msel').multiselect({
      enableFiltering: true,
      enableCaseInsensitiveFiltering: true,
      includeSelectAllOption: true,
      buttonWidth: '37.7rem',
      maxHeight: 200,
      width: '37.7rem'
    });
  });

  function matchStart(params, data) {
    // If there are no search terms, return all of the data
    if ($.trim(params.term) === '') {
      return data;
    }

    // Skip if there is no 'children' property
    if (typeof data.children === 'undefined') {
      return null;
    }

    // `data.children` contains the actual options that we are matching against
    var filteredChildren = [];
    $.each(data.children, function(idx, child) {
      if (child.text.toUpperCase().indexOf(params.term.toUpperCase()) == 0) {
        filteredChildren.push(child);
      }
    });

    // If we matched any of the timezone group's children, then set the matched children on the group
    // and return the group object
    if (filteredChildren.length) {
      var modifiedData = $.extend({}, data, true);
      modifiedData.children = filteredChildren;

      // You can return modified objects from here
      // This includes matching the `children` how you want in nested data sets
      return modifiedData;
    }

    // Return `null` if the term should not be displayed
    return null;
  }
  $(".select2-search").select2({

  });
</script>
</body>

</html>