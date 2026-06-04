<?php
session_start();
include('../includes/db_connect.php');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'employer') {
    header("Location: ../login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header("Location: manage_jobs.php"); exit(); }

$app_id = intval($_POST['app_id'] ?? 0);
$status = $_POST['status'] ?? 'Pending';
$employer_id = $_SESSION['user_id'];

// Make sure the employer owns the job that this application belongs to
$stmt = $conn->prepare("UPDATE applications a
    JOIN jobs j ON a.job_id = j.id
    SET a.status = ?
    WHERE a.id = ? AND j.employer_id = ?");
$stmt->bind_param("sii", $status, $app_id, $employer_id);
$stmt->execute();

header("Location: job_applicants.php?job_id=" . intval($_GET['job_id'] ?? $_POST['job_id'] ?? 0));
exit();
