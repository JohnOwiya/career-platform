<?php
// pages/privacy_policy.php
session_start();
include('../includes/db_connect.php'); 
include('../includes/header.php'); 
?>

<div class="container my-5">
    <h2 class="mb-4 text-primary-linkedin"><i class="fas fa-user-lock"></i> Privacy Policy</h2>
    <p class="text-muted">Last Updated: December 2025</p>

    <p>Your privacy is important to us. This policy explains how we collect, use, and protect your personal information.</p>

    <h4>1. Data Collection</h4>
    <p>We collect information you provide directly, such as your name, email address, role (Student/Employer), and uploaded CVs. We also collect usage data (IP address, pages visited) to improve our service.</p>

    <h4>2. Data Usage</h4>
    <p>Your data is used to match students with relevant jobs, facilitate communication between users, and administer the platform. Your CV is shared only with employers for jobs you actively apply for.</p>

    <h4>3. Data Security</h4>
    <p>We use industry-standard security measures (SSL, hashing) to protect your data, but no method of transmission over the Internet is 100% secure.</p>

    <a href="support.php" class="btn btn-secondary mt-4">
        <i class="fas fa-arrow-left"></i> Back to Support
    </a>
</div>

<?php include('../includes/footer.php'); ?>
