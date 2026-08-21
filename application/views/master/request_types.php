<div class="card card-outline card-primary">
  <div class="card-header bg-white d-flex align-items-center justify-content-between">
    <h5 class="card-title font-weight-bold mb-0"><i class="fas fa-tags text-primary mr-1"></i> Request Categories & Types</h5>
    <button class="btn btn-primary font-weight-bold" data-toggle="modal" data-target="#modalAddType"><i class="fas fa-plus mr-1"></i> Add Category Type</button>
  </div>
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-bordered table-hover datatable w-100">
        <thead>
          <tr>
            <th>Code</th>
            <th>Type Name</th>
            <th>Description</th>
            <th class="text-center">Action</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($types as $t): ?>
            <tr>
              <td class="font-weight-bold"><span class="badge badge-info"><?= html_escape($t->code); ?></span></td>
              <td class="font-weight-bold"><?= html_escape($t->name); ?></td>
              <td><?= html_escape($t->description); ?></td>
              <td class="text-center">
                <button class="btn btn-xs btn-warning btn-edit-type" data-id="<?= $t->id; ?>" data-code="<?= html_escape($t->code); ?>" data-name="<?= html_escape($t->name); ?>" data-desc="<?= html_escape($t->description); ?>" data-toggle="modal" data-target="#modalEditType"><i class="fas fa-edit"></i> Edit</button>
                <a href="<?= base_url('request_types/delete/' . $t->id); ?>" class="btn btn-xs btn-danger" onclick="return confirm('Delete this request type?');"><i class="fas fa-trash"></i></a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<div class="modal fade" id="modalAddType" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <form action="<?= base_url('request_types/store'); ?>" method="post" class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title font-weight-bold"><i class="fas fa-plus mr-1"></i> Add Request Type</h5>
        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <div class="form-group">
          <label>Type Code <span class="text-danger">*</span></label>
          <input type="text" name="code" class="form-control" placeholder="e.g. HARDWARE" required>
        </div>
        <div class="form-group">
          <label>Type Name <span class="text-danger">*</span></label>
          <input type="text" name="name" class="form-control" placeholder="e.g. Hardware & Equipment" required>
        </div>
        <div class="form-group">
          <label>Description</label>
          <textarea name="description" class="form-control" rows="3"></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary font-weight-bold">Save Request Type</button>
      </div>
    </form>
  </div>
</div>

<div class="modal fade" id="modalEditType" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <form id="editTypeForm" action="" method="post" class="modal-content">
      <div class="modal-header bg-warning text-white">
        <h5 class="modal-title font-weight-bold"><i class="fas fa-edit mr-1"></i> Edit Request Type</h5>
        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <div class="form-group">
          <label>Type Code</label>
          <input type="text" name="code" id="edit_type_code" class="form-control" required>
        </div>
        <div class="form-group">
          <label>Type Name</label>
          <input type="text" name="name" id="edit_type_name" class="form-control" required>
        </div>
        <div class="form-group">
          <label>Description</label>
          <textarea name="description" id="edit_type_desc" class="form-control" rows="3"></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-warning font-weight-bold">Update Request Type</button>
      </div>
    </form>
  </div>
</div>

<script>
  document.addEventListener("DOMContentLoaded", function() {
    $('.btn-edit-type').on('click', function() {
      var id = $(this).data('id');
      $('#editTypeForm').attr('action', '<?= base_url('request_types/update/'); ?>' + id);
      $('#edit_type_code').val($(this).data('code'));
      $('#edit_type_name').val($(this).data('name'));
      $('#edit_type_desc').val($(this).data('desc'));
    });
  });
</script>
