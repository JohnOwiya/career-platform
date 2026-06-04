<?php
// dashboard.php
// show errors during development (disable on production)
ini_set('display_errors', 1);
error_reporting(E_ALL);

require __DIR__ . '/includes/db_connect.php';
require __DIR__ . '/includes/header.php';

// by this point session is started in header.php and user_id exists
$user_id = (int) ($_SESSION['user_id'] ?? 0);

// protect further if something odd
if ($user_id <= 0) {
    header("Location: /career_platform/login.php");
    exit();
}

// safe defaults
$pending = $accepted = $rejected = 0;
$skillLabels = [];
$skillValues = [];

// Fetch Job Stats (use prepared stmt)
$job_sql = "SELECT 
    SUM(status='Pending') AS pending,
    SUM(status='Accepted') AS accepted,
    SUM(status='Rejected') AS rejected
    FROM job_applications WHERE user_id = ?";
if ($stmt = $mysqli->prepare($job_sql)) {
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) {
        $pending  = (int) $row['pending'];
        $accepted = (int) $row['accepted'];
        $rejected = (int) $row['rejected'];
    }
    $stmt->close();
}

// Fetch Skill Progress
$skill_sql = "SELECT skill_name, completion_percent FROM skill_progress WHERE user_id = ?";
if ($stmt2 = $mysqli->prepare($skill_sql)) {
    $stmt2->bind_param("i", $user_id);
    $stmt2->execute();
    $res2 = $stmt2->get_result();
    while ($r = $res2->fetch_assoc()) {
        $skillLabels[] = $r['skill_name'];
        $skillValues[] = (int)$r['completion_percent'];
    }
    $stmt2->close();
}
?>

<div class="content">
  <div class="container-fluid">
    <div class="row align-items-center">
      <div class="col">
        <h2>Welcome back, <?php echo htmlspecialchars($displayName); ?> 👋</h2>
        <p class="text-muted">Here’s your activity summary and progress overview.</p>
      </div>
    </div>

    <div class="row mt-4">
      <div class="col-md-4">
        <div class="card shadow-sm border-0 text-center">
          <div class="card-body">
            <i class="fa-solid fa-hourglass-half fa-2x text-warning mb-2"></i>
            <h5>Pending Applications</h5>
            <h3><?php echo $pending; ?></h3>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card shadow-sm border-0 text-center">
          <div class="card-body">
            <i class="fa-solid fa-check-circle fa-2x text-success mb-2"></i>
            <h5>Accepted</h5>
            <h3><?php echo $accepted; ?></h3>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card shadow-sm border-0 text-center">
          <div class="card-body">
            <i class="fa-solid fa-times-circle fa-2x text-danger mb-2"></i>
            <h5>Rejected</h5>
            <h3><?php echo $rejected; ?></h3>
          </div>
        </div>
      </div>
    </div>

    <div class="row mt-5">
      <div class="col-md-6">
        <div class="card shadow-sm border-0">
          <div class="card-body">
            <h5>📊 Job Application Status</h5>
            <canvas id="jobChart" style="max-height:300px;"></canvas>
          </div>
        </div>
      </div>

      <div class="col-md-6">
        <div class="card shadow-sm border-0">
          <div class="card-body">
            <h5>🎯 Skill Progress</h5>
            <canvas id="skillChart" style="max-height:300px;"></canvas>
          </div>
        </div>
      </div>
    </div>

  </div>
</div>

<!-- scripts -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  // jobChart data
  const jobData = {
    labels: ['Pending', 'Accepted', 'Rejected'],
    datasets: [{
      data: [<?php echo $pending; ?>, <?php echo $accepted; ?>, <?php echo $rejected; ?>],
      backgroundColor: ['#ffc107', '#198754', '#dc3545']
    }]
  };

  new Chart(document.getElementById('jobChart'), {
    type: 'doughnut',
    data: jobData
  });

  // skill chart data
  const skillLabels = <?php echo json_encode($skillLabels, JSON_HEX_TAG); ?>;
  const skillValues = <?php echo json_encode($skillValues, JSON_HEX_TAG); ?>;

  new Chart(document.getElementById('skillChart'), {
    type: 'bar',
    data: {
      labels: skillLabels,
      datasets: [{
        label: 'Completion %',
        data: skillValues,
        backgroundColor: '#0d6efd'
      }]
    },
    options: { scales: { y: { beginAtZero: true, max: 100 } } }
  });
</script>

</body>
</html>
