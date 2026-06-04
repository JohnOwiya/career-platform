<?php
// admin/delete_user.php
session_start();
include __DIR__ . '/../includes/db_connect.php';

$ME = [
    'id' => $_SESSION['user_id'] ?? null,
    'role' => $_SESSION['role'] ?? null
];

// Security check: Only allow 'admin' access
if (!$ME['id'] || $ME['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$user_id = intval($_GET['id'] ?? 0);
$msg = "Invalid user ID provided.";

if ($user_id > 0) {
    // 1. Determine the user's role before deletion
    $stmt_role = $conn->prepare("SELECT role FROM users WHERE id = ?");
    $stmt_role->bind_param("i", $user_id);
    $stmt_role->execute();
    $user_role = $stmt_role->get_result()->fetch_assoc()['role'] ?? null;
    $stmt_role->close();

    if ($user_role === 'student') {
        // Students: Delete their applications first
        $stmt_cleanup = $conn->prepare("DELETE FROM applications WHERE student_id = ?");
    } elseif ($user_role === 'employer') {
        // Employers: Delete all their job postings and related applications first
        $conn->begin_transaction(); // Start transaction for safety
        
        // Delete applications tied to this employer's jobs
        $conn->query("
            DELETE a FROM applications a 
            JOIN jobs j ON a.job_id = j.id 
            WHERE j.employer_id = $user_id
        ");
        
        // Delete the employer's jobs
        $stmt_cleanup = $conn->prepare("DELETE FROM jobs WHERE employer_id = ?");
    } else {
        // For Admin or unknown roles, only proceed with user deletion
        $stmt_cleanup = null;
    }

    if ($stmt_cleanup) {
        $stmt_cleanup->bind_param("i", $user_id);
        $stmt_cleanup->execute();
        $stmt_cleanup->close();
    }
    
    // 2. Delete the user account
    $stmt_user = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt_user->bind_param("i", $user_id);
    $stmt_user->execute();
    
    if ($stmt_user->affected_rows > 0) {
        if (isset($conn) && $conn->in_transaction) $conn->commit(); // Commit if transaction was started
        $msg = "User ID $user_id (Role: $user_role) and all related data were successfully deleted.";
    } else {
        if (isset($conn) && $conn->in_transaction) $conn->rollback(); // Rollback on failure
        $msg = "Error: User ID $user_id could not be found or deleted.";
    }
    $stmt_user->close();
}

// Redirect back to the manage users page with a status message
header("Location: manage_users.php?msg=" . urlencode($msg));
exit;
