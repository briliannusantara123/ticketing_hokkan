<div class="card card-outline card-primary">
  <div class="card-header bg-white d-flex align-items-center justify-content-between">
    <h5 class="card-title font-weight-bold mb-0"><i class="fas fa-users text-primary mr-1"></i> User Accounts Management</h5>
    <button class="btn btn-primary font-weight-bold" data-toggle="modal" data-target="#modalAddUser"><i class="fas fa-user-plus mr-1"></i> Add User</button>
  </div>
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-bordered table-hover datatable w-100">
        <thead>
          <tr>
            <th>ID</th>
            <th>Full Name</th>
            <th>Username</th>
            <th>Email</th>
            <th>Role</th>
            <th>Department</th>
            <th>Status</th>
            <th class="text-center">Action</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($users as $u): ?>
            <tr>
              <td><?= $u->id; ?></td>
              <td class="font-weight-bold"><?= html_escape($u->full_name); ?></td>
              <td><?= html_escape($u->username); ?></td>
              <td><?= html_escape($u->email); ?></td>
              <td><span class="badge badge-info"><?= html_escape($u->role_name); ?></span></td>
              <td><?= html_escape($u->department_name ? $u->department_name : '-'); ?></td>
              <td><span class="badge badge-<?= $u->status === 'active' ? 'success' : 'danger'; ?>"><?= strtoupper($u->status); ?></span></td>
              <td class="text-center">
                <button class="btn btn-xs btn-warning btn-edit-user" 
                  data-id="<?= $u->id; ?>"
                  data-fullname="<?= html_escape($u->full_name); ?>"
                  data-username="<?= html_escape($u->username); ?>"
                  data-email="<?= html_escape($u->email); ?>"
                  data-phone="<?= html_escape($u->phone); ?>"
                  data-role="<?= $u->role_id; ?>"
                  data-dept="<?= $u->department_id; ?>"
                  data-status="<?= $u->status; ?>"
                  data-toggle="modal" data-target="#modalEditUser"><i class="fas fa-edit"></i> Edit</button>
                <a href="<?= base_url('users/delete/' . $u->id); ?>" class="btn btn-xs btn-danger btn-delete-user" data-username="<?= html_escape($u->full_name); ?>"><i class="fas fa-trash"></i></a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Modal Add User -->
<div class="modal fade" id="modalAddUser" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg" role="document">
    <form action="<?= base_url('users/store'); ?>" method="post" class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title font-weight-bold"><i class="fas fa-user-plus mr-1"></i> Add New User Account</h5>
        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-md-6">
            <div class="form-group">
              <label>Full Name <span class="text-danger">*</span></label>
              <input type="text" name="full_name" class="form-control" required>
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label>Username <span class="text-danger">*</span></label>
              <input type="text" name="username" class="form-control" required>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-md-6">
            <div class="form-group">
              <label>Email Address <span class="text-danger">*</span></label>
              <input type="email" name="email" class="form-control" required>
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label>Password <span class="text-danger">*</span></label>
              <input type="password" name="password" class="form-control" required minlength="6">
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-md-6">
            <div class="form-group">
              <label>Role <span class="text-danger">*</span></label>
              <select name="role_id" class="form-control select2" required>
                <?php foreach ($roles as $r): ?>
                  <option value="<?= $r->id; ?>"><?= html_escape($r->name); ?></option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label>Department</label>
              <select name="department_id" class="form-control select2">
                <option value="">-- None / External --</option>
                <?php foreach ($departments as $d): ?>
                  <option value="<?= $d->id; ?>"><?= html_escape($d->name); ?></option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-md-6">
            <div class="form-group">
              <label>NIP</label>
              <input type="text" name="nip" class="form-control">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label>Position</label>
              <input type="text" name="position" class="form-control">
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-md-6">
            <div class="form-group">
              <label>Phone Number</label>
              <input type="text" name="phone" class="form-control">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label>Status</label>
              <select name="status" class="form-control">
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
              </select>
            </div>
          </div>
        </div>
					<div class="form-group">
    <label>
        Signature
        <span class="text-danger">*</span>
    </label>

    <div
        style="
            border: 1px solid #ced4da;
            border-radius: 4px;
            background: transparent;
            position: relative;
            width: 100%;
            height: 200px;
        "
    >

        <canvas
            id="signaturePad"
            style="
                width: 100%;
                height: 100%;
                cursor: crosshair;
                touch-action: none;
                background: transparent;
                display: block;
            "
        ></canvas>

    </div>

    <input
        type="hidden"
        name="signature"
        id="signatureInput"
    >

    <button
        type="button"
        class="btn btn-sm btn-secondary mt-2"
        id="clearSignature"
    >
        <i class="fas fa-eraser"></i>
        Clear Signature
    </button>

    <small class="form-text text-muted">
        Please draw your signature in the box above.
    </small>
</div>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary font-weight-bold">Create User</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Edit User -->
<div class="modal fade" id="modalEditUser" tabindex="-1" role="dialog">

    <div class="modal-dialog modal-lg" role="document">

        <form
            id="editUserForm"
            action=""
            method="post"
            class="modal-content"
        >

            <!-- =====================================================
                 HEADER
            ====================================================== -->

            <div class="modal-header bg-warning text-white">

                <h5 class="modal-title font-weight-bold">

                    <i class="fas fa-user-edit mr-1"></i>

                    Edit User Account

                </h5>

                <button
                    type="button"
                    class="close text-white"
                    data-dismiss="modal"
                >
                    &times;
                </button>

            </div>


            <!-- =====================================================
                 BODY
            ====================================================== -->

            <div class="modal-body">

                <!-- FULL NAME & USERNAME -->

                <div class="row">

                    <div class="col-md-6">

                        <div class="form-group">

                            <label>
                                Full Name
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="text"
                                name="full_name"
                                id="edit_fullname"
                                class="form-control"
                                required
                            >

                        </div>

                    </div>


                    <div class="col-md-6">

                        <div class="form-group">

                            <label>
                                Username
                            </label>

                            <input
                                type="text"
                                id="edit_username"
                                class="form-control bg-light"
                                readonly
                            >

                        </div>

                    </div>

                </div>


                <!-- EMAIL & PASSWORD -->

                <div class="row">

                    <div class="col-md-6">

                        <div class="form-group">

                            <label>
                                Email Address
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="email"
                                name="email"
                                id="edit_email"
                                class="form-control"
                                required
                            >

                        </div>

                    </div>


                    <div class="col-md-6">

                        <div class="form-group">

                            <label>
                                New Password
                            </label>

                            <input
                                type="password"
                                name="password"
                                id="edit_password"
                                class="form-control"
                                minlength="6"
                                placeholder="Leave empty to keep current password"
                            >

                        </div>

                    </div>

                </div>


                <!-- ROLE & DEPARTMENT -->

                <div class="row">

                    <div class="col-md-6">

                        <div class="form-group">

                            <label>
                                Role
                                <span class="text-danger">*</span>
                            </label>

                            <select
                                name="role_id"
                                id="edit_role"
                                class="form-control select2"
                                required
                            >

                                <?php foreach ($roles as $r): ?>

                                    <option
                                        value="<?= $r->id; ?>"
                                    >
                                        <?= html_escape($r->name); ?>
                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>

                    </div>


                    <div class="col-md-6">

                        <div class="form-group">

                            <label>
                                Department
                            </label>

                            <select
                                name="department_id"
                                id="edit_dept"
                                class="form-control select2"
                            >

                                <option value="">
                                    -- None / External --
                                </option>

                                <?php foreach ($departments as $d): ?>

                                    <option
                                        value="<?= $d->id; ?>"
                                    >
                                        <?= html_escape($d->name); ?>
                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>

                    </div>

                </div>


                <!-- PHONE & STATUS -->

                <div class="row">

                    <div class="col-md-6">

                        <div class="form-group">

                            <label>
                                Phone
                            </label>

                            <input
                                type="text"
                                name="phone"
                                id="edit_phone"
                                class="form-control"
                            >

                        </div>

                    </div>


                    <div class="col-md-6">

                        <div class="form-group">

                            <label>
                                Status
                            </label>

                            <select
                                name="status"
                                id="edit_status"
                                class="form-control"
                            >

                                <option value="active">
                                    Active
                                </option>

                                <option value="inactive">
                                    Inactive
                                </option>

                            </select>

                        </div>

                    </div>

                </div>


                <!-- =====================================================
					SIGNATURE
				====================================================== -->

				<div class="form-group">

					<label>
						Signature
					</label>

					<div
						id="editSignatureContainer"
						style="
							position: relative;
							width: 100%;
							height: 200px;
							border: 1px solid #ced4da;
							border-radius: 5px;
							background: transparent;
							overflow: hidden;
						"
					>

						<canvas
							id="editSignaturePad"
							style="
								width: 100%;
								height: 100%;
								display: block;
								cursor: crosshair;
								touch-action: none;
								background: transparent;
							"
						></canvas>

					</div>

					<!-- SIGNATURE BARU / BASE64 -->
					<input
						type="hidden"
						name="signature"
						id="edit_signature"
					>

					<!-- HAPUS SIGNATURE LAMA -->
					<input
						type="hidden"
						name="remove_signature"
						id="remove_signature"
						value="0"
					>

					<div class="mt-2">

						<button
							type="button"
							class="btn btn-sm btn-secondary"
							id="clearEditSignature"
						>
							<i class="fas fa-eraser mr-1"></i>
							Clear
						</button>

						<button
							type="button"
							class="btn btn-sm btn-danger"
							id="removeEditSignature"
						>
							<i class="fas fa-trash mr-1"></i>
							Remove Signature
						</button>

					</div>

					<small class="form-text text-muted">
						Draw the signature using your mouse or touchscreen.
						Leave the signature unchanged if you do not want to modify it.
					</small>

				</div>

            </div>


            <!-- =====================================================
                 FOOTER
            ====================================================== -->

            <div class="modal-footer">

                <button
                    type="button"
                    class="btn btn-secondary"
                    data-dismiss="modal"
                >

                    <i class="fas fa-times mr-1"></i>

                    Cancel

                </button>


                <button
                    type="submit"
                    class="btn btn-warning font-weight-bold"
                >

                    <i class="fas fa-save mr-1"></i>

                    Update User

                </button>

            </div>

        </form>

    </div>

</div>

<!-- ========================================================= -->
<!-- JQUERY -->
<!-- ========================================================= -->

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>


<!-- ========================================================= -->
<!-- BOOTSTRAP 4 -->
<!-- ========================================================= -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
  document.addEventListener("DOMContentLoaded", function() {
    $('.btn-edit-user').on('click', function() {
      var id = $(this).data('id');
      $('#editUserForm').attr('action', '<?= base_url('users/update/'); ?>' + id);
      $('#edit_fullname').val($(this).data('fullname'));
      $('#edit_username').val($(this).data('username'));
      $('#edit_email').val($(this).data('email'));
      $('#edit_phone').val($(this).data('phone'));
      $('#edit_role').val($(this).data('role'));
      $('#edit_dept').val($(this).data('dept'));
      $('#edit_status').val($(this).data('status'));
    });

    $('.btn-delete-user').on('click', function(event) {
      event.preventDefault();
      var url = $(this).attr('href');
      var username = $(this).data('username');

      Swal.fire({
        title: 'Delete User?',
        text: 'Delete user ' + username + ' permanently?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, delete',
        cancelButtonText: 'Cancel'
      }).then((result) => {
        if (result.isConfirmed) {
          window.location.href = url;
        }
      });
    });
  });
</script>
<script>

$(document).ready(function () {

    const canvas = document.getElementById('signaturePad');
    const input = document.getElementById('signatureInput');

    if (!canvas || !input) {
        console.error('Signature canvas atau input tidak ditemukan.');
        return;
    }

    const ctx = canvas.getContext('2d');

    let drawing = false;
    let hasSignature = false;


    // =====================================================
    // RESIZE CANVAS
    // =====================================================

    function resizeCanvas() {

        const ratio = Math.max(
            window.devicePixelRatio || 1,
            1
        );

        const rect = canvas.getBoundingClientRect();

        canvas.width = rect.width * ratio;
        canvas.height = rect.height * ratio;

        ctx.setTransform(
            ratio,
            0,
            0,
            ratio,
            0,
            0
        );

        ctx.lineWidth = 2;
        ctx.lineCap = 'round';
        ctx.lineJoin = 'round';
        ctx.strokeStyle = '#000000';
    }


    // =====================================================
    // GET POSITION
    // =====================================================

    function getPosition(e) {

        const rect = canvas.getBoundingClientRect();

        let clientX;
        let clientY;

        if (e.touches && e.touches.length > 0) {

            clientX = e.touches[0].clientX;
            clientY = e.touches[0].clientY;

        } else {

            clientX = e.clientX;
            clientY = e.clientY;

        }

        return {
            x: clientX - rect.left,
            y: clientY - rect.top
        };
    }


    // =====================================================
    // START DRAWING
    // =====================================================

    function startDrawing(e) {

        e.preventDefault();

        drawing = true;
        hasSignature = true;

        const pos = getPosition(e);

        ctx.beginPath();
        ctx.moveTo(
            pos.x,
            pos.y
        );
    }


    // =====================================================
    // DRAW
    // =====================================================

    function draw(e) {

        if (!drawing) {
            return;
        }

        e.preventDefault();

        const pos = getPosition(e);

        ctx.lineTo(
            pos.x,
            pos.y
        );

        ctx.stroke();
    }


    // =====================================================
    // STOP DRAWING
    // =====================================================

    function stopDrawing(e) {

        if (!drawing) {
            return;
        }

        e.preventDefault();

        drawing = false;

        saveSignature();
    }


    // =====================================================
    // SAVE SIGNATURE TO INPUT
    // =====================================================

    function saveSignature() {

        if (!hasSignature) {

            input.value = '';

            return;
        }

        input.value = canvas.toDataURL('image/png');

        console.log(
            'Signature berhasil disimpan ke input.'
        );

        console.log(
            'Panjang Base64:',
            input.value.length
        );
    }


    // =====================================================
    // MOUSE EVENT
    // =====================================================

    canvas.addEventListener(
        'mousedown',
        startDrawing
    );

    canvas.addEventListener(
        'mousemove',
        draw
    );

    canvas.addEventListener(
        'mouseup',
        stopDrawing
    );

    canvas.addEventListener(
        'mouseleave',
        stopDrawing
    );


    // =====================================================
    // TOUCH EVENT
    // =====================================================

    canvas.addEventListener(
        'touchstart',
        startDrawing,
        {
            passive: false
        }
    );

    canvas.addEventListener(
        'touchmove',
        draw,
        {
            passive: false
        }
    );

    canvas.addEventListener(
        'touchend',
        stopDrawing,
        {
            passive: false
        }
    );


    // =====================================================
    // CLEAR SIGNATURE
    // =====================================================

    $('#clearSignature').on(
        'click',
        function () {

            ctx.clearRect(
                0,
                0,
                canvas.width,
                canvas.height
            );

            input.value = '';

            hasSignature = false;

            console.log(
                'Signature berhasil dihapus.'
            );
        }
    );


    // =====================================================
    // FORM SUBMIT
    // =====================================================

    const form = $('#modalAddUser').find('form');

    form.on('submit', function (e) {

        // Pastikan signature terakhir masuk ke input
        if (hasSignature) {
            saveSignature();
        }

        console.log(
            'Signature sebelum submit:',
            input.value
                ? 'ADA'
                : 'KOSONG'
        );

        console.log(
            'Panjang signature:',
            input.value.length
        );

        // Signature wajib
        if (!input.value) {

            e.preventDefault();

            Swal.fire({
                icon: 'warning',
                title: 'Signature Required',
                text: 'Please provide your signature.',
                confirmButtonText: 'OK'
            });

            return false;
        }

    });


    // =====================================================
    // MODAL OPEN
    // =====================================================

    $('#modalAddUser').on(
        'shown.bs.modal',
        function () {

            resizeCanvas();

        }
    );


    // =====================================================
    // WINDOW RESIZE
    // =====================================================

    $(window).on(
        'resize',
        function () {

            if (
                $('#modalAddUser').hasClass('show')
            ) {

                resizeCanvas();

            }

        }
    );


    // =====================================================
    // INITIALIZE
    // =====================================================

    resizeCanvas();

});

</script>
<script>

$(document).ready(function () {

    // =====================================================
    // ELEMENT
    // =====================================================

    const canvas = document.getElementById('editSignaturePad');
    const input = document.getElementById('edit_signature');
    const removeInput = document.getElementById('remove_signature');

    if (!canvas || !input) {
        console.error('Edit signature canvas atau input tidak ditemukan.');
        return;
    }

    const ctx = canvas.getContext('2d');

    let drawing = false;
    let hasNewSignature = false;


    // =====================================================
    // RESIZE CANVAS
    // =====================================================

    function resizeCanvas() {

        const container = document.getElementById(
            'editSignatureContainer'
        );

        if (!container) {
            return;
        }

        const rect = container.getBoundingClientRect();

        if (rect.width <= 0 || rect.height <= 0) {
            return;
        }

        const ratio = Math.max(
            window.devicePixelRatio || 1,
            1
        );

        canvas.width = Math.round(rect.width * ratio);
        canvas.height = Math.round(rect.height * ratio);

        canvas.style.width = rect.width + 'px';
        canvas.style.height = rect.height + 'px';

        ctx.setTransform(
            ratio,
            0,
            0,
            ratio,
            0,
            0
        );

        ctx.lineWidth = 2;
        ctx.lineCap = 'round';
        ctx.lineJoin = 'round';
        ctx.strokeStyle = '#000000';
        ctx.fillStyle = '#000000';
    }


    // =====================================================
    // GET POSITION
    // =====================================================

    function getPosition(e) {

        const rect = canvas.getBoundingClientRect();

        let clientX;
        let clientY;

        if (
            e.touches &&
            e.touches.length > 0
        ) {

            clientX = e.touches[0].clientX;
            clientY = e.touches[0].clientY;

        } else {

            clientX = e.clientX;
            clientY = e.clientY;
        }

        return {
            x: clientX - rect.left,
            y: clientY - rect.top
        };
    }


    // =====================================================
    // START DRAWING
    // =====================================================

    function startDrawing(e) {

        e.preventDefault();

        drawing = true;
        hasNewSignature = true;

        // User membuat signature baru,
        // jadi jangan hapus signature dari server
        removeInput.value = '0';

        const pos = getPosition(e);

        ctx.beginPath();

        ctx.moveTo(
            pos.x,
            pos.y
        );
    }


    // =====================================================
    // DRAW
    // =====================================================

    function draw(e) {

        if (!drawing) {
            return;
        }

        e.preventDefault();

        const pos = getPosition(e);

        ctx.lineTo(
            pos.x,
            pos.y
        );

        ctx.stroke();
    }


    // =====================================================
    // STOP DRAWING
    // =====================================================

    function stopDrawing(e) {

        if (!drawing) {
            return;
        }

        if (e) {
            e.preventDefault();
        }

        drawing = false;

        saveSignature();
    }


    // =====================================================
    // SAVE SIGNATURE
    // =====================================================

    function saveSignature() {

        if (!hasNewSignature) {
            return;
        }

        input.value = canvas.toDataURL(
            'image/png'
        );

        console.log(
            'Signature baru berhasil disimpan.'
        );

        console.log(
            'Panjang Base64:',
            input.value.length
        );
    }


    // =====================================================
    // MOUSE EVENT
    // =====================================================

    canvas.addEventListener(
        'mousedown',
        startDrawing
    );

    canvas.addEventListener(
        'mousemove',
        draw
    );

    canvas.addEventListener(
        'mouseup',
        stopDrawing
    );

    canvas.addEventListener(
        'mouseleave',
        stopDrawing
    );


    // =====================================================
    // TOUCH EVENT
    // =====================================================

    canvas.addEventListener(
        'touchstart',
        startDrawing,
        {
            passive: false
        }
    );

    canvas.addEventListener(
        'touchmove',
        draw,
        {
            passive: false
        }
    );

    canvas.addEventListener(
        'touchend',
        stopDrawing,
        {
            passive: false
        }
    );

    canvas.addEventListener(
        'touchcancel',
        stopDrawing,
        {
            passive: false
        }
    );


    // =====================================================
    // CLEAR SIGNATURE
    // =====================================================

    $('#clearEditSignature').on(
        'click',
        function () {

            ctx.clearRect(
                0,
                0,
                canvas.width,
                canvas.height
            );

            input.value = '';

            hasNewSignature = false;

            /*
             * Clear hanya mengosongkan canvas.
             * Tidak otomatis menghapus signature lama
             * dari database.
             */
            removeInput.value = '0';

            console.log(
                'Canvas signature dikosongkan.'
            );
        }
    );


    // =====================================================
    // REMOVE SIGNATURE LAMA
    // =====================================================

    $('#removeEditSignature').on(
        'click',
        function () {

            ctx.clearRect(
                0,
                0,
                canvas.width,
                canvas.height
            );

            input.value = '';

            hasNewSignature = false;

            /*
             * Tandai signature lama untuk dihapus
             * dari database.
             */
            removeInput.value = '1';

            console.log(
                'Signature lama ditandai untuk dihapus.'
            );
        }
    );


    // =====================================================
    // FORM SUBMIT
    // =====================================================

    $('#editUserForm').on(
        'submit',
        function () {

            /*
             * Jika user menggambar signature baru,
             * simpan Base64 terlebih dahulu.
             */
            if (hasNewSignature) {
                saveSignature();
            }

            console.log(
                '===== EDIT SIGNATURE SUBMIT ====='
            );

            console.log(
                'Signature:',
                input.value
                    ? 'ADA'
                    : 'KOSONG'
            );

            console.log(
                'Remove:',
                removeInput.value
            );
        }
    );


    // =====================================================
    // MODAL OPEN
    // =====================================================

    $('#modalEditUser').on(
        'shown.bs.modal',
        function () {

            resizeCanvas();

        }
    );


    // =====================================================
    // WINDOW RESIZE
    // =====================================================

    $(window).on(
        'resize',
        function () {

            if (
                $('#modalEditUser').hasClass('show')
            ) {

                resizeCanvas();

            }

        }
    );


    // =====================================================
    // INITIALIZE
    // =====================================================

    resizeCanvas();

});

</script>
