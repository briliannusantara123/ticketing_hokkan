<div class="card card-outline card-primary">
  <div class="card-header bg-white">
    <h5 class="card-title font-weight-bold mb-0"><i class="fas fa-cog text-primary mr-1"></i> System Configuration & Preferences</h5>
  </div>
  <div class="card-body">
    <form action="<?= base_url('settings/update'); ?>" method="post">
      
      <?php foreach ($settings as $st): ?>
        <div class="form-group row">
          <label class="col-sm-3 col-form-label font-weight-bold text-dark">
            <?= html_escape(ucwords(str_replace('_', ' ', $st->setting_key))); ?>
          </label>
          <div class="col-sm-9">
            <input type="text" name="settings[<?= html_escape($st->setting_key); ?>]" class="form-control" value="<?= html_escape($st->setting_value); ?>" required>
            <small class="text-muted"><?= html_escape($st->description); ?></small>
          </div>
        </div>
      <?php endforeach; ?>

      <hr>
      <div class="form-group row mb-0">
        <div class="col-sm-9 offset-sm-3">
          <button type="submit" class="btn btn-primary font-weight-bold px-4"><i class="fas fa-save mr-1"></i> Save Configuration</button>
        </div>
      </div>
    </form>
  </div>
</div>
