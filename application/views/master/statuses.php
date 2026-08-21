<div class="card card-outline card-primary">
  <div class="card-header bg-white d-flex align-items-center justify-content-between">
    <h5 class="card-title font-weight-bold mb-0"><i class="fas fa-toggle-on text-primary mr-1"></i> Workflow Statuses</h5>
    <button class="btn btn-primary font-weight-bold" data-toggle="modal" data-target="#modalAddStatus"><i class="fas fa-plus mr-1"></i> Add Status</button>
  </div>
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-bordered table-hover datatable w-100">
        <thead>
          <tr>
            <th>Code</th>
						<th>Type</th>
            <th>Status Display Name</th>
            <th>Badge Color</th>
            <th>Description</th>
            <th class="text-center">Action</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($statuses as $st): ?>
            <tr>
              <td class="font-weight-bold"><span class="badge badge-secondary"><?= html_escape($st->code); ?></span></td>
							<td class="font-weight-bold"><span class="badge badge-secondary"><?= html_escape($st->type); ?></span></td>
              <td class="font-weight-bold"><?= render_status_badge($st->name, $st->badge_color); ?></td>
              <td><code><?= html_escape($st->badge_color); ?></code></td>
              <td><?= html_escape($st->description); ?></td>
              <td class="text-center">
                <button class="btn btn-xs btn-warning btn-edit-status" data-id="<?= $st->id; ?>" data-code="<?= html_escape($st->code); ?>" data-name="<?= html_escape($st->name); ?>" data-badge="<?= html_escape($st->badge_color); ?>" data-desc="<?= html_escape($st->description); ?>" data-toggle="modal" data-target="#modalEditStatus"><i class="fas fa-edit"></i> Edit</button>
                <a href="<?= base_url('statuses/delete/' . $st->id); ?>" class="btn btn-xs btn-danger" onclick="return confirm('Delete status?');"><i class="fas fa-trash"></i></a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<div class="modal fade" id="modalAddStatus" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <form action="<?= base_url('statuses/store'); ?>" method="post" class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title font-weight-bold"><i class="fas fa-plus mr-1"></i> Add Status</h5>
        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <div class="form-group">
          <label>Status Code <span class="text-danger">*</span></label>
          <input type="text" name="code" class="form-control" placeholder="e.g. IN_PROGRESS" required>
        </div>
				<div class="form-group">
          <label>Type <span class="text-danger">*</span></label>
          <select name="type" class="form-control">
						<option value="" selected disabled>Select Type</option>
						<option value="header">Header</option>
						<option value="lines">Lines</option>
					</select>
        </div>
        <div class="form-group">
          <label>Status Display Name <span class="text-danger">*</span></label>
          <input type="text" name="name" class="form-control" placeholder="e.g. In Progress" required>
        </div>
        <div class="form-group">
          <label>Bootstrap Badge Color Class</label>
          <select name="badge_color" class="form-control">
            <option value="primary">primary (Blue)</option>
            <option value="secondary">secondary (Gray)</option>
            <option value="success">success (Green)</option>
            <option value="danger">danger (Red)</option>
            <option value="warning">warning (Yellow)</option>
            <option value="info">info (Cyan)</option>
            <option value="indigo">indigo (Dark Blue)</option>
            <option value="purple">purple (Purple)</option>
          </select>
        </div>
        <div class="form-group">
          <label>Description</label>
          <input type="text" name="description" class="form-control">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary font-weight-bold">Save Status</button>
      </div>
    </form>
  </div>
</div>

<div class="modal fade" id="modalEditStatus" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">

        <form id="editStatusForm" action="" method="post" class="modal-content">

            <div class="modal-header bg-warning text-white">
                <h5 class="modal-title font-weight-bold">
                    <i class="fas fa-edit mr-1"></i> Edit Status
                </h5>

                <button type="button"
                        class="close text-white"
                        data-dismiss="modal">
                    &times;
                </button>
            </div>

            <div class="modal-body">

                <div class="form-group">
                    <label>Status Code</label>
                    <input type="text"
                           name="code"
                           id="edit_st_code"
                           class="form-control"
                           required>
                </div>

                <div class="form-group">
                    <label>Type <span class="text-danger">*</span></label>

                    <select name="type"
                            id="edit_type"
                            class="form-control"
                            required>

                        <option value="" disabled>
                            Select Type
                        </option>

                        <option value="header">
                            Header
                        </option>

                        <option value="lines">
                            Lines
                        </option>

                    </select>
                </div>

                <div class="form-group">
                    <label>Display Name</label>

                    <input type="text"
                           name="name"
                           id="edit_st_name"
                           class="form-control"
                           required>
                </div>

                <div class="form-group">
                    <label>Badge Color Class</label>

                    <select name="badge_color"
                            id="edit_st_badge"
                            class="form-control">

                        <option value="primary">primary</option>
                        <option value="secondary">secondary</option>
                        <option value="success">success</option>
                        <option value="danger">danger</option>
                        <option value="warning">warning</option>
                        <option value="info">info</option>
                        <option value="indigo">indigo</option>
                        <option value="purple">purple</option>

                    </select>
                </div>

                <div class="form-group">
                    <label>Description</label>

                    <input type="text"
                           name="description"
                           id="edit_st_desc"
                           class="form-control">
                </div>

            </div>

            <div class="modal-footer">

                <button type="button"
                        class="btn btn-secondary"
                        data-dismiss="modal">
                    Cancel
                </button>

                <button type="submit"
                        class="btn btn-warning font-weight-bold">
                    Update Status
                </button>

            </div>

        </form>

    </div>
</div>

<script>
$(document).ready(function () {

    $(document).on('click', '.btn-edit-status', function () {

        var id = $(this).attr('data-id');
        var code = $(this).attr('data-code');
        var name = $(this).attr('data-name');
        var badge = $(this).attr('data-badge');
        var type = $(this).attr('data-type');
        var desc = $(this).attr('data-desc');

        // Set action form
        $('#editStatusForm').attr(
            'action',
            '<?= base_url('statuses/update/'); ?>' + id
        );

        // Set value
        $('#edit_st_code').val(code);
        $('#edit_st_name').val(name);
        $('#edit_st_badge').val(badge);
        $('#edit_st_desc').val(desc);

        // Set Type
        $('#edit_type').val(type);

        // Jika value tidak ditemukan
        if ($('#edit_type').val() === null) {
            $('#edit_type').val('');
        }

    });

});
</script>
