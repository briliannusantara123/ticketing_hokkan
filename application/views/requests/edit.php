<div class="card card-outline card-warning">
  <div class="card-header bg-white">
    <h5 class="card-title font-weight-bold mb-0"><i class="fas fa-edit text-warning mr-1"></i> Edit Request #<?= html_escape($request->request_no); ?></h5>
  </div>
  <div class="card-body">
    <form action="<?= base_url('requests/edit/' . $request->id); ?>" method="post" enctype="multipart/form-data">
      
      <div class="row">
        <div class="col-md-6">
          <div class="form-group">
            <label>Request Document No</label>
            <input type="text" class="form-control bg-light font-weight-bold" value="<?= html_escape($request->request_no); ?>" readonly>
          </div>
        </div>

        <div class="col-md-6">
          <div class="form-group">
            <label>Department</label>
            <input type="text" class="form-control bg-light" value="<?= html_escape(!empty($request->department_name) ? $request->department_name : (!empty($current_user['department_name']) ? $current_user['department_name'] : 'No department assigned')); ?>" readonly>
            <input type="hidden" name="department_id" value="<?= html_escape($request->department_id); ?>">
            <small class="text-muted">Departemen diisi otomatis berdasarkan akun Anda.</small>
          </div>
        </div>
      </div>

      <div class="row">
        <div class="col-md-6">
          <div class="form-group">
            <label>Request Type <span class="text-danger">*</span></label>
            <select name="request_type_id" class="form-control select2" required>
              <?php foreach ($request_types as $type): ?>
                <option value="<?= $type->id; ?>" <?= ($request->request_type_id == $type->id) ? 'selected' : ''; ?>><?= html_escape($type->name); ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>

        <div class="col-md-6">
          <div class="form-group">
            <label>Priority Level <span class="text-danger">*</span></label>
            <select name="priority_id" class="form-control select2" required>
              <?php foreach ($priorities as $prio): ?>
                <option value="<?= $prio->id; ?>" <?= ($request->priority_id == $prio->id) ? 'selected' : ''; ?>><?= html_escape($prio->name); ?> (<?= $prio->sla_hours; ?> Hrs SLA)</option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
      </div>

      <div class="form-group">
        <label>Request Title / Subject <span class="text-danger">*</span></label>
        <input type="text" name="title" class="form-control" value="<?= html_escape($request->title); ?>" required>
      </div>

      <div class="row">
        <div class="col-md-6">
          <div class="form-group">
            <label>Required Target Date</label>
            <input type="date" name="required_date" class="form-control" value="<?= $request->required_date; ?>">
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            <label>Estimated Total Cost (Rp)</label>
            <input type="number" step="0.01" name="total_cost" class="form-control" value="<?= $request->total_cost; ?>">
          </div>
        </div>
      </div>

      <div class="form-group">
        <label>Detailed Description & Specifications <span class="text-danger">*</span></label>
        <textarea name="description" class="form-control" rows="5" required><?= html_escape($request->description); ?></textarea>
      </div>

      <div class="form-group">
        <label>Add Additional Attachments</label>
        <input type="file" name="attachments[]" class="form-control-file" multiple>
      </div>

      <hr>

      <div class="d-flex justify-content-between">
        <a href="<?= base_url('requests/view/' . $request->id); ?>" class="btn btn-secondary font-weight-bold"><i class="fas fa-arrow-left mr-1"></i> Cancel</a>
        <button type="submit" class="btn btn-warning font-weight-bold px-4"><i class="fas fa-save mr-1"></i> Save Changes</button>
      </div>

    </form>
  </div>
</div>
