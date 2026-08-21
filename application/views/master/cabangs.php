<div class="card card-outline card-primary">
  <div class="card-header bg-white d-flex align-items-center justify-content-between">
    <h5 class="card-title font-weight-bold mb-0"><i class="fas fa-building text-primary mr-1"></i> Cabangs</h5>
    <button class="btn btn-primary font-weight-bold" data-toggle="modal" data-target="#modalAddCabang"><i class="fas fa-plus mr-1"></i> Add Cabang</button>
  </div>
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-bordered table-hover datatable w-100">
        <thead>
          <tr>
            <th>No</th>
            <th>Cabang Name</th>
            <th>Address</th>
            <th class="text-center">Action</th>
          </tr>
        </thead>
        <tbody>
          <?php 
		  
		  $no = 1;
		  foreach ($cabangs as $d): ?>
            <tr>
              <td class="font-weight-bold"><?= $no++; ?></td>
              <td class="font-weight-bold"><?= html_escape($d->nama_cabang); ?></td>
              <td><?= html_escape($d->alamat); ?></td>
              <td class="text-center">
                <button class="btn btn-xs btn-warning btn-edit-cabang" data-id="<?= $d->id; ?>" data-name="<?= html_escape($d->nama_cabang); ?>" data-address="<?= html_escape($d->alamat); ?>" data-toggle="modal" data-target="#modalEditCabang"><i class="fas fa-edit"></i> Edit</button>
                <a href="<?= base_url('cabangs/delete/' . $d->id); ?>" class="btn btn-xs btn-danger" onclick="return confirm('Delete cabang?');"><i class="fas fa-trash"></i></a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<div class="modal fade" id="modalAddCabang" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <form action="<?= base_url('cabangs/store'); ?>" method="post" class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title font-weight-bold"><i class="fas fa-plus mr-1"></i> Add Cabang	</h5>
        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <div class="form-group">
          <label>Cabang Name <span class="text-danger">*</span></label>
          <input type="text" name="name" class="form-control" placeholder="e.g. Information Technology" required>
        </div>
        <div class="form-group">
          <label>Address</label>
		  <textarea name="address" class="form-control" rows="3" placeholder="e.g. Jl. Example No. 123, City, Country"></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary font-weight-bold">Save Cabang</button>
      </div>
    </form>
  </div>
</div>

<div class="modal fade" id="modalEditCabang" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <form id="editCabangForm" action="" method="post" class="modal-content">
      <div class="modal-header bg-warning text-white">
        <h5 class="modal-title font-weight-bold"><i class="fas fa-edit mr-1"></i> Edit Cabang</h5>
        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <div class="form-group">
          <label>Cabang Name</label>
          <input type="text" name="name" id="edit_cabang_name" class="form-control" required>
        </div>
        <div class="form-group">
          <label>Address</label>
          <input type="text" name="address" id="edit_cabang_address" class="form-control">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-warning font-weight-bold">Update Cabang</button>
      </div>
    </form>
  </div>
</div>

<script>
  document.addEventListener("DOMContentLoaded", function() {
    $('.btn-edit-cabang').on('click', function() {
      var id = $(this).data('id');
      $('#editCabangForm').attr('action', '<?= base_url('cabangs/update/'); ?>' + id);
      $('#edit_cabang_name').val($(this).data('name'));
      $('#edit_cabang_address').val($(this).data('address'));
    });
  });
</script>
