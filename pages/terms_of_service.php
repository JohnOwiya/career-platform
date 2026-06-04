<?php
// pages/terms_of_service.php
session_start();
include('../includes/db_connect.php'); 
include('../includes/header.php'); 
?>

<div class="container my-5">
    <h2 class="mb-4 text-primary-linkedin"><i class="fas fa-file-contract"></i> Terms of Service</h2>
    <p class="text-muted">Effective Date: December 2025</p>

    <p>Welcome to the Career Platform. By using our service, you agree to comply with and be bound by the following terms and conditions.</p>

    <h4>1. User Responsibilities</h4>
    <p>You agree to use the platform only for lawful purposes. Students must provide accurate information in their profiles and CVs. Employers must post legitimate and non-discriminatory job opportunities.</p>

    <h4>2. Intellectual Property</h4>
    <p>All content provided by the Career Platform (excluding user-submitted data) is the property of the platform.</p>

    <h4>3. Liability Limitation</h4>
    <p>The platform acts only as a venue for job seekers and employers. We are not responsible for the suitability or legality of jobs or applications.</p>

    <a href="support.php" class="btn btn-secondary mt-4">
        <i class="fas fa-arrow-left"></i> Back to Support
    </a>
</div>

<?php include('../includes/footer.php'); ?>
