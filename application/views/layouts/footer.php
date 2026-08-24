  <!-- Main Footer -->
  <footer class="main-footer text-sm">
    <div class="float-right d-none d-sm-inline font-weight-bold">
      CodeIgniter 3.1.13 Enterprise Edition
    </div>
    <strong>Copyright &copy; <?= date('Y'); ?> <a href="#"><?= html_escape($company_name); ?></a>.</strong> All rights reserved.
  </footer>
</div>
<!-- ./wrapper -->

<!-- REQUIRED SCRIPTS -->
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Bootstrap 4 -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- DataTables & Plugins -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<!-- Select2 -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- ChartJS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<!-- AdminLTE App -->
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

<script>
  $(document).ready(function() {
    // Initialize DataTables
    if ($('.datatable').length > 0) {
      $('.datatable').each(function() {
        var tableOptions = {
        "responsive": true,
        "autoWidth": false,
        "paging": true,
        "pageLength": 10,
        "lengthMenu": [10, 25, 50, 100],
        "language": {
          "search": "Search Record:",
          "lengthMenu": "Display _MENU_ entries"
        }
        };

        tableOptions.order = [];

        $(this).DataTable(tableOptions);
      });
    }

    // Initialize Select2
    if ($('.select2').length > 0) {
      $('.select2').select2({
        theme: 'bootstrap4',
        width: '100%'
      });
    }

    // Trigger SweetAlert Flashdata if present
    <?php if ($this->session->flashdata('swal_alert')): ?>
      <?php $alert = $this->session->flashdata('swal_alert'); ?>
      Swal.fire({
        icon: '<?= $alert['type']; ?>',
        title: '<?= html_escape($alert['title']); ?>',
        text: '<?= html_escape($alert['message']); ?>',
        timer: 3500,
        showConfirmButton: true
      });
    <?php endif; ?>
  });
</script>
</body>
</html>
