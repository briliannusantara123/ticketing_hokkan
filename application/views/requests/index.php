<div class="card card-outline card-primary mb-4 shadow-sm">
  <div class="card-header bg-white border-bottom-0 py-3">
    <h5 class="card-title font-weight-bold mb-0 text-dark">
      <i class="fas fa-filter text-primary mr-2"></i> Search & Filter
    </h5>
  </div>
  <div class="card-body">
    <form action="<?= base_url('requests'); ?>" method="get">
      <div class="row align-items-end">
        <div class="col-md-4">
          <div class="form-group mb-0">
            <label class="text-muted small font-weight-bold mb-2">Search</label>
            <input type="text" name="search" class="form-control form-control-sm" placeholder="Register No, requestor, department" value="<?= isset($filters['search']) ? html_escape($filters['search']) : ''; ?>">
          </div>
        </div>

        <div class="col-md-3">
          <div class="form-group mb-0">
            <label class="text-muted small font-weight-bold mb-2">Start Date</label>
            <input type="date" name="start_date" class="form-control form-control-sm" value="<?= isset($filters['start_date']) ? $filters['start_date'] : ''; ?>">
          </div>
        </div>

        <div class="col-md-3">
          <div class="form-group mb-0">
            <label class="text-muted small font-weight-bold mb-2">End Date</label>
            <input type="date" name="end_date" class="form-control form-control-sm" value="<?= isset($filters['end_date']) ? $filters['end_date'] : ''; ?>">
          </div>
        </div>

        <div class="col-md-2">
          <div class="d-flex justify-content-end">
            <button type="submit" class="btn btn-primary btn-sm font-weight-bold mr-2">
              <i class="fas fa-search mr-1"></i> Apply
            </button>
            <a href="<?= base_url('requests'); ?>" class="btn btn-secondary btn-sm font-weight-bold">
              <i class="fas fa-undo mr-1"></i> Reset
            </a>
          </div>
        </div>
      </div>
    </form>
  </div>
</div>

<div class="card card-outline card-light shadow-sm">
  <div class="card-header bg-white d-flex align-items-center justify-content-between border-bottom-0 py-3">
    <h5 class="card-title font-weight-bold mb-0 text-dark">
      <i class="fas fa-list text-info mr-2"></i> IT Request Tickets
    </h5>

    <?php if (in_array($current_user['role_name'], array('Admin IT', 'Requestor', 'Manager', 'GA', 'VP','IT Staff'))): ?>
      <div class="d-flex align-items-center">
        <a href="<?= base_url('requests/export_excel') . '?' . http_build_query($filters); ?>" class="btn btn-success btn-sm font-weight-bold shadow-sm mr-2">
          <i class="fas fa-file-excel mr-1"></i> Export Excel
        </a>

        <?php if (in_array($current_user['role_name'], array('Manager','GA','VP'))): ?>
          <div id="bulkActions" class="d-none mr-2">
            <a href="#" id="bulkApprovalBtn" class="btn btn-sm btn-success mr-2 shadow-sm">
              <i class="fas fa-check mr-1"></i>
              Approval
            </a>
            <a href="#" id="bulkDeclineBtn" class="btn btn-sm btn-danger shadow-sm">
              <i class="fas fa-times mr-1"></i>
              Decline
            </a>
          </div>
        <?php endif; ?>

        <a href="<?= base_url('requests/create'); ?>" class="btn btn-primary btn-sm font-weight-bold shadow-sm">
          <i class="fas fa-plus-circle mr-1"></i> New Request
        </a>
      </div>
    <?php endif; ?>
  </div>

  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-bordered table-hover mb-0 datatable requests-table w-100">
        <thead class="thead-light">
          <tr>
            <?php if (in_array($current_user['role_name'], array('Manager','GA','VP'))): ?>
              <th class="text-center align-middle" style="width: 80px;">
                <div class="d-flex align-items-center justify-content-center">
                  <span class="mr-2 small">All</span>
                  <input type="checkbox" id="selectAllRequests" class="form-check-input m-0">
                </div>
              </th>
            <?php endif; ?>
            <th class="align-middle">Register No</th>
            <th class="align-middle">Requestor</th>
            <th class="align-middle">NIK</th>
            <th class="align-middle">Department</th>
            <th class="align-middle">Pre-Meeting</th>
            <th class="align-middle">Request Date</th>
            <th class="align-middle">Status</th>
            <th class="text-center align-middle" style="width: 120px;">Action</th>
          </tr>
        </thead>
        <tbody>
						<?php foreach ($requests as $req): ?>

								<?php
								// Jika Manager, hanya tampilkan status_id = 10
								if (
										$current_user['role_name'] === 'Manager' &&
										(int) $req->status_id !== 10
								) {
										continue;
								}

								$statusText = trim((string) ($req->status ?? '-'));
								$statusClass = 'secondary';

								if (stripos($statusText, 'approved') !== false) {
										$statusClass = 'success';
								} elseif (stripos($statusText, 'pending') !== false) {
										$statusClass = 'warning';
								} elseif (
										stripos($statusText, 'reject') !== false ||
										stripos($statusText, 'decline') !== false
								) {
										$statusClass = 'danger';
								} elseif (
										stripos($statusText, 'progress') !== false ||
										stripos($statusText, 'testing') !== false
								) {
										$statusClass = 'info';
								} elseif (stripos($statusText, 'complete') !== false) {
										$statusClass = 'primary';
								} elseif (stripos($statusText, 'done') !== false) {
										$statusClass = 'success';
								} elseif (stripos($statusText, 'open') !== false) {
										$statusClass = 'warning';
								}
								?>

								<tr>

										<?php if ($current_user['role_name'] === 'Manager' || $current_user['role_name'] === 'GA' || $current_user['role_name'] === 'VP'): ?>
												<td class="text-center align-middle">
														<input
																type="checkbox"
																class="form-check-input request-checkbox m-0"
																data-request-id="<?= (int) $req->id; ?>"
														>
												</td>
										<?php endif; ?>

										<td class="font-weight-bold align-middle">
												<a
														href="<?= base_url('requests/view_header/' . $req->id); ?>"
														class="text-primary"
												>
														<?= html_escape($req->register_no); ?>
												</a>
										</td>

										<td class="align-middle">
												<?= html_escape($req->requestor_name); ?>
										</td>

										<td class="align-middle">
												<?= html_escape($req->nik ? $req->nik : '-'); ?>
										</td>

										<td class="align-middle">
												<?= html_escape(
														$req->department_name
																? $req->department_name
																: '-'
												); ?>
										</td>

										<td class="align-middle">
												<?= html_escape(
														mb_strimwidth(
																$req->pre_meeting,
																0,
																80,
																'...'
														)
												); ?>
										</td>

										<td class="align-middle">
												<?= format_date($req->request_date); ?>
										</td>

										<td class="align-middle">
												<span class="badge badge-pill badge-<?= $statusClass ?> px-3 py-2 text-uppercase small font-weight-bold">
														<?= html_escape($statusText ?: '-'); ?>
												</span>
										</td>

										<td class="text-center align-middle">
												<a
														href="<?= base_url('requests/view_header/' . $req->id); ?>"
														class="btn btn-xs btn-info"
														title="View Detail"
												>
														<i class="fas fa-eye mr-1"></i> View
												</a>
										</td>

								</tr>

						<?php endforeach; ?>
				</tbody>
      </table>
    </div>
  </div>
</div>

<style>
  .card-outline.card-light {
    border-top: 3px solid #e9ecef;
  }

  .datatable thead th {
    font-size: 0.8rem;
    letter-spacing: 0.02em;
    text-transform: uppercase;
    color: #495057;
  }

  .datatable tbody td {
    font-size: 0.9rem;
    vertical-align: middle;
  }

  .datatable tbody tr:hover {
    background-color: #f8f9fa;
  }

  .form-check-input {
    width: 16px;
    height: 16px;
    cursor: pointer;
  }

  #bulkActions {
    display: inline-flex;
    align-items: center;
    background: #f8f9fa;
    border: 1px solid #e9ecef;
    border-radius: 8px;
    padding: 4px 6px;
  }

  .btn-xs {
    padding: 0.25rem 0.6rem;
    font-size: 0.75rem;
    line-height: 1.5;
    border-radius: 0.35rem;
  }
</style>

<script>
window.addEventListener('DOMContentLoaded', function () {
    if (!window.jQuery) {
        return;
    }

    const $ = window.jQuery;
    const $selectAll = $('#selectAllRequests');
    const $checkboxes = $('.request-checkbox');
    const $bulkActions = $('#bulkActions');
    const $approvalBtn = $('#bulkApprovalBtn');
    const $declineBtn = $('#bulkDeclineBtn');

    function refreshBulkActions() {
        const selected = $checkboxes.filter(':checked');

        if (selected.length > 0) {
            $bulkActions.removeClass('d-none');

            const ids = selected.map(function () {
                return $(this).data('request-id');
            }).get();

            if (ids.length === 1) {
                $approvalBtn.attr('href', '<?= base_url('requests/approval'); ?>/' + ids[0]);
                $declineBtn.attr('href', '<?= base_url('requests/decline'); ?>/' + ids[0]);
            } else {
                $approvalBtn.attr('href', '<?= base_url('requests/bulk_approval'); ?>?ids=' + ids.join(','));
                $declineBtn.attr('href', '<?= base_url('requests/bulk_decline'); ?>?ids=' + ids.join(','));
            }
        } else {
            $bulkActions.addClass('d-none');
        }
    }

    if ($selectAll.length) {
        $selectAll.on('change', function () {
            $checkboxes.prop('checked', this.checked);
            refreshBulkActions();
        });
    }

    $checkboxes.on('change', function () {
        const allChecked = $checkboxes.length === $checkboxes.filter(':checked').length;
        $selectAll.prop('checked', allChecked);
        refreshBulkActions();
    });

    refreshBulkActions();
});
</script>
