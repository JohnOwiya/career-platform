<?php
session_start();
include('../includes/db_connect.php');
include('../includes/header.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$query = $conn->prepare("SELECT fullname, role FROM users WHERE id = ?");
$query->bind_param("i", $user_id);
$query->execute();
$result = $query->get_result();
$user = $result->fetch_assoc();
?>

<div class="container mt-5">
    <h2>Welcome, <?php echo htmlspecialchars($user['fullname']); ?>!</h2>
    <p>Your role: <strong><?php echo htmlspecialchars($user['role']); ?></strong></p>

    <div class="row mt-4">
        <div class="col-md-3">
            <a href="profile.php" class="btn btn-primary w-100">My Profile</a>
        </div>
        <div class="col-md-3">
            <a href="jobs.php" class="btn btn-success w-100">Available Jobs</a>
        </div>
        <div class="col-md-3">
            <a href="applications.php" class="btn btn-warning w-100">My Applications</a>
        </div>
        <?php if ($user['role'] == 'admin'): ?>
        <div class="col-md-3">
            <a href="admin_dashboard.php" class="btn btn-danger w-100">Admin Panel</a>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php include('../includes/footer.php'); ?>
