<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
  <!-- Brand Logo -->
  <a href="<?= base_url('dashboard'); ?>" class="brand-link text-center border-bottom border-secondary py-3">
    <img src="<?= base_url('assets/img/logoputih.png'); ?>" alt="logo" width="180" style="width: 200px;" onerror="this.style.display='none'">
  </a>

  <!-- Sidebar -->
  <div class="sidebar">
    <!-- Sidebar user panel -->
    <div class="user-panel mt-3 pb-3 mb-3 d-flex align-items-center border-bottom border-secondary">
      <div class="image text-white pl-2">
        <i class="fas fa-user-shield fa-2x text-warning"></i>
      </div>
      <div class="info pl-3">
        <a href="<?= base_url('auth/profile'); ?>" class="d-block text-white font-weight-bold"><?= html_escape($current_user['full_name']); ?></a>
        <span class="badge badge-light"><?= html_escape($current_user['role_name']); ?></span>
      </div>
    </div>

    <!-- Sidebar Menu -->
    <nav class="mt-2">
      <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
        
        <!-- Dashboard -->
        <li class="nav-item">
          <a href="<?= base_url('dashboard'); ?>" class="nav-link <?= $active_menu === 'dashboard' ? 'active' : ''; ?>">
            <i class="nav-icon fas fa-tachometer-alt"></i>
            <p>Dashboard</p>
          </a>
        </li>

        <!-- Request Section Header -->
        <li class="nav-header text-muted font-weight-bold">REQUEST MANAGEMENT</li>

        <!-- Create Request (Requestor, Manager, Admin IT) -->
        <?php if (in_array($current_user['role_name'], array('Admin IT', 'Requestor', 'Manager'))): ?>
        <li class="nav-item">
          <a href="<?= base_url('requests/create'); ?>" class="nav-link <?= $active_menu === 'requests_create' ? 'active' : ''; ?>">
            <i class="nav-icon fas fa-plus-circle text-success"></i>
            <p>New Request</p>
          </a>
        </li>
        <?php endif; ?>

        <!-- Requests List -->
        <li class="nav-item">
          <a href="<?= base_url('requests'); ?>" class="nav-link <?= $active_menu === 'requests' ? 'active' : ''; ?>">
            <i class="nav-icon fas fa-list-alt text-info"></i>
            <p>All Requests</p>
          </a>
        </li>

        <!-- Approvals Queue (Manager, Director, Admin IT) -->
        <?php if (in_array($current_user['role_name'], array('Admin IT', 'Manager', 'Director'))): ?>
        <li class="nav-item">
          <a href="<?= base_url('approvals'); ?>" class="nav-link <?= $active_menu === 'approvals' ? 'active' : ''; ?>">
            <i class="nav-icon fas fa-check-double text-warning"></i>
            <p>Request History</p>
          </a>
        </li>
        <?php endif; ?>

        <!-- Work Execution (IT Staff, Vendor, Admin IT) -->
        <?php if (in_array($current_user['role_name'], array('Admin IT', 'IT Staff', 'Vendor'))): ?>
        <!-- <li class="nav-item">
          <a href="<?= base_url('results'); ?>" class="nav-link <?= $active_menu === 'results' ? 'active' : ''; ?>">
            <i class="nav-icon fas fa-tools text-primary"></i>
            <p>Work Results</p>
          </a>
        </li> -->
        <?php endif; ?>

        <!-- User Testing (UAT) -->
				<?php $user = $this->session->userdata('user'); 
				if( $user['role_name'] !== 'GA' && $user['role_name'] !== 'VP' ):
				?>
        <li class="nav-item">
          <a href="<?= base_url('testing'); ?>" class="nav-link <?= $active_menu === 'testing' ? 'active' : ''; ?>">
            <i class="nav-icon fas fa-flask text-purple"></i>
            <p>User Testing (UAT)</p>
          </a>
        </li>
				<?php endif; ?>
        <!-- Master Data Header (Admin IT only) -->
        <?php if ($current_user['role_name'] === 'Admin IT'): ?>
        <li class="nav-header text-muted font-weight-bold">MASTER DATA</li>

        <li class="nav-item">
          <a href="<?= base_url('users'); ?>" class="nav-link <?= $active_menu === 'users' ? 'active' : ''; ?>">
            <i class="nav-icon fas fa-users text-light"></i>
            <p>Users</p>
          </a>
        </li>

        <li class="nav-item">
          <a href="<?= base_url('roles'); ?>" class="nav-link <?= $active_menu === 'roles' ? 'active' : ''; ?>">
            <i class="nav-icon fas fa-user-tag text-light"></i>
            <p>Roles</p>
          </a>
        </li>

        <li class="nav-item">
          <a href="<?= base_url('departments'); ?>" class="nav-link <?= $active_menu === 'departments' ? 'active' : ''; ?>">
            <i class="nav-icon fas fa-building text-light"></i>
            <p>Departments</p>
          </a>
        </li>

				<li class="nav-item">
          <a href="<?= base_url('cabangs'); ?>" class="nav-link <?= $active_menu === 'cabangs' ? 'active' : ''; ?>">
            <i class="nav-icon fas fa-city text-light"></i>
            <p>Cabangs</p>
          </a>
        </li>

        <li class="nav-item">
          <a href="<?= base_url('employees'); ?>" class="nav-link <?= $active_menu === 'employees' ? 'active' : ''; ?>">
            <i class="nav-icon fas fa-id-card text-light"></i>
            <p>Employees</p>
          </a>
        </li>

        <li class="nav-item">
          <a href="<?= base_url('request_types'); ?>" class="nav-link <?= $active_menu === 'request_types' ? 'active' : ''; ?>">
            <i class="nav-icon fas fa-tags text-light"></i>
            <p>Request Types</p>
          </a>
        </li>

        <li class="nav-item">
          <a href="<?= base_url('request_items'); ?>" class="nav-link <?= $active_menu === 'request_items' ? 'active' : ''; ?>">
            <i class="nav-icon fas fa-sitemap text-light"></i>
            <p>Request Items</p>
          </a>
        </li>

        <li class="nav-item">
          <a href="<?= base_url('priorities'); ?>" class="nav-link <?= $active_menu === 'priorities' ? 'active' : ''; ?>">
            <i class="nav-icon fas fa-exclamation-triangle text-light"></i>
            <p>Priorities & SLA</p>
          </a>
        </li>

        <li class="nav-item">
          <a href="<?= base_url('vendors'); ?>" class="nav-link <?= $active_menu === 'vendors' ? 'active' : ''; ?>">
            <i class="nav-icon fas fa-store text-light"></i>
            <p>Vendors</p>
          </a>
        </li>

        <!-- <li class="nav-item">
          <a href="<?= base_url('statuses'); ?>" class="nav-link <?= $active_menu === 'statuses' ? 'active' : ''; ?>">
            <i class="nav-icon fas fa-toggle-on text-light"></i>
            <p>Statuses</p>
          </a>
        </li> -->

        <li class="nav-header text-muted font-weight-bold">SYSTEM</li>

        <li class="nav-item">
          <a href="<?= base_url('logs'); ?>" class="nav-link <?= $active_menu === 'logs' ? 'active' : ''; ?>">
            <i class="nav-icon fas fa-history text-light"></i>
            <p>Audit Trail Logs</p>
          </a>
        </li>

        <li class="nav-item">
          <a href="<?= base_url('settings'); ?>" class="nav-link <?= $active_menu === 'settings' ? 'active' : ''; ?>">
            <i class="nav-icon fas fa-cog text-light"></i>
            <p>Settings</p>
          </a>
        </li>
        <?php endif; ?>

        <li class="nav-item mt-3">
          <a href="<?= base_url('auth/logout'); ?>" class="nav-link text-danger">
            <i class="nav-icon fas fa-sign-out-alt"></i>
            <p>Logout</p>
          </a>
        </li>

      </ul>
    </nav>
  </div>
</aside>
