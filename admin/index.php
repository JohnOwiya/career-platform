<?php
// admin/index.php
session_start();
// Use __DIR__ for robust inclusion of files
include __DIR__ . '/../includes/db_connect.php'; 
include __DIR__ . '/../includes/header.php';

$ME = [
    'id' => $_SESSION['user_id'] ?? $_SESSION['user']['id'] ?? null,
    'fullname' => $_SESSION['fullname'] ?? $_SESSION['user']['fullname'] ?? '',
    'role' => $_SESSION['role'] ?? $_SESSION['user']['role'] ?? null
];

// Security Check: Only allow 'admin' role to access
if (!$ME['id'] || $ME['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// --- Metrics ---
$total_users = $conn->query("SELECT COUNT(*) AS c FROM users")->fetch_assoc()['c'] ?? 0;
$total_jobs = $conn->query("SELECT COUNT(*) AS c FROM jobs")->fetch_assoc()['c'] ?? 0;
$total_applications = $conn->query("SELECT COUNT(*) AS c FROM applications")->fetch_assoc()['c'] ?? 0;

// --- Recent users (6) ---
$recent_users = $conn->query("
    SELECT id, fullname, email, role, created_at
    FROM users
    ORDER BY created_at DESC
    LIMIT 6
");

// --- Recent jobs (6) ---
$recent_jobs = $conn->query("
    SELECT j.id, j.title, j.location, u.fullname AS employer, j.created_at
    FROM jobs j
    JOIN users u ON j.employer_id = u.id
    ORDER BY j.created_at DESC
    LIMIT 6
");
?>

<style>
.dashboard-title {
    font-weight: 600;
}
.card h5 {
    margin-bottom: 15px;
}
.list-group-item {
    border: none;
    border-bottom: 1px solid #f1f1f1;
}
.list-group-item:last-child {
    border-bottom: none;
}
</style>

<div class="container-fluid mt-4">
  <div class="row g-3">

    <div class="col-12 mb-2">
      <h3 class="dashboard-title">Admin Dashboard</h3>
      <p class="text-muted">System overview and platform management.</p>
    </div>

    <div class="col-md-4 col-6">
      <div class="card shadow-sm p-3">
        <small class="text-muted">Total Users</small>
        <div class="h2"><?= intval($total_users) ?></div>
        <small class="text-success">System-wide</small>
      </div>
    </div>

    <div class="col-md-4 col-6">
      <div class="card shadow-sm p-3">
        <small class="text-muted">Total Jobs</small>
        <div class="h2"><?= intval($total_jobs) ?></div>
        <small class="text-primary">All employers</small>
      </div>
    </div>

    <div class="col-md-4 col-6">
      <div class="card shadow-sm p-3">
        <small class="text-muted">Total Applications</small>
        <div class="h2"><?= intval($total_applications) ?></div>
        <small class="text-warning">Platform activity</small>
      </div>
    </div>

    <div class="col-lg-6">
      <div class="card shadow-sm mt-3">
        <div class="card-body">
          <h5>Recent Users</h5>

          <?php if ($recent_users->num_rows): ?>
          <ul class="list-group list-group-flush">
            <?php while ($u = $recent_users->fetch_assoc()): ?>
              <li class="list-group-item">
                <strong><?= htmlspecialchars($u['fullname']) ?></strong>
                <div class="text-muted small">
                  <?= htmlspecialchars($u['email']) ?> • 
                  <span class="text-capitalize"><?= htmlspecialchars($u['role']) ?></span><br>
                  <small><?= htmlspecialchars($u['created_at']) ?></small>
                </div>
              </li>
            <?php endwhile; ?>
          </ul>
          <?php else: ?>
            <p class="text-muted">No recent signups.</p>
          <?php endif; ?>

          <a class="btn btn-sm btn-outline-secondary mt-2" href="manage_users.php">Manage Users</a>
        </div>
      </div>
    </div>

    <div class="col-lg-6">
      <div class="card shadow-sm mt-3">
        <div class="card-body">
          <h5>Recent Jobs</h5>

          <?php if ($recent_jobs->num_rows): ?>
          <ul class="list-group list-group-flush">
            <?php while ($j = $recent_jobs->fetch_assoc()): ?>
              <li class="list-group-item">
                <div class="d-flex justify-content-between align-items-start">
                  <div>
                    <strong><?= htmlspecialchars($j['title']) ?></strong><br>
                    <small class="text-muted">
                      <?= htmlspecialchars($j['employer']) ?> • <?= htmlspecialchars($j['location']) ?>
                    </small>
                  </div>
                  <small class="text-muted"><?= htmlspecialchars($j['created_at']) ?></small>
                </div>
              </li>
            <?php endwhile; ?>
          </ul>
          <?php else: ?>
            <p class="text-muted">No jobs posted recently.</p>
          <?php endif; ?>

          <a class="btn btn-sm btn-outline-secondary mt-2" href="manage_jobs.php">Manage Jobs</a>
        </div>
      </div>
    </div>

  </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
