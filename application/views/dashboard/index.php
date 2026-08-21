<!-- Info boxes -->
<div class="row">
  <div class="col-12 col-sm-6 col-md-3">
    <div class="small-box bg-info elevation-1">
      <div class="inner">
        <h3><?= $counts['total']; ?></h3>
        <p class="font-weight-bold mb-0">Total Requests</p>
      </div>
      <div class="icon">
        <i class="fas fa-ticket-alt"></i>
      </div>
      <a href="<?= base_url('requests'); ?>" class="small-box-footer">View All <i class="fas fa-arrow-circle-right"></i></a>
    </div>
  </div>

  <div class="col-12 col-sm-6 col-md-3">
    <div class="small-box bg-warning elevation-1">
      <div class="inner">
        <h3><?= $counts['pending']; ?></h3>
        <p class="font-weight-bold mb-0">Pending Approval</p>
      </div>
      <div class="icon">
        <i class="fas fa-clock"></i>
      </div>
      <a href="<?= base_url('approvals'); ?>" class="small-box-footer">Review Queue <i class="fas fa-arrow-circle-right"></i></a>
    </div>
  </div>

  <div class="col-12 col-sm-6 col-md-3">
    <div class="small-box bg-primary elevation-1">
      <div class="inner">
        <h3><?= $counts['in_progress']; ?></h3>
        <p class="font-weight-bold mb-0">In Progress</p>
      </div>
      <div class="icon">
        <i class="fas fa-tools"></i>
      </div>
      <a href="<?= base_url('requests?status_id=4'); ?>" class="small-box-footer">Check Active <i class="fas fa-arrow-circle-right"></i></a>
    </div>
  </div>

  <div class="col-12 col-sm-6 col-md-3">
    <div class="small-box bg-success elevation-1">
      <div class="inner">
        <h3><?= $counts['completed']; ?></h3>
        <p class="font-weight-bold mb-0">Completed</p>
      </div>
      <div class="icon">
        <i class="fas fa-check-circle"></i>
      </div>
      <a href="<?= base_url('requests?status_id=7'); ?>" class="small-box-footer">Archive <i class="fas fa-arrow-circle-right"></i></a>
    </div>
  </div>
</div>
<!-- /.row -->

<!-- Charts & Tables Section -->
<div class="row">
  <!-- Chart 1: Requests by Type -->
  <div class="col-md-6">
    <div class="card card-outline card-primary">
      <div class="card-header bg-white">
        <h5 class="card-title font-weight-bold mb-0"><i class="fas fa-chart-pie mr-1 text-primary"></i> Requests by Type</h5>
      </div>
      <div class="card-body">
        <canvas id="chartType" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
      </div>
    </div>
  </div>

  <!-- Chart 2: Requests by Status -->
  <div class="col-md-6">
    <div class="card card-outline card-info">
      <div class="card-header bg-white">
        <h5 class="card-title font-weight-bold mb-0"><i class="fas fa-chart-bar mr-1 text-info"></i> Status Distribution</h5>
      </div>
      <div class="card-body">
        <canvas id="chartStatus" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <!-- Recent Requests Table -->
  <div class="col-md-8">
    <div class="card">
      <div class="card-header bg-white d-flex align-items-center justify-content-between">
        <h5 class="card-title font-weight-bold mb-0"><i class="fas fa-history mr-1 text-success"></i> Recent IT Requests</h5>
        <a href="<?= base_url('requests'); ?>" class="btn btn-sm btn-primary font-weight-bold"><i class="fas fa-list mr-1"></i> View All</a>
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-striped table-hover mb-0">
            <thead>
              <tr>
                <th>Request No</th>
                <th>Title</th>
                <th>Requestor</th>
                <th>Priority</th>
                <th>Status</th>
                <th>Date</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($recent_requests)): ?>
                <tr><td colspan="6" class="text-center py-3 text-muted">No requests submitted yet.</td></tr>
              <?php else: ?>
                <?php foreach ($recent_requests as $req): ?>
                  <tr>
                    <td><a href="<?= base_url('requests/view/' . $req->id); ?>" class="font-weight-bold text-primary"><?= $req->register_no; ?></a></td>
                    <td><?= html_escape($req->subject); ?></td>
                    <td><?= html_escape($req->requestor_name); ?></td>
                    <td><?= render_priority_badge($req->priority_name, $req->priority_level); ?></td>
                    <td><?= render_status_badge($req->status_name, $req->badge_color); ?></td>
                    <td><?= format_date($req->created_at); ?></td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- Activity Log / Audit Stream -->
  <div class="col-md-4">
    <div class="card">
      <div class="card-header bg-white">
        <h5 class="card-title font-weight-bold mb-0"><i class="fas fa-stream mr-1 text-warning"></i> Audit Trail Activity</h5>
      </div>
      <div class="card-body p-3">
        <div class="timeline timeline-inverse">
          <?php foreach ($recent_activities as $act): ?>
            <div>
              <i class="fas fa-info bg-primary"></i>
              <div class="timeline-item">
                <span class="time"><i class="far fa-clock"></i> <?= date('H:i', strtotime($act->created_at)); ?></span>
                <h3 class="timeline-header font-weight-bold text-sm"><?= html_escape($act->action); ?></h3>
                <div class="timeline-body text-xs text-muted">
                  <?= html_escape($act->description); ?>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script>
  document.addEventListener("DOMContentLoaded", function() {
    // Chart 1: Types
    var typeLabels = [<?php foreach($chart_type as $ct) echo "'" . addslashes($ct->label) . "',"; ?>];
    var typeValues = [<?php foreach($chart_type as $ct) echo $ct->value . ","; ?>];

    new Chart(document.getElementById('chartType'), {
      type: 'doughnut',
      data: {
        labels: typeLabels,
        datasets: [{
          data: typeValues,
          backgroundColor: ['#2563eb', '#38bdf8', '#a855f7', '#f59e0b']
        }]
      },
      options: { responsive: true, maintainAspectRatio: false }
    });

    // Chart 2: Statuses
    var statusLabels = [<?php foreach($chart_status as $cs) echo "'" . addslashes($cs->label) . "',"; ?>];
    var statusValues = [<?php foreach($chart_status as $cs) echo $cs->value . ","; ?>];

    new Chart(document.getElementById('chartStatus'), {
      type: 'bar',
      data: {
        labels: statusLabels,
        datasets: [{
          label: 'Number of Requests',
          data: statusValues,
          backgroundColor: '#0284c7'
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
      }
    });
  });
</script>
