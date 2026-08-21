<div class="card card-outline card-primary">
  <div class="card-header bg-white">
    <h5 class="card-title font-weight-bold mb-0"><i class="fas fa-plus-circle text-primary mr-1"></i> New Request Form</h5>
  </div>
  <div class="card-body">
    <form action="<?= base_url('requests/createheader'); ?>" method="post" enctype="multipart/form-data" id="requestForm">
      
      <div class="row">
	        <div class="col-md-4">
          <div class="form-group">
            <label>Register No <span class="text-danger">*</span></label>
            <input type="text" readonly name="register_no" class="form-control" value="<?= set_value('register_no', isset($auto_register_no) ? $auto_register_no : ''); ?>" placeholder="Masukkan nomor register" required>
          </div>
        </div>

        <div class="col-md-4">
          <div class="form-group">
            <label>Department <span class="text-danger">*</span></label>
            <select name="department_id" class="form-control select2" required>
              <option value="">-- Select Department --</option>
              <?php foreach ($departments as $dept): ?>
                <option value="<?= $dept->id; ?>" <?= set_select('department_id', $dept->id); ?>><?= html_escape($dept->name); ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>

				<div class="col-md-4">
          <div class="form-group">
            <label>Cabang <span class="text-danger">*</span></label>
            <select name="cabang_id" class="form-control select2" required>
              <option value="">-- Select Cabang --</option>
              <?php foreach ($cabangs as $cabang): ?>
                <option value="<?= $cabang->id; ?>" <?= set_select('cabang_id', $cabang->id); ?>><?= html_escape($cabang->nama_cabang); ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
      </div>
			<div class="row">
        <div class="col-md-12">
          <div class="form-group">
            <label>Subject</label>
            <input type="text" name="subject" class="form-control" value="<?= set_value('title'); ?>">
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-md-12">
          <div class="form-group">
            <label>Pre-Meeting Notes</label>
            <textarea name="pre_meeting" class="form-control" rows="3" placeholder="Catatan pra-pertemuan, koordinasi awal, atau bahan diskusi..."> <?= set_value('pre_meeting'); ?></textarea>
          </div>
        </div>
      </div>
			<div class="row">
        <div class="col-md-12">
          <div class="form-group">
            <label>Detailed Description & Specification Requirements</label>
            <textarea name="description" class="form-control" rows="3" placeholder="Deskripsi rinci dari permintaan..."> <?= set_value('description'); ?></textarea>
          </div>
        </div>
      </div>



      <!-- <div class="form-group">
        <label>Upload File Attachments (Optional)</label>
        <input type="file" name="attachments[]" class="form-control-file" multiple>
        <small class="text-muted">Allowed types: PDF, JPG, PNG, DOCX, XLSX, ZIP. Max size: 10MB per file.</small>
      </div> -->
      <div class="row">
        <div class="col-md-12">
          <div class="form-group">
            <label>Assign To</label>
            <select name="assign" class="form-control select2" required>
              <option value="">-- Pilih It --</option>
              <?php foreach ($employee as $e): ?>
                
                <option value="<?= $e->id; ?>"><?= html_escape($e->full_name); ?></option>
                
              <?php endforeach; ?>
            </select>
          </div>
        </div>
      </div>
      <hr>

      <div class="d-flex justify-content-between">
        <a href="<?= base_url('requests'); ?>" class="btn btn-secondary font-weight-bold"><i class="fas fa-arrow-left mr-1"></i> Back</a>
        <button type="submit" class="btn btn-primary font-weight-bold px-4"><i class="fas fa-paper-plane mr-1"></i> Submit Request</button>
      </div>

    </form>
  </div>
</div>
