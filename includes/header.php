<?php
// Ensure a session is started before accessing $_SESSION variables
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Helper to determine the user's current role
$role = $_SESSION['role'] ?? null;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Career Platform</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        /* Custom style for the LinkedIn-style primary color */
        .text-primary-linkedin {
            color: #0077b5 !important;
        }
        .btn-primary-linkedin {
            background-color: #0077b5;
            border-color: #0077b5;
        }
        .btn-primary-linkedin:hover {
            background-color: #005f96;
            border-color: #005f96;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-light sticky-top shadow-sm">
    <div class="container-fluid container-xl">
        
        <a class="navbar-brand text-primary-linkedin fw-bold fs-5" href="../index.php">
            <i class="fas fa-graduation-cap"></i> CareerPlatform
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">

                <?php if (!isset($_SESSION['user_id'])): ?>

                    <li class="nav-item">
                        <a class="nav-link" href="../login.php">
                            <i class="fas fa-sign-in-alt"></i> Login
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-sm btn-primary-linkedin" href="../register.php">
                            <i class="fas fa-user-plus"></i> Register
                        </a>
                    </li>

                <?php else: ?>

                    <?php if ($role === 'student'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="student_dashboard.php">
                                <i class="fas fa-home"></i> Home
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="jobs.php">
                                <i class="fas fa-briefcase"></i> Browse Jobs
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="profile.php">
                                <i class="fas fa-user-circle"></i> Profile
                            </a>
                        </li>

                    <?php elseif ($role === 'employer'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="employer_dashboard.php">
                                <i class="fas fa-tachometer-alt"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="manage_jobs.php">
                                <i class="fas fa-tasks"></i> Manage Posts
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-sm btn-primary-linkedin ms-2" href="post_job.php">
                                <i class="fas fa-plus-circle"></i> Post Job
                            </a>
                        </li>

                    <?php elseif ($role === 'admin'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="../admin/index.php">
                                <i class="fas fa-cogs"></i> Admin Panel
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../admin/manage_users.php">
                                <i class="fas fa-users"></i> Users
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../admin/manage_jobs.php">
                                <i class="fas fa-tasks"></i> All Jobs
                            </a>
                        </li>
                    <?php endif; ?>

                    <li class="nav-item ms-lg-2">
                        <a class="nav-link text-danger" href="../logout.php">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a>
                    </li>

                <?php endif; ?>

            </ul>
        </div>
    </div>
</nav>
