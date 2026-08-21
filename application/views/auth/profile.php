<div class="row">
  <div class="col-md-4">
    <div class="card card-primary card-outline">
      <div class="card-body box-profile text-center">
        <i class="fas fa-user-circle fa-5x text-primary mb-3"></i>
        <h3 class="profile-username font-weight-bold mb-1"><?= html_escape($user->full_name); ?></h3>
        <p class="text-muted mb-2">@<?= html_escape($user->username); ?></p>
        <span class="badge badge-info mb-3"><?= html_escape($user->role_name); ?></span>

        <ul class="list-group list-group-unbordered mb-3 text-left">
          <li class="list-group-item">
            <b>Department</b> <a class="float-right text-dark"><?= html_escape($user->department_name ? $user->department_name : '-'); ?></a>
          </li>
          <li class="list-group-item">
            <b>NIP</b> <a class="float-right text-dark"><?= html_escape($user->nip ? $user->nip : '-'); ?></a>
          </li>
          <li class="list-group-item">
            <b>Position</b> <a class="float-right text-dark"><?= html_escape($user->position ? $user->position : '-'); ?></a>
          </li>
          <li class="list-group-item">
            <b>Status Account</b> <span class="badge badge-success float-right"><?= strtoupper($user->status); ?></span>
          </li>
        </ul>
      </div>
    </div>
  </div>

  <div class="col-md-8">
    <div class="card">
      <div class="card-header bg-white border-bottom">
        <h5 class="card-title font-weight-bold mb-0"><i class="fas fa-user-edit mr-1"></i> Edit Profile Details</h5>
      </div>
      <div class="card-body">
        <form action="<?= base_url('auth/profile'); ?>" method="post">
          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Full Name</label>
            <div class="col-sm-9">
              <input type="text" name="full_name" class="form-control" value="<?= html_escape($user->full_name); ?>" required>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Email Address</label>
            <div class="col-sm-9">
              <input type="email" name="email" class="form-control" value="<?= html_escape($user->email); ?>" required>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Phone Number</label>
            <div class="col-sm-9">
              <input type="text" name="phone" class="form-control" value="<?= html_escape($user->phone); ?>">
            </div>
          </div>
          <hr>
          <div class="form-group row">
            <label class="col-sm-3 col-form-label">New Password</label>
            <div class="col-sm-9">
              <input type="password" name="password" class="form-control" placeholder="Leave blank if unchanged">
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Confirm Password</label>
            <div class="col-sm-9">
              <input type="password" name="confirm_password" class="form-control" placeholder="Confirm new password">
            </div>
          </div>
          <div class="form-group row mb-0">
            <div class="col-sm-9 offset-sm-3">
              <button type="submit" class="btn btn-primary font-weight-bold"><i class="fas fa-save mr-1"></i> Save Changes</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
