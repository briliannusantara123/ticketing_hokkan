<div class="card card-outline card-primary">
  <div class="card-header bg-white">
    <h5 class="card-title font-weight-bold mb-0"><i class="fas fa-tools text-primary mr-1"></i> Active Work Execution Tickets</h5>
  </div>
  <div class="card-body">
    <p class="text-muted mb-3">List of approved tickets currently in progress by IT Staff or Vendor providers.</p>

    <div class="table-responsive">
      <table class="table table-bordered table-hover datatable w-100">
        <thead>
          <tr>
            <th>Request No</th>
            <th>Title</th>
            <th>Requestor</th>
            <th>Department</th>
            <th>Priority</th>
            <th>Assigned To</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($requests as $req): ?>
            <tr>
              <td class="font-weight-bold"><a href="<?= base_url('requests/view/' . $req->id); ?>"><?= html_escape($req->request_no); ?></a></td>
              <td><?= html_escape($req->title); ?></td>
              <td><?= html_escape($req->requestor_name); ?></td>
              <td><?= html_escape($req->department_name); ?></td>
              <td><?= render_priority_badge($req->priority_name, $req->priority_level); ?></td>
              <td><strong><?= html_escape($req->assigned_name ? $req->assigned_name : ($req->vendor_name ? $req->vendor_name : '-')); ?></strong></td>
              <td><?= render_status_badge($req->status_name, $req->badge_color); ?></td>
              <td>
                <a href="<?= base_url('requests/view/' . $req->id); ?>" class="btn btn-sm btn-info font-weight-bold">
                  <i class="fas fa-file-signature mr-1"></i> Submit Work Result
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
