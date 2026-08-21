<div class="card card-outline card-warning">
  <div class="card-header bg-white">
    <h5 class="card-title font-weight-bold mb-0"><i class="fas fa-check-double text-warning mr-1"></i> Request Approval Queue & IT Assignments</h5>
  </div>
  <div class="card-body">
    <p class="text-muted mb-3">Requests requiring your review, authorization, or assignment based on your role (<strong><?= $current_user['role_name']; ?></strong>).</p>

    <div class="table-responsive">
      <table class="table table-bordered table-hover datatable w-100">
        <thead>
          <tr>
            <th>Request No</th>
            <th>Subject</th>
            <th>Requestor</th>
            <th>Department</th>
            <th>Priority</th>
            <th>Current Status</th>
            <th>Action Required</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($pending_requests)): ?>
            <tr><td colspan="8" class="text-center py-4 text-muted">No pending approvals in your queue.</td></tr>
          <?php else: ?>
            <?php foreach ($pending_requests as $req): ?>
              <tr>
                <td class="font-weight-bold"><a href="<?= base_url('requests/view/' . $req->id); ?>"><?= html_escape($req->register_no); ?></a></td>
                <td><?= html_escape($req->subject); ?></td>
                <td><?= html_escape($req->requestor_name); ?></td>
                <td><?= html_escape($req->department_name); ?></td>
                <td><?= render_priority_badge($req->priority_name, $req->priority_level); ?></td>
                <td><?= render_status_badge($req->status_name, $req->badge_color); ?></td>
                <td>
                  <a href="<?= base_url('requests/view/' . $req->id); ?>" class="btn btn-sm btn-primary font-weight-bold">
                    <i class="fas fa-edit mr-1"></i> Process Request
                  </a>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
