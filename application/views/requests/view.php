<div class="row">
  <!-- Left Side: Request Summary -->
  <div class="col-md-8">
    <div class="card card-outline card-primary mb-4">
      <div class="card-header bg-white d-flex align-items-center justify-content-between">
        <h5 class="card-title font-weight-bold mb-0">
          <i class="fas fa-ticket-alt text-primary mr-1"></i> Request #<?= html_escape($request->register_no); ?>
        </h5>
        <div>
          <?= render_status_badge($request->status_name, $request->badge_color); ?>
          <?= render_priority_badge($request->priority_name, $request->priority_level); ?>
        </div>
      </div>
      <div class="card-body">
        <h4 class="font-weight-bold text-dark mb-3"><?= html_escape($request->subject); ?></h4>
        
        <div class="row bg-light p-3 rounded mb-4 border">
          <div class="col-md-4">
            <small class="text-muted d-block">Requestor</small>
            <strong class="text-dark"><i class="fas fa-user mr-1 text-primary"></i> <?= html_escape($request->requestor_name); ?></strong>
            <small class="d-block text-muted"><?= html_escape($request->requestor_email); ?></small>
          </div>
          <div class="col-md-4">
            <small class="text-muted d-block">Department</small>
            <strong class="text-dark"><i class="fas fa-building mr-1 text-info"></i> <?= html_escape($request->department_name); ?></strong>
          </div>
         <!--  <div class="col-md-4">
            <small class="text-muted d-block">Type & Priority</small>
            <strong class="text-dark"><i class="fas fa-layer-group mr-1 text-warning"></i> <?= html_escape($request->request_type_name); ?></strong>
            <small class="d-block text-muted">SLA Target: <?= $request->Priority; ?> Hours</small>
          </div> -->
        </div>

        <h6 class="font-weight-bold text-dark"><i class="fas fa-align-left text-secondary mr-1"></i> Description & Specifications:</h6>
        <div class="p-3 bg-white border rounded mb-4" style="white-space: pre-wrap; font-size: 0.95rem;"><?= html_escape($request->description); ?></div>

        <!-- <div class="row mb-3">
          <div class="col-md-6">
            <small class="text-muted d-block">Required Date Target:</small>
            <strong><i class="far fa-calendar-alt text-danger mr-1"></i> <?= format_date($request->request_date); ?></strong>
          </div>
          <div class="col-md-6">
            <small class="text-muted d-block">Estimated Budget Cost:</small>
            <strong class="text-success h5 font-weight-bold"><?= format_rupiah($request->total_cost); ?></strong>
          </div>
        </div> -->

        <!-- Attachments Section -->
        <h6 class="font-weight-bold text-dark mt-4 mb-2"><i class="fas fa-paperclip text-info mr-1"></i> Attached Documents & Files (<?= count($attachments); ?>)</h6>
        <?php if (empty($attachments)): ?>
          <p class="text-muted text-sm border p-2 rounded bg-light">No attachments uploaded for this request.</p>
        <?php else: ?>
          <div class="list-group mb-4">
            <?php foreach ($attachments as $att): ?>
              <a href="<?= base_url($att->file_path); ?>" target="_blank" class="list-group-item list-group-item-action d-flex align-items-center justify-content-between">
                <div>
                  <i class="fas fa-file-download text-primary mr-2"></i>
                  <strong><?= html_escape($att->file_name); ?></strong>
                  <small class="text-muted ml-2">(<?= round($att->file_size / 1024, 1); ?> KB)</small>
                </div>
                <small class="text-muted">Uploaded by <?= html_escape($att->uploader_name); ?> at <?= format_datetime($att->created_at); ?></small>
              </a>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>

        <!-- Request Lines Section -->
        <h6 class="font-weight-bold text-dark mt-4 mb-2">
          <i class="fas fa-list text-primary mr-1"></i>
          Request Lines (<?= count($request_lines); ?>)
        </h6>
        <?php if (empty($request_lines)): ?>
          <p class="text-muted text-sm border p-2 rounded bg-light">No request lines available.</p>
        <?php else: ?>
          <div class="table-responsive border rounded mb-4">
            <table class="table table-sm table-striped mb-0">
              <thead class="thead-light">
                <tr>
                  <th>#</th>
                  <th>Type / Item</th>
                  <th>Title / Description</th>
                  <th>Required Date</th>
                  <th>Status</th>
                  <th class="text-right">Total Cost</th>
                  <th class="text-center">Action</th>
                </tr>
              </thead>
              <tbody>
								<?php foreach ($request_lines as $line_index => $line): ?>

										<tr>

												<td>
														<?= $line_index + 1; ?>
												</td>

												<td>
														<strong>
																<?= html_escape(
																		!empty($line->request_type_name)
																				? $line->request_type_name
																				: '-'
																); ?>
														</strong>

														<small class="d-block text-muted">
																<?= html_escape(
																		!empty($line->request_item_name)
																				? $line->request_item_name
																				: '-'
																); ?>
														</small>
												</td>

												<td>
														<strong>
																<?= html_escape($line->title); ?>
														</strong>

														<?php if (!empty($line->description)): ?>
																<small class="d-block text-muted">
																		<?= html_escape($line->description); ?>
																</small>
														<?php endif; ?>
												</td>

												<td>
														<?= !empty($line->required_date)
																? format_date($line->required_date)
																: '-';
														?>
												</td>

												<td>
														<span class="badge badge-secondary">
																<?= html_escape(
																		!empty($line->status_name)
																				? $line->status_name
																				: '-'
																); ?>
														</span>
												</td>

												<td class="text-right">
														<?= format_rupiah((float) $line->total_cost); ?>
												</td>

												<td class="text-center">

														<?php if ((int) $line->testing_done === 0): ?>

																<button
																		type="button"
																		class="btn btn-sm text-white"
																		style="background-color: #9333ea;"
																		data-toggle="modal"
																		data-target="#modalUAT_<?= (int) $line->id; ?>"
																		title="Record testing result">

																		<i class="fas fa-vial mr-1"></i>
																		Record Testing Result

																</button>

														<?php elseif ((int) $line->testing_done === 1): ?>

																<span class="badge badge-success">
																		<i class="fas fa-check mr-1"></i>
																		Tested
																</span>

														<?php else: ?>

																<button
																		type="button"
																		class="btn btn-sm btn-success"
																		data-toggle="modal"
																		data-target="#modalUAT_<?= (int) $line->id; ?>"
																		title="Record line testing result">

																		<i class="fas fa-flask mr-1"></i>
																		Testing (UAT)

																</button>

														<?php endif; ?>

												</td>

										</tr>

								<?php endforeach; ?>
						</tbody>
            </table>
          </div>
        <?php endif; ?>

        <!-- Work Result Section (if completed / in testing / work recorded) -->
        <?php if (!empty($work_result)): ?>
          <div class="card card-outline card-success mt-4">
            <div class="card-header bg-light">
              <h6 class="card-title font-weight-bold mb-0 text-success"><i class="fas fa-check-circle mr-1"></i> Work Execution Result Details</h6>
            </div>
            <div class="card-body">
              <p class="mb-1"><strong>Submitted By:</strong> <?= html_escape($work_result->worker_name); ?> (<?= format_datetime($work_result->completion_date); ?>)</p>
              <p class="mb-1"><strong>Summary of Work:</strong> <?= html_escape($work_result->work_summary); ?></p>
              <?php if ($work_result->resolution_details): ?>
                <p class="mb-1"><strong>Resolution Details:</strong> <?= html_escape($work_result->resolution_details); ?></p>
              <?php endif; ?>
              <?php if ($work_result->vendor_notes): ?>
                <p class="mb-0"><strong>Vendor Notes:</strong> <?= html_escape($work_result->vendor_notes); ?></p>
              <?php endif; ?>
            </div>
          </div>
        <?php endif; ?>

        <!-- Testing Section (UAT Logs) -->
        <?php if (!empty($testing_logs)): ?>
          <div class="card card-outline card-purple mt-4">
            <div class="card-header bg-light">
              <h6 class="card-title font-weight-bold mb-0 text-purple"><i class="fas fa-flask mr-1"></i> User Acceptance Testing (UAT) History</h6>
            </div>
            <div class="card-body p-0">
              <table class="table table-sm table-striped mb-0">
                <thead>
                  <tr>
                    <th>Tester</th>
                    <th>Date</th>
                    <th>Result</th>
                    <th>Notes</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($testing_logs as $test): ?>
                    <tr>
                      <td><?= html_escape($test->tester_name); ?></td>
                      <td><?= format_datetime($test->test_date); ?></td>
                      <td>
                        <span class="badge badge-<?= ($test->test_status === 'passed') ? 'success' : (($test->test_status === 'failed') ? 'danger' : 'warning'); ?>">
                          <?= strtoupper($test->test_status); ?>
                        </span>
                      </td>
                      <td><?= html_escape($test->test_notes); ?></td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>
        <?php endif; ?>

      </div>
      <div class="card-footer bg-white d-flex justify-content-between">
        <a href="<?= base_url('requests'); ?>" class="btn btn-secondary font-weight-bold"><i class="fas fa-arrow-left mr-1"></i> Back to List</a>
        <a href="<?= base_url('requests/export_pdf/' . $request->id); ?>" target="_blank" class="btn btn-danger font-weight-bold"><i class="fas fa-file-pdf mr-1"></i> Print / Export PDF</a>
      </div>
    </div>
  </div>

  <!-- Right Side: Workflow Action Panel & Approval History -->
  <div class="col-md-4">
    
    <!-- Action Panel based on Role & Status -->
    <div class="card card-outline card-warning mb-4">
      <div class="card-header bg-white">
        <h5 class="card-title font-weight-bold mb-0"><i class="fas fa-tasks text-warning mr-1"></i> Workflow Action</h5>
      </div>
      <div class="card-body">
        
        <!-- Manager Approval Action -->
        <?php if ($current_user['role_name'] === 'Manager' && $request->status_code === 'PENDING_MGR'): ?>
          <button class="btn btn-success btn-block font-weight-bold mb-2" data-toggle="modal" data-target="#modalApproveManager"><i class="fas fa-check-circle mr-1"></i> Approve Request</button>
          <button class="btn btn-danger btn-block font-weight-bold" data-toggle="modal" data-target="#modalReject"><i class="fas fa-times-circle mr-1"></i> Reject Request</button>
        
        <!-- Director Approval Action -->
        <?php elseif ($current_user['role_name'] === 'Director' && $request->status_code === 'PENDING_DIR'): ?>
          <button class="btn btn-success btn-block font-weight-bold mb-2" data-toggle="modal" data-target="#modalApproveDirector"><i class="fas fa-check-circle mr-1"></i> Approve Executive Request</button>
          <button class="btn btn-danger btn-block font-weight-bold" data-toggle="modal" data-target="#modalReject"><i class="fas fa-times-circle mr-1"></i> Reject Request</button>

        <!-- Admin IT Assignment Action -->
        <?php elseif ($current_user['role_name'] === 'Admin IT' && in_array($request->status_code, array('APPROVED', 'PENDING_MGR', 'PENDING_DIR'))): ?>
          <button class="btn btn-primary btn-block font-weight-bold mb-2" data-toggle="modal" data-target="#modalAssign"><i class="fas fa-user-plus mr-1"></i> Assign to IT Staff / Vendor</button>
          <button class="btn btn-danger btn-block font-weight-bold" data-toggle="modal" data-target="#modalReject"><i class="fas fa-times-circle mr-1"></i> Reject Request</button>

        <!-- IT Staff / Vendor Submit Work Result Action -->
        <?php elseif (in_array($current_user['role_name'], array('Admin IT', 'IT Staff', 'Vendor')) && $request->testing_done == 1 && $request->status_id != 12): ?>
          <button class="btn btn-info btn-block font-weight-bold" data-toggle="modal" data-target="#modalWorkResult"><i class="fas fa-tools mr-1"></i> Submit Completion / Work Result</button>

        <!-- Requestor or Staff Testing (UAT) Action -->
        <?php elseif ($request->status_name === 'IN PROGRESS' && (int) $request->testing_done === 1): ?>
          <!-- <button class="btn btn-purple btn-block text-white font-weight-bold" data-toggle="modal" data-target="#modalUAT" style="background-color: #9333ea;"><i class="fas fa-vial mr-1"></i> Record Testing Result (UAT)</button> -->

        <?php else: ?>
          <p class="text-muted text-center mb-0">Current status: <strong><?= $request->status_name; ?></strong>. No pending actions required for your account.</p>
        <?php endif; ?>

      </div>
    </div>

    <!-- Approval History Card -->
    <!-- <div class="card">
      <div class="card-header bg-white">
        <h5 class="card-title font-weight-bold mb-0"><i class="fas fa-history text-secondary mr-1"></i> Approval History</h5>
      </div>
      <div class="card-body p-3">
        <?php if (empty($approvals)): ?>
          <p class="text-muted text-sm mb-0">No approval records yet.</p>
        <?php else: ?>
          <ul class="list-unstyled mb-0">
            <?php foreach ($approvals as $app): ?>
              <li class="border-bottom pb-2 mb-2">
                <div class="d-flex justify-content-between align-items-center">
                  <strong><?= html_escape($app->role_level); ?></strong>
                  <span class="badge badge-<?= ($app->approval_status === 'approved') ? 'success' : (($app->approval_status === 'rejected') ? 'danger' : 'warning'); ?>">
                    <?= strtoupper($app->approval_status); ?>
                  </span>
                </div>
                <small class="d-block text-muted">Approver: <?= html_escape($app->approver_name ? $app->approver_name : '-'); ?></small>
                <?php if ($app->notes): ?>
                  <small class="d-block text-dark bg-light p-1 rounded mt-1"><em>"<?= html_escape($app->notes); ?>"</em></small>
                <?php endif; ?>
                <small class="text-xs text-muted float-right"><?= format_datetime($app->approved_at ? $app->approved_at : $app->created_at); ?></small>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </div>
    </div> -->

  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.btn-record-line-testing').forEach(function (button) {
      button.addEventListener('click', function (event) {
        var requestIdInput = document.getElementById('uatRequestId');
        var lineId = button.getAttribute('data-line-id');

        if (requestIdInput) {
          requestIdInput.value = lineId;
        }
      });
    });
  });
</script>

<!-- ================= MODALS ================= -->

<!-- Modal Manager Approve -->
<div class="modal fade" id="modalApproveManager" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <form action="<?= base_url('approvals/process'); ?>" method="post" class="modal-content">
      <input type="hidden" name="request_id" value="<?= $request->id; ?>">
      <input type="hidden" name="action" value="approve">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title font-weight-bold"><i class="fas fa-check-circle mr-1"></i> Department Manager Approval</h5>
        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <p>Are you sure you want to approve request <strong>#<?= $request->register_no; ?></strong>?</p>
        <div class="form-group">
          <label>Approval Notes / Justification</label>
          <textarea name="notes" class="form-control" rows="3" placeholder="Enter notes..."></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-success font-weight-bold">Approve</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Director Approve -->
<div class="modal fade" id="modalApproveDirector" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <form action="<?= base_url('approvals/process'); ?>" method="post" class="modal-content">
      <input type="hidden" name="request_id" value="<?= $request->id; ?>">
      <input type="hidden" name="action" value="approve">
      <div class="modal-header bg-info text-white">
        <h5 class="modal-title font-weight-bold"><i class="fas fa-check-circle mr-1"></i> Executive Director Approval</h5>
        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <p>Approve high-budget request <strong>#<?= $request->rehister_no; ?></strong> (Budget: <?= format_rupiah($request->total_cost); ?>)?</p>
        <div class="form-group">
          <label>Director Approval Notes</label>
          <textarea name="notes" class="form-control" rows="3" placeholder="Enter executive notes..."></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-info font-weight-bold">Approve & Authorize</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Admin Assign -->
<div class="modal fade" id="modalAssign" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <form action="<?= base_url('approvals/process'); ?>" method="post" class="modal-content">
      <input type="hidden" name="request_id" value="<?= $request->id; ?>">
      <input type="hidden" name="action" value="assign">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title font-weight-bold"><i class="fas fa-user-plus mr-1"></i> Assign Ticket Execution</h5>
        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <div class="form-group">
          <label>Assign Internal IT Staff</label>
          <select name="assigned_to" class="form-control select2">
            <option value="">-- Select IT Staff --</option>
            <?php foreach ($it_staff_list as $staff): ?>
              <option value="<?= $staff->id; ?>"><?= html_escape($staff->full_name); ?> (@<?= html_escape($staff->username); ?>)</option>
            <?php endforeach; ?>
          </select>
        </div>
        <p class="text-center font-weight-bold text-muted my-2">- OR -</p>
        <div class="form-group">
          <label>Assign External Vendor</label>
          <select name="vendor_id" class="form-control select2">
            <option value="">-- Select Vendor Provider --</option>
            <?php foreach ($vendor_list as $ven): ?>
              <option value="<?= $ven->id; ?>"><?= html_escape($ven->company_name); ?> (<?= html_escape($ven->contact_person); ?>)</option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary font-weight-bold">Assign & Start Progress</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Work Result Submission -->
<div class="modal fade" id="modalWorkResult" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg" role="document">
    <form action="<?= base_url('results/submit'); ?>" method="post" class="modal-content">
      <input type="hidden" name="request_id" value="<?= $request->id; ?>">
      <div class="modal-header bg-info text-white">
        <h5 class="modal-title font-weight-bold"><i class="fas fa-tools mr-1"></i> Submit Work Completion Details</h5>
        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <!-- <div class="form-group">
          <label>Work Summary <span class="text-danger">*</span></label>
          <input type="text" name="work_summary" class="form-control" placeholder="Brief summary of actions taken..." required>
        </div> -->
        <div class="form-group">
          <label>Resolution & Technical Details</label>
          <textarea name="resolution_details" class="form-control" rows="4" placeholder="Detailed technical steps, hardware serial numbers, installed licenses..."></textarea>
        </div>
        <div class="form-group">
          <label>Vendor / Contractor Notes (Optional)</label>
          <input type="text" name="vendor_notes" class="form-control" placeholder="Optional vendor invoice or warranty info...">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-info font-weight-bold">Submit Work & Request UAT</button>
      </div>
    </form>
  </div>
</div>
<?php foreach ($request_lines as $line): ?>

    <div
        class="modal fade"
        id="modalUAT_<?= (int) $line->id; ?>"
        tabindex="-1"
        role="dialog">

        <div class="modal-dialog" role="document">

            <form
                action="<?= base_url('testing/record_line'); ?>"
                method="post"
                class="modal-content">

                <input
                    type="hidden"
                    name="request_id"
                    value="<?= (int) $request->id; ?>">

                <input
                    type="hidden"
                    name="line_id"
                    value="<?= (int) $line->id; ?>">

                <div
                    class="modal-header text-white"
                    style="background-color:#9333ea;">

                    <h5 class="modal-title">
                        <i class="fas fa-vial mr-1"></i>
                        UAT - <?= html_escape($line->title); ?>
                    </h5>

                    <button
                        type="button"
                        class="close text-white"
                        data-dismiss="modal">
                        &times;
                    </button>

                </div>

                <div class="modal-body">

                    <div class="form-group">
                        <label>
                            Testing Outcome
                            <span class="text-danger">*</span>
                        </label>

                        <select
                            name="test_status"
                            class="form-control"
                            required>

                            <option value="passed">
                                PASSED - Request resolved satisfactorily
                            </option>

                            <option value="failed">
                                FAILED - Issues remain / Send back to IT
                            </option>

                        </select>
                    </div>
										<!-- <div class="form-group">
												<label>
                            Working Type
                            <span class="text-danger">*</span>
                        </label>
												<select
														name="working_type"
														class="form-control"
														required>
														<option value="">-- Select Working Type --</option>
														<option value="internal">Internal</option>
														<option value="vendor">Vendor</option>
												</select>
										</div> -->
                    <div class="form-group">
                        <label>
                            Testing Feedback & Notes
                            <span class="text-danger">*</span>
                        </label>

                        <textarea
                            name="test_notes"
                            class="form-control"
                            rows="4"
                            required></textarea>
                    </div>

                </div>

                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-secondary"
                        data-dismiss="modal">
                        Cancel
                    </button>

                    <button
                        type="submit"
                        class="btn text-white font-weight-bold"
                        style="background-color:#9333ea;">
                        <i class="fas fa-save mr-1"></i>
                        Record UAT Result
                    </button>

                </div>

            </form>

        </div>

    </div>

<?php endforeach; ?>
<!-- Modal UAT Testing Result -->
<div class="modal fade" id="modalUAT" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <form action="<?= base_url('testing/record'); ?>" method="post" class="modal-content">
      <input type="hidden" name="request_id" id="uatRequestId" value="<?= $request->id; ?>">
      <div class="modal-header bg-purple text-white" style="background-color: #9333ea;">
        <h5 class="modal-title font-weight-bold"><i class="fas fa-vial mr-1"></i> User Acceptance Testing (UAT)</h5>
        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <div class="form-group">
          <label>Testing Outcome <span class="text-danger">*</span></label>
          <select name="test_status" class="form-control" required>
            <option value="passed">PASSED - Request resolved satisfactorily</option>
            <option value="failed">FAILED - Issues remain / Send back to IT</option>
          </select>
        </div>
        <div class="form-group">
          <label>Testing Feedback & Notes <span class="text-danger">*</span></label>
          <textarea name="test_notes" class="form-control" rows="4" placeholder="State your verification feedback..." required></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-purple text-white font-weight-bold" style="background-color: #9333ea;">Record UAT Result</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Reject -->
<div class="modal fade" id="modalReject" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <form action="<?= base_url('approvals/process'); ?>" method="post" class="modal-content">
      <input type="hidden" name="request_id" value="<?= $request->id; ?>">
      <input type="hidden" name="action" value="reject">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title font-weight-bold"><i class="fas fa-times-circle mr-1"></i> Reject IT Request</h5>
        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <div class="form-group">
          <label>Reason for Rejection <span class="text-danger">*</span></label>
          <textarea name="notes" class="form-control" rows="4" placeholder="Provide clear reason for rejection..." required></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-danger font-weight-bold">Confirm Rejection</button>
      </div>
    </form>
  </div>
</div>
