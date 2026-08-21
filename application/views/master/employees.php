<div class="card card-outline card-primary">
  <div class="card-header bg-white d-flex align-items-center justify-content-between">
    <h5 class="card-title font-weight-bold mb-0"><i class="fas fa-id-card text-primary mr-1"></i> Employee Staff Directory</h5>
    <button type="button" class="btn btn-sm btn-primary" data-toggle="modal" data-target="#modalAddEmp">
      <i class="fas fa-plus mr-1"></i> Add Employee
    </button>
  </div>
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-bordered table-hover datatable w-100">
        <thead>
          <tr>
            <th>NIP</th>
            <th>Employee Name</th>
            <th>Department</th>
            <th>Position</th>
            <th>Status</th>
            <th class="text-center">Action</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($employees as $emp): ?>
            <tr>
              <td class="font-weight-bold"><span class="badge badge-light border"><?= html_escape($emp->nip); ?></span></td>
              <td class="font-weight-bold"><?= html_escape($emp->full_name); ?></td>
              <td><?= html_escape($emp->department_name); ?></td>
              <td><?= html_escape($emp->position); ?></td>
              <td><span class="badge badge-<?= $emp->status === 'active' ? 'success' : 'danger'; ?>"><?= strtoupper($emp->status); ?></span></td>
              <td class="text-center">
                <button class="btn btn-xs btn-warning btn-edit-emp" data-id="<?= $emp->id; ?>" data-dept="<?= $emp->department_id; ?>" data-nip="<?= html_escape($emp->nip); ?>" data-pos="<?= html_escape($emp->position); ?>" data-status="<?= $emp->status; ?>" data-toggle="modal" data-target="#modalEditEmp"><i class="fas fa-edit"></i> Edit</button>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<div class="modal fade" id="modalAddEmp" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <form action="<?= base_url('employees/store'); ?>" method="post" class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title font-weight-bold"><i class="fas fa-plus mr-1"></i> Add Employee</h5>
        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <div class="form-group">
          <label>User</label>
          <select name="user_id" class="form-control" required>
            <option value="">Select user</option>
            <?php foreach ($users as $user): ?>
              <option value="<?= $user->id; ?>"><?= html_escape($user->full_name . ' (' . $user->username . ')'); ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label>Department</label>
          <select name="department_id" class="form-control" required>
            <option value="">Select department</option>
            <?php foreach ($departments as $d): ?>
              <option value="<?= $d->id; ?>"><?= html_escape($d->name); ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label>NIP Number</label>
          <input type="text" name="nip" class="form-control" required>
        </div>
        <div class="form-group">
          <label>Position / Title</label>
          <input type="text" name="position" class="form-control" required>
        </div>
        <div class="form-group">
          <label>Status</label>
          <select name="status" class="form-control" required>
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
          </select>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary font-weight-bold">Add Employee</button>
      </div>
    </form>
  </div>
</div>

<div class="modal fade" id="modalEditEmp" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <form id="editEmpForm" action="" method="post" class="modal-content">
      <div class="modal-header bg-warning text-white">
        <h5 class="modal-title font-weight-bold"><i class="fas fa-edit mr-1"></i> Edit Employee Record</h5>
        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <div class="form-group">
          <label>NIP Number</label>
          <input type="text" name="nip" id="edit_emp_nip" class="form-control" required>
        </div>
        <div class="form-group">
          <label>Department</label>
          <select name="department_id" id="edit_emp_dept" class="form-control">
            <?php foreach ($departments as $d): ?>
              <option value="<?= $d->id; ?>"><?= html_escape($d->name); ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label>Position / Title</label>
          <input type="text" name="position" id="edit_emp_pos" class="form-control" required>
        </div>
        <div class="form-group">
          <label>Status</label>
          <select name="status" id="edit_emp_status" class="form-control">
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
          </select>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-warning font-weight-bold">Update Employee</button>
      </div>
    </form>
  </div>
</div>

<script>
  document.addEventListener("DOMContentLoaded", function() {
    $('.btn-edit-emp').on('click', function() {
      var id = $(this).data('id');
      $('#editEmpForm').attr('action', '<?= base_url('employees/update/'); ?>' + id);
      $('#edit_emp_nip').val($(this).data('nip'));
      $('#edit_emp_dept').val($(this).data('dept'));
      $('#edit_emp_pos').val($(this).data('pos'));
      $('#edit_emp_status').val($(this).data('status'));
    });
  });
</script>
