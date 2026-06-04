<?php
session_start();
include __DIR__ . '/../includes/db_connect.php';
include __DIR__ . '/../includes/header.php';

// normalize user
$ME = [
    'id' => $_SESSION['user_id'] ?? $_SESSION['user']['id'] ?? null,
    'fullname' => $_SESSION['fullname'] ?? $_SESSION['user']['fullname'] ?? '',
    'role' => $_SESSION['role'] ?? $_SESSION['user']['role'] ?? null
];

if (!$ME['id'] || $ME['role'] !== 'employer') {
    header("Location: ../login.php");
    exit;
}
$employer_id = intval($ME['id']);

// metrics
$stmt = $conn->prepare("SELECT COUNT(*) AS c FROM jobs WHERE employer_id = ?");
$stmt->bind_param("i", $employer_id);
$stmt->execute();
$total_posts = $stmt->get_result()->fetch_assoc()['c'] ?? 0;
$stmt->close();

// active posts in 30 days
$stmt = $conn->prepare("SELECT COUNT(*) AS c FROM jobs WHERE employer_id = ? AND created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)");
$stmt->bind_param("i", $employer_id);
$stmt->execute();
$active_posts = $stmt->get_result()->fetch_assoc()['c'] ?? 0;
$stmt->close();

// applications for this employer
$stmt = $conn->prepare("
  SELECT COUNT(a.id) AS c
  FROM applications a JOIN jobs j ON a.job_id = j.id
  WHERE j.employer_id = ?
");
$stmt->bind_param("i", $employer_id);
$stmt->execute();
$total_apps = $stmt->get_result()->fetch_assoc()['c'] ?? 0;
$stmt->close();

// recent applications
$stmt = $conn->prepare("
  SELECT a.id, u.fullname AS applicant, j.title AS job_title, a.status, a.applied_at
  FROM applications a
  JOIN jobs j ON a.job_id = j.id
  JOIN users u ON a.user_id = u.id
  WHERE j.employer_id = ?
  ORDER BY a.applied_at DESC LIMIT 7
");
$stmt->bind_param("i", $employer_id);
$stmt->execute();
$recent_apps = $stmt->get_result();
$stmt->close();

// application counts by status (for chart)
$stmt = $conn->prepare("
  SELECT a.status, COUNT(*) AS cnt
  FROM applications a JOIN jobs j ON a.job_id = j.id
  WHERE j.employer_id = ?
  GROUP BY a.status
");
$stmt->bind_param("i", $employer_id);
$stmt->execute();
$res = $stmt->get_result();
$status_map = ['Pending'=>0,'Shortlisted'=>0,'Interview'=>0,'Accepted'=>0,'Rejected'=>0];
while ($r = $res->fetch_assoc()) {
    $status_map[$r['status']] = intval($r['cnt']);
}
$stmt->close();
?>
<div class="container-fluid mt-4">
  <div class="row g-3">
    <div class="col-12 mb-3">
      <h3>Employer Dashboard</h3>
      <p class="text-muted">Manage job posts, review applicants and track recruiting performance.</p>
    </div>

    <div class="col-md-3 col-6">
      <div class="card shadow-sm">
        <div class="card-body">
          <small class="text-muted">Total Posts</small>
          <div class="h2"><?= intval($total_posts) ?></div>
          <small class="text-primary">All time</small>
        </div>
      </div>
    </div>
    <div class="col-md-3 col-6">
      <div class="card shadow-sm">
        <div class="card-body">
          <small class="text-muted">Active (30d)</small>
          <div class="h2"><?= intval($active_posts) ?></div>
          <small class="text-success">Recent</small>
        </div>
      </div>
    </div>
    <div class="col-md-3 col-6">
      <div class="card shadow-sm">
        <div class="card-body">
          <small class="text-muted">Total Applications</small>
          <div class="h2"><?= intval($total_apps) ?></div>
          <small class="text-warning">Pending review</small>
        </div>
      </div>
    </div>
    <div class="col-md-3 col-6">
      <div class="card shadow-sm">
        <div class="card-body">
          <small class="text-muted">Quick Action</small>
          <div class="d-grid gap-2">
            <a href="post_job.php" class="btn btn-primary btn-sm">Post Job</a>
            <a href="manage_jobs.php" class="btn btn-outline-secondary btn-sm">Manage Jobs</a>
          </div>
        </div>
      </div>
    </div>

    <!-- Chart + recent apps -->
    <div class="col-lg-6">
      <div class="card shadow-sm">
        <div class="card-body">
          <h5>Applications by Status</h5>
          <canvas id="employerStatusChart" height="150"></canvas>
        </div>
      </div>
    </div>

    <div class="col-lg-6">
      <div class="card shadow-sm">
        <div class="card-body">
          <h5>Recent Applicants</h5>
          <?php if ($recent_apps->num_rows): ?>
            <div class="table-responsive">
              <table class="table table-hover">
                <thead><tr><th>#</th><th>Applicant</th><th>Job</th><th>Status</th><th>Applied</th></tr></thead>
                <tbody>
                  <?php $i=1; while($r = $recent_apps->fetch_assoc()): ?>
                    <tr>
                      <td><?= $i++ ?></td>
                      <td><?= htmlspecialchars($r['applicant']) ?></td>
                      <td><?= htmlspecialchars($r['job_title']) ?></td>
                      <td><?= htmlspecialchars($r['status']) ?></td>
                      <td><?= htmlspecialchars($r['applied_at']) ?></td>
                    </tr>
                  <?php endwhile; ?>
                </tbody>
              </table>
            </div>
          <?php else: ?>
            <p class="text-muted">No applicants yet.</p>
          <?php endif; ?>
        </div>
      </div>
    </div>

  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const empStatusData = {
  labels: ['Pending','Shortlisted','Interview','Accepted','Rejected'],
  datasets: [{
    label: 'Applicants',
    data: [
      <?= intval($status_map['Pending']) ?>,
      <?= intval($status_map['Shortlisted']) ?>,
      <?= intval($status_map['Interview']) ?>,
      <?= intval($status_map['Accepted']) ?>,
      <?= intval($status_map['Rejected']) ?>
    ],
    backgroundColor: ['#6c757d','#ffc107','#0dcaf0','#198754','#dc3545']
  }]
};

new Chart(document.getElementById('employerStatusChart'), {
  type: 'bar',
  data: empStatusData,
  options: {
    plugins: { legend: { display: false } },
    scales: { y: { beginAtZero: true } }
  }
});
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
