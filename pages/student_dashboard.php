<?php
session_start();
include __DIR__ . '/../includes/db_connect.php';
include __DIR__ . '/../includes/header.php';

// normalize session user into $ME
$ME = [
    'id' => $_SESSION['user_id'] ?? $_SESSION['user']['id'] ?? null,
    'fullname' => $_SESSION['fullname'] ?? $_SESSION['user']['fullname'] ?? '',
    'role' => $_SESSION['role'] ?? $_SESSION['user']['role'] ?? null
];

if (!$ME['id'] || $ME['role'] !== 'student') {
    header("Location: ../login.php");
    exit;
}

// Metrics
$user_id = intval($ME['id']);

// total jobs available
$total_jobs = $conn->query("SELECT COUNT(*) AS c FROM jobs")->fetch_assoc()['c'] ?? 0;

// jobs applied
$stmt = $conn->prepare("SELECT COUNT(*) AS c FROM applications WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$total_applied = $stmt->get_result()->fetch_assoc()['c'] ?? 0;
$stmt->close();

// shortlisted / interview / accepted counts for this student
$stmt = $conn->prepare("SELECT 
    SUM(status = 'Pending') AS pending_count,
    SUM(status = 'Shortlisted') AS shortlisted_count,
    SUM(status = 'Interview') AS interview_count,
    SUM(status = 'Accepted') AS accepted_count,
    SUM(status = 'Rejected') AS rejected_count
  FROM applications WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$status_counts = $stmt->get_result()->fetch_assoc();
$stmt->close();

// recent jobs (limit 6)
$jobs_res = $conn->query("SELECT j.id, j.title, j.location, j.type, j.created_at, u.fullname AS employer
                          FROM jobs j JOIN users u ON j.employer_id = u.id
                          ORDER BY j.created_at DESC LIMIT 6");

// recent applications
$stmt = $conn->prepare("
    SELECT a.id, j.title, j.location, a.status, a.applied_at
    FROM applications a JOIN jobs j ON a.job_id = j.id
    WHERE a.user_id = ? ORDER BY a.applied_at DESC LIMIT 6
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$my_apps = $stmt->get_result();
$stmt->close();
?>
<?php if (!empty($_SESSION['flash_success'])): ?>
  <div class="alert alert-success alert-dismissible fade show" role="alert">
    <?= htmlspecialchars($_SESSION['flash_success']) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
  <?php unset($_SESSION['flash_success']); ?>
<?php endif; ?>

<div class="container-fluid mt-4">
  <div class="row g-3">
    <div class="col-12 mb-3">
      <h3>Welcome back, <?= htmlspecialchars($ME['fullname']) ?></h3>
      <p class="text-muted">Student dashboard — track jobs, applications and career resources.</p>
    </div>

    <!-- metric cards -->
    <div class="col-md-3 col-6">
      <div class="card shadow-sm">
        <div class="card-body">
          <small class="text-muted">Available Jobs</small>
          <div class="h2"><?= intval($total_jobs) ?></div>
          <small class="text-success">Updated just now</small>
        </div>
      </div>
    </div>
    <div class="col-md-3 col-6">
      <div class="card shadow-sm">
        <div class="card-body">
          <small class="text-muted">Jobs Applied</small>
          <div class="h2"><?= intval($total_applied) ?></div>
          <small class="text-primary">Your activity</small>
        </div>
      </div>
    </div>
    <div class="col-md-3 col-6">
      <div class="card shadow-sm">
        <div class="card-body">
          <small class="text-muted">Shortlisted</small>
          <div class="h2"><?= intval($status_counts['shortlisted_count'] ?? 0) ?></div>
          <small class="text-warning">Follow up soon</small>
        </div>
      </div>
    </div>
    <div class="col-md-3 col-6">
      <div class="card shadow-sm">
        <div class="card-body">
          <small class="text-muted">Accepted</small>
          <div class="h2"><?= intval($status_counts['accepted_count'] ?? 0) ?></div>
          <small class="text-success">Congrats!</small>
        </div>
      </div>
    </div>

    <!-- chart + recent jobs -->
    <div class="col-lg-7">
      <div class="card shadow-sm">
        <div class="card-body">
          <h5>Application status overview</h5>
          <canvas id="studentStatusChart" height="130"></canvas>
        </div>
      </div>

      <div class="card mt-3 shadow-sm">
        <div class="card-body">
          <h5>Recent Applications</h5>
          <?php if ($my_apps->num_rows): ?>
            <div class="table-responsive">
              <table class="table table-hover">
                <thead><tr><th>#</th><th>Job</th><th>Location</th><th>Status</th><th>Applied</th></tr></thead>
                <tbody>
                  <?php $i=1; while($r = $my_apps->fetch_assoc()): ?>
                    <tr>
                      <td><?= $i++ ?></td>
                      <td><?= htmlspecialchars($r['title']) ?></td>
                      <td><?= htmlspecialchars($r['location']) ?></td>
                      <td><?= htmlspecialchars($r['status']) ?></td>
                      <td><?= htmlspecialchars($r['applied_at']) ?></td>
                    </tr>
                  <?php endwhile; ?>
                </tbody>
              </table>
            </div>
          <?php else: ?>
            <p class="text-muted">You have not applied for any jobs yet. Browse <a href="jobs.php">available jobs</a>.</p>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <div class="col-lg-5">
      <div class="card shadow-sm">
        <div class="card-body">
          <h5>Recent Job Listings</h5>
          <ul class="list-group list-group-flush">
            <?php while($j = $jobs_res->fetch_assoc()): ?>
              <li class="list-group-item">
                <div class="d-flex justify-content-between">
                  <div>
                    <strong><?= htmlspecialchars($j['title']) ?></strong><br>
                    <small class="text-muted"><?= htmlspecialchars($j['location']) ?> • <?= htmlspecialchars($j['type']) ?></small>
                  </div>
                  <div class="text-end">
                    <small class="text-muted"><?= htmlspecialchars($j['created_at']) ?></small><br>
                    <a class="btn btn-sm btn-outline-primary mt-1" href="apply.php?job_id=<?= $j['id'] ?>">Apply</a>
                  </div>
                </div>
              </li>
            <?php endwhile; ?>
          </ul>
        </div>
      </div>

      <div class="card mt-3 shadow-sm">
        <div class="card-body">
          <h6>Quick Actions</h6>
          <a href="jobs.php" class="btn btn-secondary btn-sm me-2">Browse Jobs</a>
          <a href="profile.php" class="btn btn-secondary btn-sm">Edit Profile</a>
        </div>
      </div>
    </div>

  </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const statusData = {
  labels: ['Pending','Shortlisted','Interview','Accepted','Rejected'],
  datasets: [{
    label: 'Applications',
    data: [
      <?= intval($status_counts['pending_count'] ?? 0) ?>,
      <?= intval($status_counts['shortlisted_count'] ?? 0) ?>,
      <?= intval($status_counts['interview_count'] ?? 0) ?>,
      <?= intval($status_counts['accepted_count'] ?? 0) ?>,
      <?= intval($status_counts['rejected_count'] ?? 0) ?>
    ],
    backgroundColor: ['#6c757d','#ffc107','#0dcaf0','#198754','#dc3545']
  }]
};

new Chart(document.getElementById('studentStatusChart'), {
  type: 'doughnut',
  data: statusData,
  options: { plugins: { legend: { position: 'bottom' } } }
});
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
