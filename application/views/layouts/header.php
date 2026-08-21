<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= html_escape($page_title); ?> - <?= html_escape($app_name); ?></title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <!-- DataTables BS4 -->
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap4.min.css">
  <!-- Select2 -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@ttskch/select2-bootstrap4-theme@1.5.2/dist/select2-bootstrap4.min.css">
  <!-- SweetAlert2 -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
  <!-- AdminLTE Theme style -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">

  <style>
    .brand-link { background-color: #1e293b !important; }
    .main-sidebar { background-color: #0f172a !important; }
    .nav-sidebar .nav-link.active { background-color: #2563eb !important; color: #fff !important; }
    .badge { font-weight: 500; font-size: 85%; }
    .table th { background-color: #f8fafc; font-weight: 600; color: #334155; }
    .card { border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
    .small-box { border-radius: 8px; }
  </style>
	<link rel="icon" type="image/png" href="<?= base_url('assets/img/logohokkantop.png'); ?>">
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light border-bottom-0 shadow-sm">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="<?= base_url('dashboard'); ?>" class="nav-link font-weight-bold text-dark"><i class="fas fa-ticket-alt text-primary mr-1"></i> <?= html_escape($app_name); ?></a>
      </li>
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
      <!-- User Profile Dropdown -->
      <li class="nav-item dropdown user-menu">
        <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">
          <i class="fas fa-user-circle fa-lg text-primary mr-1"></i>
          <span class="d-none d-md-inline font-weight-bold text-dark"><?= html_escape($current_user['full_name']); ?></span>
          <span class="badge badge-info ml-1"><?= html_escape($current_user['role_name']); ?></span>
        </a>
        <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-right shadow">
          <!-- User header -->
          <li class="user-header bg-primary text-white text-center p-3">
            <i class="fas fa-user-circle fa-4x mb-2"></i>
            <p class="font-weight-bold mb-0">
              <?= html_escape($current_user['full_name']); ?>
            </p>
            <small><?= html_escape($current_user['role_name']); ?> - <?= html_escape($current_user['department_name'] ? $current_user['department_name'] : 'System'); ?></small>
          </li>
          <!-- Menu Footer-->
          <li class="user-footer d-flex justify-content-between p-3 bg-light">
            <a href="<?= base_url('auth/profile'); ?>" class="btn btn-default btn-flat"><i class="fas fa-id-badge mr-1"></i> Profile</a>
            <a href="<?= base_url('auth/logout'); ?>" class="btn btn-danger btn-flat"><i class="fas fa-sign-out-alt mr-1"></i> Logout</a>
          </li>
        </ul>
      </li>
    </ul>
  </nav>
  <!-- /.navbar -->
