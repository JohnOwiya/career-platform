<?php
// admin/delete_job.php
session_start();
include __DIR__ . '/../includes/db_connect.php';

$ME = [
    'id' => $_SESSION['user_id'] ?? $_SESSION['user']['id'] ?? null,
    'role' => $_SESSION['role'] ?? $_SESSION['user']['role'] ?? null
];

// Security check: Only allow 'admin' access
if (!$ME['id'] || $ME['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$job_id = intval($_GET['id'] ?? 0);
$msg = "Invalid job ID provided.";

if ($job_id > 0) {
    // 1. Delete associated applications first (MANDATORY for foreign key constraints)
    $stmt_app = $conn->prepare("DELETE FROM applications WHERE job_id = ?");
    $stmt_app->bind_param("i", $job_id);
    $stmt_app->execute();
    $stmt_app->close();

    // 2. Delete the job posting
    $stmt_job = $conn->prepare("DELETE FROM jobs WHERE id = ?");
    $stmt_job->bind_param("i", $job_id);
    $stmt_job->execute();
    
    if ($stmt_job->affected_rows > 0) {
        $msg = "Job ID $job_id and its applications were successfully deleted.";
    } else {
        $msg = "Error: Job ID $job_id could not be found or deleted.";
    }
    $stmt_job->close();
}

// Redirect back to the manage jobs page with a status message
header("Location: manage_jobs.php?msg=" . urlencode($msg));
exit;
