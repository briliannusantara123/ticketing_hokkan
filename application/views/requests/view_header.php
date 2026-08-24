<?php $user = $this->session->userdata('user'); ?>
<div class="card card-outline card-primary">

    <!-- ===================================================== -->
    <!-- HEADER -->
    <!-- ===================================================== -->

    <div class="card-header bg-white d-flex align-items-center">

		<!-- Title -->
		<h5 class="card-title font-weight-bold mb-0">
			<i class="fas fa-folder-open text-primary mr-1"></i>
			Request Header Detail
		</h5>

		<!-- Back -->
		<a href="<?= base_url('requests'); ?>"
		class="btn btn-sm btn-secondary ml-3">
			<i class="fas fa-arrow-left mr-1"></i>
			Back to List
		</a>
		<?php

			$approval_roles = array(
				4 => 'approval_manager',
				7 => 'approval_ga',
				8 => 'approval_vp'
			);

			$role_id = (int) $user['role_id'];

			if (
				isset($approval_roles[$role_id]) &&
				(int) $request->{$approval_roles[$role_id]} === 0 &&
				$request->status_name === 'PENDING APPROVAL'
			):
			?>

				<div class="ml-auto d-flex align-items-center">

					<!-- APPROVAL -->
					<a
						href="<?= base_url('requests/approval/' . $request->id); ?>"
						class="btn btn-sm btn-success mr-2">

						<i class="fas fa-check mr-1"></i>
						Approval

					</a>


					<!-- DECLINE -->
					<button
						type="button"
						class="btn btn-sm btn-danger"
						data-toggle="modal"
						data-target="#modalDecline">

						<i class="fas fa-times mr-1"></i>
						Decline

					</button>

				</div>

			<?php endif; ?>

		<?php if (in_array($user['role_id'], array('2'))): ?>
			<?php if($request->status_id == 11): ?>
				<?php if($request->is_testing == 0): ?>
					<!-- <div class="ml-auto d-flex align-items-center">

						<a href="<?= base_url('requests/testing/'.$request->id); ?>"
						class="btn btn-sm btn-success mr-2">
							<i class="nav-icon fas fa-flask text-purple"></i>
								Testing (UAT)
							</a>

					</div> -->
				<?php endif; ?>
			<?php endif; ?>
		<?php endif; ?>

	</div>

    <div class="card-body">


        <!-- ===================================================== -->
        <!-- REQUEST HEADER -->
        <!-- ===================================================== -->

        <div class="row mb-3">

            <!-- REGISTER NO -->
            <div class="col-md-4">

                <div class="text-muted small">
                    Register No
                </div>

                <div class="h5 font-weight-bold">

                    <?= html_escape(
                        $request->register_no
                    ); ?>

                </div>

            </div>


            <!-- REQUESTOR -->
            <div class="col-md-4">

                <div class="text-muted small">
                    Requestor
                </div>

                <div class="h5 font-weight-bold">

                    <?= html_escape(
                        $request->requestor_name
                    ); ?>

                </div>

            </div>


            <!-- NIK -->
            <div class="col-md-4">

                <div class="text-muted small">
                    NIK
                </div>

                <div class="h5 font-weight-bold">

                    <?= html_escape(
                        !empty($request->nik)
                            ? $request->nik
                            : '-'
                    ); ?>

                </div>

            </div>

        </div>


        <div class="row mb-4">

            <!-- DEPARTMENT -->
            <div class="col-md-4">

                <div class="text-muted small">
                    Department
                </div>

                <div class="font-weight-bold">

                    <?= html_escape(
                        !empty($request->department_name)
                            ? $request->department_name
                            : '-'
                    ); ?>

                </div>

            </div>


            <!-- REQUEST DATE -->
            <div class="col-md-4">

                <div class="text-muted small">
                    Request Date
                </div>

                <div class="font-weight-bold">

                    <?= format_date(
                        $request->request_date
                    ); ?>

                </div>

            </div>


            <!-- CREATED AT -->
            <div class="col-md-4">

                <div class="text-muted small">
                    Created At
                </div>

                <div class="font-weight-bold">

                    <?= format_datetime(
                        $request->created_at
                    ); ?>

                </div>

            </div>

        </div>

		<div class="row mb-4">

            <!-- DEPARTMENT -->
			 <div class="col-md-6">

                <div class="text-muted small font-weight-bold mb-2">
					<i class="fas fa-sticky-note text-primary mr-1"></i>
					Subject
				</div>

				<div class="border rounded bg-light px-3 py-3">

					<?php if (!empty($request->subject)): ?>

						<?= html_escape($request->subject); ?>

					<?php else: ?>

						<span class="text-muted font-italic">
							No pre-meeting notes available.
						</span>

					<?php endif; ?>

				</div>

            </div>
			
            <div class="col-md-6">

                <div class="text-muted small font-weight-bold mb-2">
					<i class="fas fa-sticky-note text-primary mr-1"></i>
					Pre-Meeting Notes
				</div>

				<div class="border rounded bg-light px-3 py-3">

					<?php if (!empty($request->pre_meeting)): ?>

						<?= html_escape($request->pre_meeting); ?>

					<?php else: ?>

						<span class="text-muted font-italic">
							No pre-meeting notes available.
						</span>

					<?php endif; ?>

				</div>

            </div>

			<div class="col-md-6">

                <div class="text-muted small font-weight-bold mb-2">
				<i class="fas fa-sticky-note text-primary mr-1"></i>
				Detailed Description & Specification Requirements
				</div>

				<div class="border rounded bg-light px-3 py-3">

					<?php if (!empty($request->description)): ?>

						<?= html_escape($request->description); ?>

					<?php else: ?>

						<span class="text-muted font-italic">
							No pre-meeting notes available.
						</span>

					<?php endif; ?>

				</div>

            </div>
            <!-- REQUEST DATE -->
            <div class="col-md-6">

                <div class="text-muted small font-weight-bold mb-2">
				<i class="fas fa-sticky-note text-primary mr-1"></i>
				Priority
				</div>

                <div class="font-weight-bold">
					<select 
						name="priority_id" disabled
						class="form-control form-control-sm priority-select"
						data-request-id="<?= $request->id ?>"
					>
						<option selected disabled>Select Priority</option>

						<?php foreach ($priorities as $p): ?>
							<option 
								value="<?= $p->id ?>"
								<?= ($request->priorities_id == $p->id) ? 'selected' : '' ?>
							>
								<?= $p->name ?>
							</option>
						<?php endforeach; ?>
					</select>
				</div>

            </div>
            <?php
                $current_role_name = strtolower(trim((string) ($user['role_name'] ?? '')));
                $is_it_staff = $current_role_name === 'it staff'
                    && (int) ($user['role_id'] ?? 0) !== 3;
            ?>
            <?php if ($is_it_staff): ?>
                <div class="col-md-6">

                <div class="text-muted small font-weight-bold mb-2">
                <i class="fas fa-sticky-note text-primary mr-1"></i>
                Working Type<span class="text-danger">*</span>
                </div>

                <select
                    name="working_type"
                    id="workingType"
                    class="form-control"
                    required>
                    <option value="" disabled <?= empty($request->working_type) ? 'selected' : ''; ?>>-- Select Working Type --</option>
                    <option value="internal" <?= strtolower((string) $request->working_type) === 'internal' ? 'selected' : ''; ?>>Internal</option>
                    <option value="vendor" <?= strtolower((string) $request->working_type) === 'vendor' ? 'selected' : ''; ?>>Vendor</option>
                </select>
            </div>
            <?php endif; ?>
			<div class="col-md-6">

                <div class="text-muted small font-weight-bold mb-2">
				<i class="fas fa-sticky-note text-primary mr-1"></i>
				Status
				</div>

				<div class="font-weight-bold">
					<h4 class="btn btn-<?= $request->status_badge_color ?>"><?= $request->status_name ?>  </h4>
					<!-- <select 
						name="status_id" 
						class="form-control form-control-sm status-select"
						data-request-id="<?= $request->id ?>"
					>
						<option selected disabled>Select Status</option>

						<?php foreach ($status_header as $p): ?>
							<option 
								value="<?= $p->id ?>"
								<?= ($request->status_id == $p->id) ? 'selected' : '' ?>
							>
								<?= $p->name ?>
							</option>
						<?php endforeach; ?>
					</select> -->
				</div>
            </div>
			
        </div>
		
        <!-- ========================= -->
		<!-- REQUEST LINES -->
		<!-- ========================= -->
		<?php
		if (in_array($user['role_id'], array('1','2','4','7','8'))):
		?>
		<div class="card border">

			<div class="card-header bg-light d-flex justify-content-between align-items-center">

				<h6 class="mb-0 font-weight-bold">
					<i class="fas fa-list text-primary mr-1"></i>
					Request Lines
				</h6>
			<?php
				if (in_array($user['role_id'], array('1', '2'))):
			?>
				<?php if($request->status_name == 'OPEN'): ?>
					<button
						type="button"
						class="btn btn-sm btn-primary"
						id="btnAddLine">

						<i class="fas fa-plus mr-1"></i>
						Add Line

					</button>
				<?php endif; ?>
			<?php endif; ?>
			</div>


			<div class="card-body">

				<form
					method="post"
					action="<?= base_url('requests/save_lines/' . $request->id); ?>"
					id="requestLinesForm">

					<div class="table-responsive">

						<table
							class="table table-bordered"
							id="requestLinesTable">

							<thead class="thead-light">

								<tr>

									<th style="width: 40px;">
										#
									</th>

									<th style="width: 145px;">
										Request Type
									</th>

									<th style="width: 145px;">
										Request Item
									</th>

									<th style="width: 120px;">
										Priority
									</th>

									<th>
										Title / Description
									</th>

									<th style="width: 125px;">
										Required Date
									</th>

									<th style="width: 125px;">
										Status
									</th>

									<th style="width: 120px;">
										Total Cost
									</th>
									<?php
										if (in_array($user['role_id'], array('2'))):
									?>
										<?php if($request->status_name == 'OPEN' || $request->status_name == 'IN PROGRESS'): ?>
											<th style="width: 60px;">
												Action
											</th>
										<?php endif; ?>
									<?php endif; ?>
								</tr>

							</thead>


							<tbody id="requestLinesBody">

							<?php if (!empty($request_lines)): ?>

								<?php foreach ($request_lines as $index => $line): ?>

									<tr
										class="request-line existing-line"
										data-id="<?= $line->id; ?>">

										<!-- NUMBER -->
										<td class="text-center line-number">
											<?= $index + 1; ?>
										</td>


										<!-- REQUEST TYPE -->
										<td>

											<select
												name="lines[<?= $index; ?>][request_type_id]"
												class="form-control form-control-sm"
												required>

												<option value="">
													-- Select Type --
												</option>

												<?php foreach ($request_types as $type): ?>

													<option
														value="<?= $type->id; ?>"
														<?= ($type->id == $line->request_type_id)
															? 'selected'
															: ''; ?>>

														<?= html_escape($type->name); ?>

													</option>

												<?php endforeach; ?>

											</select>

										</td>

										<!-- REQUEST ITEM -->
										<td>

											<select
												name="lines[<?= $index; ?>][request_item_id]"
												class="form-control form-control-sm"
												required>

												<option value="">
													-- Select Item --
												</option>

												<?php foreach ($request_items as $item): ?>

													<option
														value="<?= $item->id; ?>"
														<?= (!empty($line->request_item_id) && $item->id == $line->request_item_id)
															? 'selected'
															: ''; ?>>

														<?= html_escape($item->item_name); ?>

													</option>

												<?php endforeach; ?>

											</select>

										</td>


										<!-- PRIORITY -->
										<td>

											<select
												name="lines[<?= $index; ?>][priority_id]"
												class="form-control form-control-sm"
												required>

												<option value="">
													-- Select Priority --
												</option>

												<?php foreach ($priorities as $priority): ?>

													<option
														value="<?= $priority->id; ?>"
														<?= ($priority->id == $line->priority_id)
															? 'selected'
															: ''; ?>>

														<?= html_escape($priority->name); ?>

													</option>

												<?php endforeach; ?>

											</select>

										</td>


										<!-- TITLE + DESCRIPTION -->
										<td>

											<input
												type="text"
												name="lines[<?= $index; ?>][title]"
												class="form-control form-control-sm mb-1"
												placeholder="Request title"
												value="<?= html_escape($line->title); ?>"
												required>


											<textarea
												name="lines[<?= $index; ?>][description]"
												class="form-control form-control-sm"
												rows="2"
												placeholder="Detailed description / specification requirements"><?= html_escape($line->description); ?></textarea>

										</td>


										<!-- REQUIRED DATE -->
										<td>

											<input
												type="date"
												name="lines[<?= $index; ?>][required_date]"
												class="form-control form-control-sm"
												value="<?= html_escape($line->required_date); ?>">

										</td>
										<td>
											
											<h4 class="btn btn-<?= $line->status_badge_color ?>"><?= $line->status_name ?>  </h4>
											<!-- <select
												name="lines[<?= $index; ?>][status_id]"
												class="form-control form-control-sm"
												required>

												<option value="">
													-- Select Status --
												</option>

												<?php foreach ($status_lines as $s): ?>

													<option
														value="<?= $s->id; ?>"
														<?= ($s->id == $line->status_id)
															? 'selected'
															: ''; ?>>

														<?= html_escape($s->name); ?>

													</option>

												<?php endforeach; ?>

											</select> -->

										</td>


										<!-- TOTAL COST -->
										<td>

											<input
															type="hidden"
															name="lines[<?= $index; ?>][total_cost]"
															value="<?= html_escape((float) $line->total_cost); ?>">

														<input
															type="text"
															class="form-control form-control-sm rupiah-input"
															value="<?= html_escape(format_rupiah((float) $line->total_cost)); ?>"
															placeholder="Rp 0"
															inputmode="numeric">

													</td>

													<?php
														if (in_array($user['role_id'], array('1', '2'))):
													?>
                                                        <?php if($request->status_name == 'OPEN' || $request->status_name == 'IN PROGRESS'): ?>
															<!-- ACTION -->
															<td class="text-center">
                                                            <input
                                                                type="hidden"
                                                                name="lines[<?= $index; ?>][id]"
                                                                value="<?= $line->id; ?>">


                                                    <?php if($request->status_name == 'OPEN'): ?>
                                                        <button
                                                            type="button"
                                                            class="btn btn-sm btn-danger btnRemoveLine">

                                                            <i class="fas fa-trash"></i>

                                                        </button>
                                                    <?php endif; ?>

                                                    <?php if((int) $line->is_testing === 0 && $request->status_name == 'IN PROGRESS'): ?>
                                                        <a
                                                            href="<?= base_url('requests/testing_lines/' . $line->id); ?>"
                                                            class="btn btn-sm text-white"
                                                            style="background-color: #9333ea;"
                                                            title="Start Testing">

                                                            <i class="fas fa-flask"></i>

                                                        </a>
                                                    <?php endif; ?>

												</td>
											<?php endif; ?>
										<?php endif; ?>

									</tr>

								<?php endforeach; ?>

							<?php endif; ?>

							</tbody>

						</table>

					</div>


					<!-- SAVE -->
					<?php
						if (in_array($user['role_id'], array('1', '2'))):
					?>
						<?php if($request->status_name == 'OPEN'): ?>
							<div class="text-right mt-3">
								
								<button
									type="submit"
									class="btn btn-success">

									<i class="fas fa-save mr-1"></i>
									Save Lines

								</button>
								<?php if($request->status_id == 9):?>
									<?php if($cekline > 0):?>
										<a href="<?= base_url('requests/send_approval/' . $request->id); ?>"
										class="btn btn-primary btn-send-approval">
											<i class="fas fa-paper-plane mr-1"></i>
											Send Approval
										</a>
									<?php endif; ?>
								<?php endif; ?>

							</div>
						<?php endif; ?>
					<?php endif; ?>

				</form>

			</div>

		</div>
		<?php endif; ?>


    </div>

</div>


<!-- ========================================================= -->
<!-- CSS -->
<!-- ========================================================= -->
<!-- Modal Decline -->
<div class="modal fade" id="modalDecline" tabindex="-1" role="dialog" aria-labelledby="modalDeclineLabel" aria-hidden="true">

    <div class="modal-dialog" role="document">

        <form action="<?= base_url('requests/decline/' . $request->id); ?>"
              method="post"
              class="modal-content">

            <div class="modal-header bg-danger text-white">

                <h5 class="modal-title font-weight-bold" id="modalDeclineLabel">
                    <i class="fas fa-times-circle mr-1"></i>
                    Decline Request
                </h5>

                <button type="button"
                        class="close text-white"
                        data-dismiss="modal"
                        aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>

            </div>

            <div class="modal-body">

                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle mr-1"></i>
                    Please provide a reason for declining this request.
                </div>

                <div class="form-group mb-0">

                    <label for="decline_notes" class="font-weight-bold">
                        Notes <span class="text-danger">*</span>
                    </label>

                    <textarea
                        name="notes"
                        id="decline_notes"
                        class="form-control"
                        rows="4"
                        placeholder="Enter the reason for declining this request..."
                        required></textarea>

                </div>

            </div>

            <div class="modal-footer">

                <button type="button"
                        class="btn btn-secondary"
                        data-dismiss="modal">
                    Cancel
                </button>

                <button type="submit"
                        class="btn btn-danger font-weight-bold">
                    <i class="fas fa-times mr-1"></i>
                    Confirm Decline
                </button>

            </div>

        </form>

    </div>

</div>
<style>

    #requestLinesTable th {
        vertical-align: middle;
        white-space: nowrap;
    }

    #requestLinesTable td {
        vertical-align: middle;
    }

    #requestLinesTable textarea {
        resize: vertical;
    }

    .request-line .form-control {
        font-size: 14px;
    }

</style>


<!-- ========================================================= -->
<!-- JQUERY -->
<!-- ========================================================= -->

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>


<!-- ========================================================= -->
<!-- BOOTSTRAP 4 -->
<!-- ========================================================= -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>


<!-- ========================================================= -->
<!-- JAVASCRIPT -->
<!-- ========================================================= -->
<script>
$(document).on('click', '.btn-send-approval', function(e) {

    e.preventDefault();

    if ($('#requestLinesBody .new-line').length > 0) {
        Swal.fire({
            title: 'Save Lines First',
            text: 'Please save the new request line before sending this request for approval.',
            icon: 'warning',
            confirmButtonColor: '#007bff',
            confirmButtonText: 'Save Lines'
        });

        return;
    }

    var workingType = $('select[name="working_type"]').val();

    if (!workingType) {
        Swal.fire({
            title: 'Working Type Required',
            text: 'Please select a working type before sending this request for approval.',
            icon: 'warning',
            confirmButtonColor: '#007bff',
            confirmButtonText: 'Choose Working Type'
        }).then(function() {
            $('#workingType').focus();
        });

        return;
    }

    var url = $(this).attr('href');

    Swal.fire({
        title: 'Send for Approval?',
        text: 'This request will be submitted for approval. Are you sure you want to continue?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#007bff',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '<i class="fas fa-paper-plane"></i> Yes, Send Approval',
        cancelButtonText: 'Cancel',
        reverseButtons: true
    }).then(function(result) {

        if (result.isConfirmed) {

            window.location.href = url + '?working_type=' + encodeURIComponent(workingType);

        }

    });

});
</script>
<script>

$(document).ready(function () {

    function formatRupiahValue(value) {
        const numericValue = String(value).replace(/[^\d]/g, '');
        if (!numericValue) {
            return 'Rp 0';
        }

        const parsed = Number(numericValue);
        return 'Rp ' + parsed.toLocaleString('id-ID');
    }

    function bindRupiahInput($input) {
        const $hidden = $input.prev('input[type="hidden"]');

        $input.on('input', function () {
            const raw = String($(this).val()).replace(/[^\d]/g, '');
            const numeric = raw ? Number(raw) : 0;

            $hidden.val(numeric);
            $(this).val(formatRupiahValue(raw));
        });

        const hiddenValue = $hidden.val();
        const displayValue = hiddenValue !== undefined && hiddenValue !== '' ? hiddenValue : '0';
        $hidden.val(Number(displayValue) || 0);
        $input.val(formatRupiahValue(displayValue));
    }

    $('.rupiah-input').each(function () {
        bindRupiahInput($(this));
    });

    /*
    |--------------------------------------------------------------------------
    | LINE NUMBER
    |--------------------------------------------------------------------------
    */

    let lineNumber = <?= !empty($request_lines) ? count($request_lines) : 0; ?>;


    /*
    |--------------------------------------------------------------------------
    | REQUEST TYPE OPTIONS
    |--------------------------------------------------------------------------
    */

    let requestTypeOptions = `
        <option value="">
            -- Select Type --
        </option>

        <?php foreach ($request_types as $type): ?>

            <option value="<?= $type->id; ?>">
                <?= html_escape($type->name); ?>
            </option>

        <?php endforeach; ?>
    `;


    const requestItems = <?= json_encode($request_items); ?>;

    function buildRequestItemOptions(typeId, selectedId = null) {
        let options = `
            <option value="">
                -- Select Item --
            </option>
        `;

        if (!typeId) {
            return options;
        }

        requestItems.forEach(function (item) {
            if (item.request_type_id == typeId) {
                let selected = selectedId && item.id == selectedId ? ' selected' : '';
                options += `
                    <option value="${item.id}"${selected}>
                        ${item.item_name}
                    </option>
                `;
            }
        });

        return options;
    }

    let requestItemOptions = `
        <option value="">
            -- Select Item --
        </option>
    `;


    /*
    |--------------------------------------------------------------------------
    | PRIORITY OPTIONS
    |--------------------------------------------------------------------------
    */

    let priorityOptions = `
        <option value="">
            -- Select Priority --
        </option>

        <?php foreach ($priorities as $priority): ?>

            <option value="<?= $priority->id; ?>">
                <?= html_escape($priority->name); ?>
            </option>

        <?php endforeach; ?>
    `;
	/*
	|--------------------------------------------------------------------------
	| STATUS OPTIONS
	|--------------------------------------------------------------------------
	*/

	let statusOptions = `
		<option value="">
			-- Select Status --
		</option>

		<?php foreach ($status_lines as $status): ?>

			<option value="<?= $status->id; ?>">
				<?= html_escape($status->name); ?>
			</option>

		<?php endforeach; ?>
	`;

    /*
    |--------------------------------------------------------------------------
    | ADD LINE
    |--------------------------------------------------------------------------
    */

    $('#btnAddLine').on('click', function () {

        let index = lineNumber;

        lineNumber++;


        let row = `
            <tr class="request-line new-line">

                <!-- NUMBER -->
                <td class="text-center line-number">
                    ${lineNumber}
                </td>


                <!-- REQUEST TYPE -->
                <td>

                    <select
                        name="lines[${index}][request_type_id]"
                        class="form-control form-control-sm"
                        required>

                        ${requestTypeOptions}

                    </select>

                </td>

                <!-- REQUEST ITEM -->
                <td>

                    <select
                        name="lines[${index}][request_item_id]"
                        class="form-control form-control-sm"
                        required>

                        ${requestItemOptions}

                    </select>

                </td>


                <!-- PRIORITY -->
                <td>

                    <select
                        name="lines[${index}][priority_id]"
                        class="form-control form-control-sm"
                        required>

                        ${priorityOptions}

                    </select>

                </td>


                <!-- TITLE + DESCRIPTION -->
                <td>

                    <input
                        type="text"
                        name="lines[${index}][title]"
                        class="form-control form-control-sm mb-1"
                        placeholder="Request title"
                        required>


                    <textarea
                        name="lines[${index}][description]"
                        class="form-control form-control-sm"
                        rows="2"
                        placeholder="Detailed description / specification requirements"></textarea>

                </td>


                <!-- REQUIRED DATE -->
                <td>

                    <input
                        type="date"
                        name="lines[${index}][required_date]"
                        class="form-control form-control-sm">

                </td>
				<td>
					<h4 style = "background-color:yellow">OPEN</h4>
					

				</td>

                <!-- TOTAL COST -->
                <td>

                    <input
                        type="hidden"
                        name="lines[${index}][total_cost]"
                        value="0">

                    <input
                        type="text"
                        class="form-control form-control-sm rupiah-input"
                        value="Rp 0"
                        placeholder="Rp 0"
                        inputmode="numeric">

                </td>


                <!-- ACTION -->
                <td class="text-center">

                    <button
                        type="button"
                        class="btn btn-sm btn-danger btnRemoveLine">

                        <i class="fas fa-trash"></i>

                    </button>

                </td>

            </tr>
        `;


        /*
        |--------------------------------------------------------------------------
        | TAMBAHKAN KE BAWAH
        |--------------------------------------------------------------------------
        */

        $('#requestLinesBody').append(row);

        const $newRupiahInput = $('#requestLinesBody .rupiah-input').last();
        if ($newRupiahInput.length) {
            bindRupiahInput($newRupiahInput);
        }

        /*
        |--------------------------------------------------------------------------
        | REFRESH NUMBER
        |--------------------------------------------------------------------------
        */

        refreshLineNumber();

    });


    /*
    |--------------------------------------------------------------------------
    | REQUEST TYPE CHANGE
    |--------------------------------------------------------------------------
    */

    $(document).on(
        'change',
        'select[name^="lines"][name$="[request_type_id]"]',
        function () {
            let $row = $(this).closest('tr');
            let typeId = $(this).val();
            let $itemSelect = $row.find('select[name$="[request_item_id]"]');
            $itemSelect.html(buildRequestItemOptions(typeId));
        }
    );


    /*
    |--------------------------------------------------------------------------
    | REMOVE LINE
    |--------------------------------------------------------------------------
    */

    $(document).on('click', '.btnRemoveLine', function () {

    const button = $(this);
    const row = button.closest('tr');

    // Ambil ID request dari hidden input
    const requestId = row.find('input[name$="[id]"]').val();

    Swal.fire({
        title: 'Are you sure?',
        text: 'This request line will be deleted.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {

        if (!result.isConfirmed) {
            return;
        }

        // ==========================================
        // DATA SUDAH ADA DI DATABASE
        // ==========================================

        if (requestId) {

            button.prop('disabled', true);

            $.ajax({

                url: '<?= base_url("requests/delete_line"); ?>',

                type: 'POST',

                dataType: 'json',

                data: {
                    id: requestId,
                    header_id: '<?= $request->id; ?>'
                },

                beforeSend: function () {

                    Swal.fire({
                        title: 'Deleting...',
                        text: 'Please wait.',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        didOpen: function () {
                            Swal.showLoading();
                        }
                    });

                },

                success: function (response) {

                    if (response.status === true) {

                        row.remove();

                        refreshLineNumber();

                        Swal.fire({
                            icon: 'success',
                            title: 'Deleted!',
                            text: response.message,
                            timer: 1500,
                            showConfirmButton: false
                        });

                    } else {

                        button.prop('disabled', false);

                        Swal.fire({
                            icon: 'error',
                            title: 'Failed!',
                            text: response.message
                        });

                    }

                },

                error: function (xhr) {

                    console.log(xhr.responseText);

                    button.prop('disabled', false);

                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'Failed to delete request line.'
                    });

                }

            });

        }

        // ==========================================
        // DATA BARU / BELUM DISIMPAN
        // ==========================================

        else {

            row.remove();

            refreshLineNumber();

            Swal.fire({
                icon: 'success',
                title: 'Removed!',
                text: 'New request line has been removed.',
                timer: 1200,
                showConfirmButton: false
            });

        }

    });

});


    /*
    |--------------------------------------------------------------------------
    | REFRESH LINE NUMBER
    |--------------------------------------------------------------------------
    */

    function refreshLineNumber()
    {

        $('#requestLinesBody .request-line')
            .each(function (index) {

                $(this)
                    .find('.line-number')
                    .text(index + 1);

            });

    }

});

</script>
<!-- <script>
$(document).on('change', '.status-select', function() {

    var select = $(this);

    var status_id = select.val();
    var request_id = select.data('request-id');

    if (!status_id || !request_id) {
        return;
    }

    $.ajax({
        url: "<?= base_url('index.php/requests/update_status') ?>",
        type: "POST",
        dataType: "json",

        data: {
            request_id: request_id,
            status_id: status_id
        },

        beforeSend: function() {
            select.prop('disabled', true);
        },

        success: function(response) {

            if (response.status === true) {

                Swal.fire({
                    icon: 'success',
                    title: 'Status Updated',
                    text: 'The request status has been updated successfully.',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#3085d6'
                });

            } else {

                Swal.fire({
                    icon: 'error',
                    title: 'Update Failed',
                    text: response.message || 'Unable to update the request status.',
                    confirmButtonText: 'OK'
                });

            }
        },

        error: function(xhr) {

            console.log(xhr.responseText);

            Swal.fire({
                icon: 'error',
                title: 'Something Went Wrong',
                text: 'An unexpected error occurred while updating the request status. Please try again.',
                confirmButtonText: 'OK'
            });

        },

        complete: function() {
            select.prop('disabled', false);
        }
    });

});
</script> -->
