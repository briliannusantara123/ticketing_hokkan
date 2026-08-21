<div class="card card-outline card-primary">
  <div class="card-header bg-white d-flex align-items-center justify-content-between">
    <h5 class="card-title font-weight-bold mb-0"><i class="fas fa-store text-primary mr-1"></i> External Vendors & Contractors</h5>
    <button class="btn btn-primary font-weight-bold" data-toggle="modal" data-target="#modalAddVendor"><i class="fas fa-plus mr-1"></i> Add Vendor</button>
  </div>
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-bordered table-hover datatable w-100">
        <thead>
          <tr>
            <th>Company Name</th>
            <th>Contact Person</th>
            <th>Phone</th>
            <th>Email</th>
            <th>Address</th>
            <th>Status</th>
            <th class="text-center">Action</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($vendors as $v): ?>
            <tr>
              <td class="font-weight-bold"><?= html_escape($v->company_name); ?></td>
              <td><?= html_escape($v->contact_person); ?></td>
              <td><?= html_escape($v->phone); ?></td>
              <td><?= html_escape($v->email); ?></td>
              <td><?= html_escape($v->address); ?></td>
              <td><span class="badge badge-<?= $v->status === 'active' ? 'success' : 'danger'; ?>"><?= strtoupper($v->status); ?></span></td>
              <td class="text-center">
                <button class="btn btn-xs btn-warning btn-edit-vendor" data-id="<?= $v->id; ?>" data-company="<?= html_escape($v->company_name); ?>" data-contact="<?= html_escape($v->contact_person); ?>" data-phone="<?= html_escape($v->phone); ?>" data-email="<?= html_escape($v->email); ?>" data-address="<?= html_escape($v->address); ?>" data-status="<?= $v->status; ?>" data-toggle="modal" data-target="#modalEditVendor"><i class="fas fa-edit"></i> Edit</button>
                <a href="<?= base_url('vendors/delete/' . $v->id); ?>" class="btn btn-xs btn-danger" onclick="return confirm('Delete vendor?');"><i class="fas fa-trash"></i></a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<div class="modal fade" id="modalAddVendor" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg" role="document">
    <form action="<?= base_url('vendors/store'); ?>" method="post" class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title font-weight-bold"><i class="fas fa-plus mr-1"></i> Add New Vendor</h5>
        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-md-6">
            <div class="form-group">
              <label>Company Name <span class="text-danger">*</span></label>
              <input type="text" name="company_name" class="form-control" required>
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label>Contact Person <span class="text-danger">*</span></label>
              <input type="text" name="contact_person" class="form-control" required>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-md-6">
            <div class="form-group">
              <label>Phone <span class="text-danger">*</span></label>
              <input type="text" name="phone" class="form-control" required>
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label>Email Address <span class="text-danger">*</span></label>
              <input type="email" name="email" class="form-control" required>
            </div>
          </div>
        </div>

        <div class="form-group">
          <label>Office Address</label>
          <textarea name="address" class="form-control" rows="3"></textarea>
        </div>

        <div class="form-group">
          <label>Status</label>
          <select name="status" class="form-control">
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
          </select>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary font-weight-bold">Save Vendor</button>
      </div>
    </form>
  </div>
</div>

<div class="modal fade" id="modalEditVendor" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg" role="document">
    <form id="editVendorForm" action="" method="post" class="modal-content">
      <div class="modal-header bg-warning text-white">
        <h5 class="modal-title font-weight-bold"><i class="fas fa-edit mr-1"></i> Edit Vendor</h5>
        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-md-6">
            <div class="form-group">
              <label>Company Name</label>
              <input type="text" name="company_name" id="edit_ven_company" class="form-control" required>
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label>Contact Person</label>
              <input type="text" name="contact_person" id="edit_ven_contact" class="form-control" required>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-md-6">
            <div class="form-group">
              <label>Phone</label>
              <input type="text" name="phone" id="edit_ven_phone" class="form-control" required>
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label>Email Address</label>
              <input type="email" name="email" id="edit_ven_email" class="form-control" required>
            </div>
          </div>
        </div>

        <div class="form-group">
          <label>Office Address</label>
          <textarea name="address" id="edit_ven_address" class="form-control" rows="3"></textarea>
        </div>

        <div class="form-group">
          <label>Status</label>
          <select name="status" id="edit_ven_status" class="form-control">
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
          </select>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-warning font-weight-bold">Update Vendor</button>
      </div>
    </form>
  </div>
</div>

<script>
  document.addEventListener("DOMContentLoaded", function() {
    $('.btn-edit-vendor').on('click', function() {
      var id = $(this).data('id');
      $('#editVendorForm').attr('action', '<?= base_url('vendors/update/'); ?>' + id);
      $('#edit_ven_company').val($(this).data('company'));
      $('#edit_ven_contact').val($(this).data('contact'));
      $('#edit_ven_phone').val($(this).data('phone'));
      $('#edit_ven_email').val($(this).data('email'));
      $('#edit_ven_address').val($(this).data('address'));
      $('#edit_ven_status').val($(this).data('status'));
    });
  });
</script>
