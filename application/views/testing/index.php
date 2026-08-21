<div class="card card-outline card-purple" style="border-top-color: #9333ea;">
  <div class="card-header bg-white">
    <h5 class="card-title font-weight-bold mb-0" style="color: #9333ea;"><i class="fas fa-flask mr-1"></i> User Acceptance Testing (UAT) Queue</h5>
  </div>
  <div class="card-body">
    <p class="text-muted mb-3">Requests where work has been completed by IT/Vendor and are waiting for User Testing & Verification.</p>

    <div class="table-responsive">
      <table class="table table-bordered table-hover datatable w-100">
        <thead>
          <tr>
            <th>Request No</th>
            <th>Subject</th>
            <th>Requestor</th>
            <th>Department</th>
            <th>Completed By</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($requests as $req): ?>
						<?php if($req->is_testing === '1'): ?>
							<tr>
								<td class="font-weight-bold"><a href="<?= base_url('requests/view/' . $req->id); ?>"><?= html_escape($req->register_no); ?></a></td>
								<td><?= html_escape($req->subject); ?></td>
								<td><?= html_escape($req->requestor_name); ?></td>
								<td><?= html_escape($req->department_name); ?></td>
								<td><?= html_escape($req->assigned_name); ?></td>
								<td><?= render_status_badge($req->status_name, $req->badge_color); ?></td>
								<td>
									<a href="<?= base_url('requests/view/' . $req->id); ?>" class="btn btn-sm text-white font-weight-bold" style="background-color: #9333ea;">
										<i class="fas fa-vial mr-1"></i> Perform UAT
									</a>
								</td>
							</tr>
						<?php endif; ?>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
