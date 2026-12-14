<!-- /.content-wrapper -->
<footer class="main-footer">
    <strong>Copyright &copy; 2024 billiard.</strong>
    All rights reserved.
    <div class="float-right d-none d-sm-inline-block">
      <b>Version</b> 1.0.0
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
<script src="{{asset('plugins/jquery/jquery.min.js')}}"></script>
<!-- jQuery UI 1.11.4 -->
<script src="{{asset('plugins/jquery-ui/jquery-ui.min.js')}}"></script>
<!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
<script>
  $.widget.bridge('uibutton', $.ui.button)
</script>
<!-- Bootstrap 4 -->
<script src="{{asset('plugins/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
<!-- Select2 -->
<script src="{{asset('plugins/select2/js/select2.full.min.js')}}"></script>
<!-- ChartJS -->
<script src="{{asset('plugins/chart.js/Chart.min.js')}}"></script>
<!-- Sparkline -->
<script src="{{asset('plugins/sparklines/sparkline.js')}}"></script>
<!-- JQVMap -->
<script src="{{asset('plugins/jqvmap/jquery.vmap.min.js')}}"></script>
<script src="{{asset('plugins/jqvmap/maps/jquery.vmap.usa.js')}}"></script>
<!-- jQuery Knob Chart -->
<script src="{{asset('plugins/jquery-knob/jquery.knob.min.js')}}"></script>
<!-- daterangepicker -->
<script src="{{asset('plugins/moment/moment.min.js')}}"></script>
<script src="{{asset('plugins/daterangepicker/daterangepicker.js')}}"></script>
<!-- Tempusdominus Bootstrap 4 -->
<script src="{{asset('plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js')}}"></script>
<!-- Summernote -->
<script src="{{asset('plugins/summernote/summernote-bs4.min.js')}}"></script>
<!-- overlayScrollbars -->
<script src="{{asset('plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js')}}"></script>
<!-- Bootstrap Color Picker -->
<script src="{{asset('plugins/bootstrap-colorpicker/js/bootstrap-colorpicker.min.js')}}"></script>
<!-- Bootstrap4 Duallistbox -->
<script src="{{asset('plugins/bootstrap4-duallistbox/jquery.bootstrap-duallistbox.min.js')}}"></script>
<!-- BS-Stepper -->
<script src="{{asset('plugins/bs-stepper/js/bs-stepper.min.js')}}"></script>
<!-- DropzoneJS -->
<script src="{{asset('plugins/dropzone/min/dropzone.min.js')}}"></script>
<!-- Bootstrap Switch -->
<script src="{{asset('plugins/bootstrap-switch/js/bootstrap-switch.min.js')}}"></script>
<!-- AdminLTE App -->
<script src="{{asset('dist/js/adminlte.min.js')}}"></script>
<!-- AdminLTE for demo purposes -->
<!-- <script src="{{asset('dist/js/demo.js')}}"></script> -->
<!-- AdminLTE dashboard demo (This is only for demo purposes) -->
<script src="{{asset('dist/js/pages/dashboard.js')}}"></script>
<!-- DataTables  & Plugins -->
<script src="{{asset('plugins/datatables/jquery.dataTables.min.js')}}"></script>
<script src="{{asset('plugins/datatables-bs4/js/dataTables.bootstrap4.min.js')}}"></script>
<script src="{{asset('plugins/datatables-responsive/js/dataTables.responsive.min.js')}}"></script>
<script src="{{asset('plugins/datatables-responsive/js/responsive.bootstrap4.min.js')}}"></script>
<script src="{{asset('plugins/datatables-buttons/js/dataTables.buttons.min.js')}}"></script>
<script src="{{asset('plugins/datatables-buttons/js/buttons.bootstrap4.min.js')}}"></script>
<script src="{{asset('plugins/jszip/jszip.min.js')}}"></script>
<script src="{{asset('plugins/pdfmake/pdfmake.min.js')}}"></script>
<script src="{{asset('plugins/pdfmake/vfs_fonts.js')}}"></script>
<script src="{{asset('plugins/datatables-buttons/js/buttons.html5.min.js')}}"></script>
<script src="{{asset('plugins/datatables-buttons/js/buttons.print.min.js')}}"></script>
<script src="{{asset('plugins/datatables-buttons/js/buttons.colVis.min.js')}}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
  $(document).ready(function() {
      $('.select2').select2();
  });
  $('#datemask').inputmask('dd/mm/yyyy', { 'placeholder': 'dd/mm/yyyy' })
  $('#reservationdate').datetimepicker({
        format: 'L'
    });
</script>
<script>
  $(function () {
    $("#example1").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": false,
      "buttons": ["copy", "csv", "excel", "pdf", "print"]
    }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
    $('#example2').DataTable({
      "paging": true,
      "lengthChange": false,
      "searching": true,
      "ordering": true,
      "info": true,
      "autoWidth": false,
      "responsive": true,
    });
    $("#example3").DataTable({
      "responsive": true, "lengthChange": true, "autoWidth": true
    });
  });
</script>
<!-- <script>
  document.addEventListener('DOMContentLoaded', function () {
      const loadingSpinner = document.getElementById('loading');

      // Show loading spinner on page load
      window.addEventListener('beforeunload', function () {
          loadingSpinner.style.display = 'flex';
      });

      // Show loading spinner on form submission
      document.querySelectorAll('form').forEach(form => {
          form.addEventListener('submit', function () {
              loadingSpinner.style.display = 'flex';
          });
      });

      // Hide loading spinner after page has loaded completely
      window.addEventListener('load', function () {
          loadingSpinner.style.display = 'none';
      });
  });

  // For handling AJAX requests using jQuery
  $(document).ajaxStart(function() {
      $('#loading').show();
  }).ajaxStop(function() {
      $('#loading').hide();
  });
</script> -->
<script>
  (function () {
    const loadingSpinner = document.getElementById('loading');
    if (!loadingSpinner) return;

    let watchdog = null;

    // Failsafe: apa pun yang terjadi, spinner otomatis hilang setelah 20 detik
    // supaya tidak pernah "stuck" selamanya.
    function showLoading() {
      loadingSpinner.style.display = 'flex';
      clearTimeout(watchdog);
      watchdog = setTimeout(hideLoading, 20000);
    }
    function hideLoading() {
      clearTimeout(watchdog);
      loadingSpinner.style.display = 'none';
    }

    // Dipakai juga oleh halaman lain (mis. produk/index) agar seragam.
    window.showLoading = showLoading;
    window.hideLoading = hideLoading;

    // Pastikan tersembunyi saat halaman siap.
    hideLoading();

    // Tampilkan saat pindah halaman (navigasi sungguhan) & saat submit form.
    window.addEventListener('beforeunload', showLoading);
    document.querySelectorAll('form').forEach(function (form) {
      form.addEventListener('submit', showLoading);
    });

    // Sembunyikan setelah halaman selesai dimuat.
    window.addEventListener('load', hideLoading);

    // PENTING: tombol Back/Forward memulihkan halaman dari bfcache tanpa
    // memicu 'load', sehingga spinner bisa stuck. 'pageshow' menanganinya.
    window.addEventListener('pageshow', hideLoading);

    // Jika navigasi dibatalkan dan tab kembali terlihat, sembunyikan juga.
    document.addEventListener('visibilitychange', function () {
      if (!document.hidden) hideLoading();
    });

    // jQuery AJAX (kalau ada).
    if (window.jQuery) {
      jQuery(document).ajaxStart(showLoading).ajaxStop(hideLoading);
    }
  })();
</script>
<script>
  // window.alert = function(message) {
  //   Swal.fire({
  //     title: 'Alert',
  //     text: message,
  //     icon: 'success',
  //     confirmButtonText: 'OK'
  //   });
  // };
  function showAlert(title, text, icon) {
    Swal.fire({
        title: title,
        text: text,
        icon: icon,
        confirmButtonText: 'OK'
    });
}

  // Tampilkan flash message dari server (session)
  document.addEventListener('DOMContentLoaded', function () {
    @if(session('error'))
      showAlert('Perhatian', @json(session('error')), 'warning');
    @endif
    @if(session('success'))
      showAlert('Berhasil', @json(session('success')), 'success');
    @endif
  });

</script>
</body>
</html>