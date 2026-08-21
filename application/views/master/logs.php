<div class="card card-outline card-primary mb-4">
  <div class="card-header bg-white">
    <h5 class="card-title font-weight-bold mb-0"><i class="fas fa-filter text-primary mr-1"></i> Filter Activity Logs</h5>
  </div>
  <div class="card-body">
    <form action="<?= base_url('logs'); ?>" method="get">
      <div class="row">
        <div class="col-md-3">
          <div class="form-group">
            <label>User</label>
            <select name="user_id" class="form-control select2">
              <option value="">-- All Users --</option>
              <?php foreach ($users as $u): ?>
                <option value="<?= $u->id; ?>" <?= isset($filters['user_id']) && $filters['user_id'] == $u->id ? 'selected' : ''; ?>><?= html_escape($u->full_name); ?> (@<?= html_escape($u->username); ?>)</option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="col-md-3">
          <div class="form-group">
            <label>Start Date</label>
            <input type="date" name="start_date" class="form-control" value="<?= isset($filters['start_date']) ? $filters['start_date'] : ''; ?>">
          </div>
        </div>
        <div class="col-md-3">
          <div class="form-group">
            <label>End Date</label>
            <input type="date" name="end_date" class="form-control" value="<?= isset($filters['end_date']) ? $filters['end_date'] : ''; ?>">
          </div>
        </div>
        <div class="col-md-3 d-flex align-items-end mb-3">
          <button type="submit" class="btn btn-primary font-weight-bold mr-2"><i class="fas fa-search mr-1"></i> Filter</button>
          <a href="<?= base_url('logs'); ?>" class="btn btn-secondary font-weight-bold"><i class="fas fa-undo mr-1"></i> Reset</a>
        </div>
      </div>
    </form>
  </div>
</div>

<div class="card">
  <div class="card-header bg-white">
    <h5 class="card-title font-weight-bold mb-0"><i class="fas fa-history text-secondary mr-1"></i> Audit Trail Activity Logs</h5>
  </div>
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-bordered table-striped table-hover datatable w-100">
        <thead>
          <tr>
            <th>Timestamp</th>
            <th>User</th>
            <th>Action</th>
            <th>Module</th>
            <th>Description Details</th>
            <th>IP Address</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($logs as $log): ?>
            <tr>
              <td><?= format_datetime($log->created_at); ?></td>
              <td class="font-weight-bold"><?= html_escape($log->full_name ? $log->full_name : 'System'); ?></td>
              <td><span class="badge badge-primary"><?= html_escape($log->action); ?></span></td>
              <td><span class="badge badge-light border"><?= html_escape($log->module); ?></span></td>
              <td><?= html_escape($log->description); ?></td>
              <td><code><?= html_escape($log->ip_address); ?></code></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
