<?php
session_start();
include('../includes/db_connect.php');
include('../includes/header.php');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$job_id = intval($_GET['job_id'] ?? 0);
if ($job_id <= 0) {
    echo "<div class='container mt-4 alert alert-danger'>Invalid job id.</div>";
    include('../includes/footer.php'); exit();
}

// Handle submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cover = trim($_POST['cover_letter'] ?? '');

    // check if already applied
    $check = $conn->prepare("SELECT id FROM applications WHERE user_id = ? AND job_id = ?");
    $check->bind_param("ii", $user_id, $job_id);
    $check->execute();
    $exists = $check->get_result();
    if ($exists->num_rows > 0) {
        echo "<div class='container mt-4 alert alert-warning'>You have already applied for this job.</div>";
        include('../includes/footer.php');
        exit();
    }
    $check->close();

    $stmt = $conn->prepare("INSERT INTO applications (user_id, job_id, cover_letter, status, applied_at) VALUES (?, ?, ?, 'Pending', NOW())");
    $stmt->bind_param("iis", $user_id, $job_id, $cover);

    if ($stmt->execute()) {
        // Store a success message in session to show on dashboard
        $_SESSION['flash_success'] = "Application submitted successfully!";
        header("Location: student_dashboard.php");
        exit();
    } else {
        echo "<div class='container mt-4 alert alert-danger'>Error submitting application: " . htmlspecialchars($stmt->error) . "</div>";
    }
    $stmt->close();
}

// Job preview
$jobStmt = $conn->prepare("SELECT title, description, location, type FROM jobs WHERE id = ?");
$jobStmt->bind_param("i", $job_id);
$jobStmt->execute();
$job = $jobStmt->get_result()->fetch_assoc();
if (!$job) {
    echo "<div class='container mt-4 alert alert-danger'>Job not found.</div>";
    include('../includes/footer.php'); exit();
}
?>

<div class="container mt-5">
    <div class="card shadow p-4">
        <h3>Apply for <?= htmlspecialchars($job['title']) ?></h3>
        <p><strong>Location:</strong> <?= htmlspecialchars($job['location']) ?> — <strong>Type:</strong> <?= htmlspecialchars($job['type']) ?></p>
        <p><?= nl2br(htmlspecialchars($job['description'])) ?></p>

        <form method="POST" action="">
            <div class="mb-3">
                <label class="form-label">Cover Letter (optional)</label>
                <textarea name="cover_letter" class="form-control" rows="6"></textarea>
            </div>
            <button class="btn btn-primary" type="submit">Submit Application</button>
            <a href="jobs.php" class="btn btn-secondary ms-2">Back</a>
        </form>
    </div>
</div>

<?php include('../includes/footer.php'); ?>
