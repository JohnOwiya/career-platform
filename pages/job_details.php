<?php
session_start();
include('../includes/db_connect.php');
include('../includes/header.php'); // Assuming this includes Bootstrap

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$job_id = $_GET['job_id'] ?? null;
if (!$job_id || !is_numeric($job_id)) {
    header("Location: jobs.php");
    exit();
}

// Fetch the specific job details
$stmt = $conn->prepare("SELECT j.*, u.fullname AS employer_name FROM jobs j JOIN users u ON j.employer_id = u.id WHERE j.id = ?");
$stmt->bind_param("i", $job_id);
$stmt->execute();
$job_result = $stmt->get_result();
$job = $job_result->fetch_assoc();
$stmt->close();

if (!$job) {
    echo "<div class='container mt-5'><div class='alert alert-danger'>Job not found.</div></div>";
    include('../includes/footer.php');
    exit();
}
?>

<div class="container my-5">
    <div class="row">
        
        <div class="col-lg-8">
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h1 class="card-title text-primary"><?= htmlspecialchars($job['title']); ?></h1>
                    
                    <p class="text-muted mb-4">
                        <i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($job['location']); ?> 
                        &bull; 
                        <i class="fas fa-briefcase"></i> <?= htmlspecialchars($job['type']); ?>
                    </p>
                    
                    <hr>
                    
                    <h5 class="mb-3">About the Role</h5>
                    <div class="job-description">
                        <?= nl2br(htmlspecialchars($job['description'])); ?>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card bg-light shadow-sm mb-4">
                <div class="card-body">
                    <h5 class="card-title">Quick Facts</h5>
                    <ul class="list-unstyled small">
                        <li><strong>Company:</strong> <?= htmlspecialchars($job['employer_name'] ?? 'N/A'); ?></li>
                        <li><strong>Posted On:</strong> <?= date('M d, Y', strtotime($job['created_at'])); ?></li>
                        <li><strong>Category:</strong> <?= htmlspecialchars($job['type']); ?></li>
                        </ul>
                    
                    <a href="apply.php?job_id=<?= $job['id']; ?>" class="btn btn-lg btn-success w-100 mt-3">
                        <i class="fas fa-paper-plane"></i> Apply Now
                    </a>
                    
                    <a href="jobs.php" class="btn btn-outline-secondary w-100 mt-2">
                        Back to Listings
                    </a>
                </div>
            </div>
            </div>
        
    </div>
</div>

<?php include('../includes/footer.php'); ?>
