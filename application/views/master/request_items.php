<div class="card card-outline card-primary">
  <div class="card-header bg-white d-flex align-items-center justify-content-between">
    <h5 class="card-title font-weight-bold mb-0"><i class="fas fa-sitemap text-primary mr-1"></i> Request Catalog Items</h5>
    <button class="btn btn-primary font-weight-bold" data-toggle="modal" data-target="#modalAddItem"><i class="fas fa-plus mr-1"></i> Add Catalog Item</button>
  </div>
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-bordered table-hover datatable w-100">
        <thead>
          <tr>
            <th>Item Code</th>
            <th>Item Name</th>
            <th>Category Type</th>
            <th>Description</th>
            <th class="text-center">Action</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($items as $item): ?>
            <tr>
              <td class="font-weight-bold"><span class="badge badge-secondary"><?= html_escape($item->item_code); ?></span></td>
              <td class="font-weight-bold"><?= html_escape($item->item_name); ?></td>
              <td><span class="badge badge-info"><?= html_escape($item->request_type_name); ?></span></td>
              <td><?= html_escape($item->description); ?></td>
              <td class="text-center">
                <button class="btn btn-xs btn-warning btn-edit-item" data-id="<?= $item->id; ?>" data-type="<?= $item->request_type_id; ?>" data-code="<?= html_escape($item->item_code); ?>" data-name="<?= html_escape($item->item_name); ?>" data-desc="<?= html_escape($item->description); ?>" data-toggle="modal" data-target="#modalEditItem"><i class="fas fa-edit"></i> Edit</button>
                <a href="<?= base_url('request_items/delete/' . $item->id); ?>" class="btn btn-xs btn-danger" onclick="return confirm('Delete this request item?');"><i class="fas fa-trash"></i></a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<div class="modal fade" id="modalAddItem" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <form action="<?= base_url('request_items/store'); ?>" method="post" class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title font-weight-bold"><i class="fas fa-plus mr-1"></i> Add Catalog Item</h5>
        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <div class="form-group">
          <label>Category Type <span class="text-danger">*</span></label>
          <select name="request_type_id" class="form-control select2" required>
            <?php foreach ($types as $t): ?>
              <option value="<?= $t->id; ?>"><?= html_escape($t->name); ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label>Item Code <span class="text-danger">*</span></label>
          <input type="text" name="item_code" class="form-control" placeholder="e.g. HW-001" required>
        </div>
        <div class="form-group">
          <label>Item Name <span class="text-danger">*</span></label>
          <input type="text" name="item_name" class="form-control" placeholder="e.g. Laptop Procurement" required>
        </div>
        <div class="form-group">
          <label>Description</label>
          <input type="text" name="description" class="form-control">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary font-weight-bold">Save Item</button>
      </div>
    </form>
  </div>
</div>

<div class="modal fade" id="modalEditItem" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <form id="editItemForm" action="" method="post" class="modal-content">
      <div class="modal-header bg-warning text-white">
        <h5 class="modal-title font-weight-bold"><i class="fas fa-edit mr-1"></i> Edit Catalog Item</h5>
        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <div class="form-group">
          <label>Category Type</label>
          <select name="request_type_id" id="edit_item_type" class="form-control">
            <?php foreach ($types as $t): ?>
              <option value="<?= $t->id; ?>"><?= html_escape($t->name); ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label>Item Code</label>
          <input type="text" name="item_code" id="edit_item_code" class="form-control" required>
        </div>
        <div class="form-group">
          <label>Item Name</label>
          <input type="text" name="item_name" id="edit_item_name" class="form-control" required>
        </div>
        <div class="form-group">
          <label>Description</label>
          <input type="text" name="description" id="edit_item_desc" class="form-control">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-warning font-weight-bold">Update Item</button>
      </div>
    </form>
  </div>
</div>

<script>
  document.addEventListener("DOMContentLoaded", function() {
    $('.btn-edit-item').on('click', function() {
      var id = $(this).data('id');
      $('#editItemForm').attr('action', '<?= base_url('request_items/update/'); ?>' + id);
      $('#edit_item_type').val($(this).data('type'));
      $('#edit_item_code').val($(this).data('code'));
      $('#edit_item_name').val($(this).data('name'));
      $('#edit_item_desc').val($(this).data('desc'));
    });
  });
</script>
