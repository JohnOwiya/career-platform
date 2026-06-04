<?php
// /var/www/html/career_platform/index.php

session_start();

// 1. Check if the user is NOT logged in
if (!isset($_SESSION['user_id'])) {
    // If NOT logged in, redirect them to the login page or a static landing page
    header("Location: login.php"); 
    exit;
}

// 2. User IS logged in, redirect based on role
$role = $_SESSION['role'] ?? 'student'; // Default to student if role is somehow missing

if ($role === 'admin') {
    // Redirect Admin to the Admin Panel
    header("Location: admin/index.php"); 
    exit;
} elseif ($role === 'employer') {
    // Redirect Employer to the Employer Dashboard
    header("Location: pages/employer_dashboard.php");
    exit;
} else {
    // Redirect Students (and any other role) to the Student Dashboard
    header("Location: pages/student_dashboard.php");
    exit;
}
?>
