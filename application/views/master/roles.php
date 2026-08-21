<div class="card card-outline card-primary">
  <div class="card-header bg-white d-flex align-items-center justify-content-between">
    <h5 class="card-title font-weight-bold mb-0"><i class="fas fa-user-tag text-primary mr-1"></i> System Roles</h5>
    <button class="btn btn-primary font-weight-bold" data-toggle="modal" data-target="#modalAddRole"><i class="fas fa-plus mr-1"></i> Add Role</button>
  </div>
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-bordered table-hover datatable w-100">
        <thead>
          <tr>
            <th>ID</th>
            <th>Role Name</th>
            <th>Description</th>
            <th class="text-center">Action</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($roles as $r): ?>
            <tr>
              <td><?= $r->id; ?></td>
              <td class="font-weight-bold"><?= html_escape($r->name); ?></td>
              <td><?= html_escape($r->description); ?></td>
              <td class="text-center">
                <button class="btn btn-xs btn-warning btn-edit-role" data-id="<?= $r->id; ?>" data-name="<?= html_escape($r->name); ?>" data-desc="<?= html_escape($r->description); ?>" data-toggle="modal" data-target="#modalEditRole"><i class="fas fa-edit"></i> Edit</button>
                <a href="<?= base_url('roles/delete/' . $r->id); ?>" class="btn btn-xs btn-danger" onclick="return confirm('Delete role?');"><i class="fas fa-trash"></i></a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<div class="modal fade" id="modalAddRole" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <form action="<?= base_url('roles/store'); ?>" method="post" class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title font-weight-bold"><i class="fas fa-plus mr-1"></i> Add New Role</h5>
        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <div class="form-group">
          <label>Role Name <span class="text-danger">*</span></label>
          <input type="text" name="name" class="form-control" required>
        </div>
        <div class="form-group">
          <label>Description</label>
          <input type="text" name="description" class="form-control">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary font-weight-bold">Save Role</button>
      </div>
    </form>
  </div>
</div>

<div class="modal fade" id="modalEditRole" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <form id="editRoleForm" action="" method="post" class="modal-content">
      <div class="modal-header bg-warning text-white">
        <h5 class="modal-title font-weight-bold"><i class="fas fa-edit mr-1"></i> Edit Role</h5>
        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <div class="form-group">
          <label>Role Name</label>
          <input type="text" name="name" id="edit_role_name" class="form-control" required>
        </div>
        <div class="form-group">
          <label>Description</label>
          <input type="text" name="description" id="edit_role_desc" class="form-control">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-warning font-weight-bold">Update Role</button>
      </div>
    </form>
  </div>
</div>

<script>
  document.addEventListener("DOMContentLoaded", function() {
    $('.btn-edit-role').on('click', function() {
      var id = $(this).data('id');
      $('#editRoleForm').attr('action', '<?= base_url('roles/update/'); ?>' + id);
      $('#edit_role_name').val($(this).data('name'));
      $('#edit_role_desc').val($(this).data('desc'));
    });
  });
</script>
