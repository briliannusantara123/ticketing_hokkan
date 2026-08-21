<div class="card card-outline card-primary">
  <div class="card-header bg-white d-flex align-items-center justify-content-between">
    <h5 class="card-title font-weight-bold mb-0"><i class="fas fa-exclamation-triangle text-primary mr-1"></i> Priorities & SLA Configurations</h5>
    <button class="btn btn-primary font-weight-bold" data-toggle="modal" data-target="#modalAddPrio"><i class="fas fa-plus mr-1"></i> Add Priority Level</button>
  </div>
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-bordered table-hover datatable w-100">
        <thead>
          <tr>
            <th>Level</th>
            <th>Priority Name</th>
            <th>Target SLA (Hours)</th>
            <th class="text-center">Action</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($priorities as $p): ?>
            <tr>
              <td><span class="badge badge-dark">Level <?= $p->level; ?></span></td>
              <td class="font-weight-bold"><?= render_priority_badge($p->name, $p->level); ?></td>
              <td class="font-weight-bold text-primary"><i class="far fa-clock mr-1"></i> <?= $p->sla_hours; ?> Hours</td>
              <td class="text-center">
                <button class="btn btn-xs btn-warning btn-edit-prio" data-id="<?= $p->id; ?>" data-name="<?= html_escape($p->name); ?>" data-level="<?= $p->level; ?>" data-sla="<?= $p->sla_hours; ?>" data-toggle="modal" data-target="#modalEditPrio"><i class="fas fa-edit"></i> Edit</button>
                <a href="<?= base_url('priorities/delete/' . $p->id); ?>" class="btn btn-xs btn-danger" onclick="return confirm('Delete this priority level?');"><i class="fas fa-trash"></i></a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<div class="modal fade" id="modalAddPrio" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <form action="<?= base_url('priorities/store'); ?>" method="post" class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title font-weight-bold"><i class="fas fa-plus mr-1"></i> Add Priority</h5>
        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <div class="form-group">
          <label>Priority Name <span class="text-danger">*</span></label>
          <input type="text" name="name" class="form-control" placeholder="e.g. Urgent, High" required>
        </div>
        <div class="form-group">
          <label>Level Weight (1=Low, 4=Urgent) <span class="text-danger">*</span></label>
          <input type="number" name="level" class="form-control" required min="1" max="10">
        </div>
        <div class="form-group">
          <label>SLA Hours <span class="text-danger">*</span></label>
          <input type="number" name="sla_hours" class="form-control" required placeholder="24">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary font-weight-bold">Save Priority</button>
      </div>
    </form>
  </div>
</div>

<div class="modal fade" id="modalEditPrio" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <form id="editPrioForm" action="" method="post" class="modal-content">
      <div class="modal-header bg-warning text-white">
        <h5 class="modal-title font-weight-bold"><i class="fas fa-edit mr-1"></i> Edit Priority</h5>
        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <div class="form-group">
          <label>Priority Name</label>
          <input type="text" name="name" id="edit_prio_name" class="form-control" required>
        </div>
        <div class="form-group">
          <label>Level Weight</label>
          <input type="number" name="level" id="edit_prio_level" class="form-control" required>
        </div>
        <div class="form-group">
          <label>SLA Hours</label>
          <input type="number" name="sla_hours" id="edit_prio_sla" class="form-control" required>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-warning font-weight-bold">Update Priority</button>
      </div>
    </form>
  </div>
</div>

<script>
  document.addEventListener("DOMContentLoaded", function() {
    $('.btn-edit-prio').on('click', function() {
      var id = $(this).data('id');
      $('#editPrioForm').attr('action', '<?= base_url('priorities/update/'); ?>' + id);
      $('#edit_prio_name').val($(this).data('name'));
      $('#edit_prio_level').val($(this).data('level'));
      $('#edit_prio_sla').val($(this).data('sla'));
    });
  });
</script>
