<?php
session_start();
include('../includes/db_connect.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$query = "SELECT * FROM jobs ORDER BY created_at DESC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Job Listings</title>
    <link rel="stylesheet" href="../assets/style.css">
    <style>
    
    body {
        background-color: white !important; 
        background-image: none !important;  
    }
</style>
</head>
<body>
<?php include('../includes/header.php'); ?>

<div class="container">
    <div class="container mt-4">
    <h2>Available Jobs</h2>
    
    <div class="row g-3">
        <?php if ($result->num_rows > 0): ?>
            <?php while ($job = $result->fetch_assoc()): ?>
                
                <div class="col-md-6 col-lg-4"> <div class="card shadow-sm h-100">
                        <div class="card-body d-flex flex-column">
                            
                            <h5 class="card-title text-primary mb-1">
                                <?= htmlspecialchars($job['title']); ?>
                            </h5>
                            
                            <h6 class="card-subtitle mb-2 text-muted">
                                <?= htmlspecialchars($job['location']); ?> &bull; <?= htmlspecialchars($job['type']); ?>
                            </h6>
                            
                            <p class="card-text small mb-3">
                                <?= substr(htmlspecialchars($job['description']), 0, 150) . (strlen($job['description']) > 150 ? '...' : ''); ?>
                            </p>
                            
                            <div class="mt-auto d-flex justify-content-between align-items-center">
                                <a href="job_details.php?job_id=<?= $job['id']; ?>" class="card-link small text-primary">
                                    View Details
                                </a>
                                <a href="apply.php?job_id=<?= $job['id']; ?>" class="btn btn-sm btn-success">
                                    Apply
                                </a>
                            </div>
                        </div>
                        <div class="card-footer text-muted small">
                            Posted: <?= date('M d, Y', strtotime($job['created_at'])); ?>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
        <?php else: ?>
            <p class="text-muted p-3">No jobs are currently available.</p>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
