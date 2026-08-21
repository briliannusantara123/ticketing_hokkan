<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
  <title>Hokkan Ticket Login</title>

  <!-- General CSS Files -->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
  <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.2/css/all.css" integrity="sha384-fnmOCqbTlWIlj8LyTjo7mOUStjsKC4pOpQbqyi7RrhN7udi9RwhKkMHpvLbHG9Sr" crossorigin="anonymous">

  <style>
    body {
      min-height: 100vh;
      margin: 0;
      background: #000;
      overflow-x: hidden;
      color: #fff;
    }
    .youtube-bg {
      position: absolute;
      top: 50%;
      left: 50%;
      width: 100vw;
      height: 56.25vw;
      min-width: 177.77vh;
      min-height: 100vh;
      transform: translate(-50%, -50%);
      z-index: 0;
      pointer-events: none;
    }
    .overlay-gradient-bottom {
      position: absolute;
      inset: 0;
      background: rgba(0,0,0,.35);
      z-index: 1;
    }
    .login-panel {
      min-height: 100vh;
      background: #fff;
      z-index: 2;
    }
    .login-panel .form-control {
      border-radius: .375rem;
      box-shadow: none;
    }
    .login-panel .btn-primary {
      background-color: #3c5dde;
      border-color: #3c5dde;
    }
    .login-panel .btn-primary:hover {
      background-color: #2d48b7;
      border-color: #2d48b7;
    }
    .login-panel h5,
    .login-panel p,
    .login-panel small {
      color: #1f2433;
    }
    .login-panel .text-dark {
      color: #1f2433 !important;
    }
    .login-panel .invalid-feedback {
      display: block;
    }
  </style>
	<link rel="icon" type="image/png" href="<?= base_url('assets/img/logohokkantop.png'); ?>">
</head>
<body>
  <div id="app">
    <section class="section">
      <div class="d-flex flex-wrap align-items-stretch">
        <div class="col-lg-4 col-md-6 col-12 order-lg-1 min-vh-100 order-2 login-panel">
          <div class="p-4 m-3">
            <div style="margin-bottom: 150px;"></div>
            <div class="mb-4">
              <img src="<?= base_url('assets/img/logohokkan.png'); ?>" alt="logo" width="180" style="width: 300px;" onerror="this.style.display='none'">
            </div>
            <h5 class="text-dark font-weight-normal">Welcome to <span class="font-weight-bold">Hokkan Ticket App</span></h5>

            <?php if (validation_errors()): ?>
              <div class="alert alert-danger py-2 text-sm mb-3">
                <?= validation_errors(); ?>
              </div>
            <?php endif; ?>

            <form method="post" action="<?= base_url('auth'); ?>" novalidate>
              <div class="form-group">
                <label for="username" class="text-dark">Username</label>
                <input id="username" type="text" class="form-control" name="username" tabindex="1" required autofocus>
                <div class="invalid-feedback">
                  Please fill in your username
                </div>
              </div>

              <div class="form-group">
                <label for="password" class="text-dark">Password</label>
                <input id="password" type="password" class="form-control" name="password" tabindex="2" required>
                <div class="invalid-feedback">
                  Please fill in your password
                </div>
              </div>

              <div class="form-group text-right">
                <button type="submit" class="btn btn-primary btn-lg btn-icon icon-right" tabindex="4">
                  Login
                </button>
              </div>
            </form>

            <div class="text-center mt-5 text-small text-dark">
              Ticket App Version 1.0
            </div>
          </div>
        </div>

        <div class="col-lg-8 col-12 order-lg-2 order-1 min-vh-100 position-relative overflow-hidden">
          <iframe
            class="youtube-bg"
            src="https://www.youtube.com/embed/Q1v75r3pr7c?autoplay=1&mute=1&loop=1&playlist=Q1v75r3pr7c&controls=0&rel=0&modestbranding=1"
            frameborder="0"
            allow="autoplay; encrypted-media"
            allowfullscreen>
          </iframe>

          <div class="overlay-gradient-bottom"></div>

          <div class="absolute-bottom-left index-2 position-relative" style="z-index:2;">
            <div class="text-light p-5 pb-2">
              <div class="mb-5 pb-3">
                <?php
                date_default_timezone_set('Asia/Jakarta');
                $hour = date('H');

                if ($hour < 12) {
                  echo "<h1>Good Morning</h1>";
                } elseif ($hour < 18) {
                  echo "<h1>Good Afternoon</h1>";
                } else {
                  echo "<h1>Good Night</h1>";
                }
                ?>
                <h5 class="font-weight-normal text-muted-transparent">
                  Jakarta, Indonesia
                </h5>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>

  <!-- General JS Scripts -->
  <script src="https://code.jquery.com/jquery-3.3.1.min.js" integrity="sha256-FgpCb/KJQlLNfOu91ta32o/NMZxltwRo8QtmkMRdAu8=" crossorigin="anonymous"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.nicescroll/3.7.6/jquery.nicescroll.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.24.0/moment.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <script>
    <?php if ($this->session->flashdata('swal_alert')): ?>
      <?php $alert = $this->session->flashdata('swal_alert'); ?>
      Swal.fire({
        icon: '<?= $alert['type']; ?>',
        title: '<?= html_escape($alert['title']); ?>',
        text: '<?= html_escape($alert['message']); ?>'
      });
    <?php endif; ?>
  </script>
</body>
</html>
