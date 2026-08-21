<div class="card card-outline card-primary">
  <div class="card-header bg-white d-flex align-items-center justify-content-between">
    <h5 class="card-title font-weight-bold mb-0"><i class="fas fa-building text-primary mr-1"></i> Departments</h5>
    <button class="btn btn-primary font-weight-bold" data-toggle="modal" data-target="#modalAddDept"><i class="fas fa-plus mr-1"></i> Add Department</button>
  </div>
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-bordered table-hover datatable w-100">
        <thead>
          <tr>
            <th>Code</th>
            <th>Department Name</th>
            <th>Description</th>
            <th class="text-center">Action</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($departments as $d): ?>
            <tr>
              <td class="font-weight-bold"><span class="badge badge-secondary"><?= html_escape($d->code); ?></span></td>
              <td class="font-weight-bold"><?= html_escape($d->name); ?></td>
              <td><?= html_escape($d->description); ?></td>
              <td class="text-center">
                <button class="btn btn-xs btn-warning btn-edit-dept" data-id="<?= $d->id; ?>" data-code="<?= html_escape($d->code); ?>" data-name="<?= html_escape($d->name); ?>" data-desc="<?= html_escape($d->description); ?>" data-toggle="modal" data-target="#modalEditDept"><i class="fas fa-edit"></i> Edit</button>
                <a href="<?= base_url('departments/delete/' . $d->id); ?>" class="btn btn-xs btn-danger" onclick="return confirm('Delete department?');"><i class="fas fa-trash"></i></a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<div class="modal fade" id="modalAddDept" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <form action="<?= base_url('departments/store'); ?>" method="post" class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title font-weight-bold"><i class="fas fa-plus mr-1"></i> Add Department</h5>
        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <div class="form-group">
          <label>Department Code <span class="text-danger">*</span></label>
          <input type="text" name="code" class="form-control" placeholder="e.g. IT, HR, FIN" required>
        </div>
        <div class="form-group">
          <label>Department Name <span class="text-danger">*</span></label>
          <input type="text" name="name" class="form-control" placeholder="e.g. Information Technology" required>
        </div>
        <div class="form-group">
          <label>Description</label>
          <input type="text" name="description" class="form-control">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary font-weight-bold">Save Department</button>
      </div>
    </form>
  </div>
</div>

<div class="modal fade" id="modalEditDept" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <form id="editDeptForm" action="" method="post" class="modal-content">
      <div class="modal-header bg-warning text-white">
        <h5 class="modal-title font-weight-bold"><i class="fas fa-edit mr-1"></i> Edit Department</h5>
        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <div class="form-group">
          <label>Department Code</label>
          <input type="text" name="code" id="edit_dept_code" class="form-control" required>
        </div>
        <div class="form-group">
          <label>Department Name</label>
          <input type="text" name="name" id="edit_dept_name" class="form-control" required>
        </div>
        <div class="form-group">
          <label>Description</label>
          <input type="text" name="description" id="edit_dept_desc" class="form-control">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-warning font-weight-bold">Update Department</button>
      </div>
    </form>
  </div>
</div>

<script>
  document.addEventListener("DOMContentLoaded", function() {
    $('.btn-edit-dept').on('click', function() {
      var id = $(this).data('id');
      $('#editDeptForm').attr('action', '<?= base_url('departments/update/'); ?>' + id);
      $('#edit_dept_code').val($(this).data('code'));
      $('#edit_dept_name').val($(this).data('name'));
      $('#edit_dept_desc').val($(this).data('desc'));
    });
  });
</script>
