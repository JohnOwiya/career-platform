<?php
// admin/edit_job.php
session_start();
include __DIR__ . '/../includes/db_connect.php';
include __DIR__ . '/../includes/header.php';

$ME = [
    'id' => $_SESSION['user_id'] ?? null,
    'role' => $_SESSION['role'] ?? null
];

// Security check: Only allow 'admin' access
if (!$ME['id'] || $ME['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$job_id = intval($_GET['id'] ?? 0);
$msg = '';

if ($job_id <= 0) {
    header("Location: manage_jobs.php?msg=" . urlencode("Error: Invalid job ID provided."));
    exit;
}

// --- 1. HANDLE FORM SUBMISSION (UPDATE) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_job'])) {
    $new_status = $_POST['status'] ?? 'Pending';
    $new_title = trim($_POST['title']);
    $new_description = trim($_POST['description']);
    $new_location = trim($_POST['location']);

    // Input validation (basic)
    if (empty($new_title) || empty($new_description) || empty($new_location)) {
        $msg = "<div class='alert alert-danger'>Title, Description, and Location cannot be empty.</div>";
    } else {
        $stmt_update = $conn->prepare("
            UPDATE jobs 
            SET title = ?, description = ?, location = ?, status = ?
            WHERE id = ?
        ");
        $stmt_update->bind_param("ssssi", 
            $new_title, 
            $new_description, 
            $new_location, 
            $new_status, 
            $job_id
        );

        if ($stmt_update->execute()) {
            $msg = "<div class='alert alert-success'>Job ID {$job_id} updated successfully! Status is now **{$new_status}**.</div>";
        } else {
            $msg = "<div class='alert alert-danger'>Update failed: " . $conn->error . "</div>";
        }
        $stmt_update->close();
    }
}

// --- 2. FETCH JOB DETAILS (Always fetch fresh data) ---
$stmt_job = $conn->prepare("
    SELECT j.*, u.fullname AS employer_name 
    FROM jobs j
    JOIN users u ON j.employer_id = u.id
    WHERE j.id = ?
");
$stmt_job->bind_param("i", $job_id);
$stmt_job->execute();
$result = $stmt_job->get_result();
$job = $result->fetch_assoc();
$stmt_job->close();

if (!$job) {
    header("Location: manage_jobs.php?msg=" . urlencode("Error: Job not found."));
    exit;
}

// Job status options (must match the ENUM in your database)
$status_options = ['Pending', 'Active', 'Closed'];

?>

<div class="container my-5">
    <h3 class="dashboard-title mb-4">
        <i class="fas fa-pen-square"></i> Edit Job: <?= htmlspecialchars($job['title']) ?>
    </h3>
    
    <?= $msg ?>

    <div class="card shadow-sm">
        <div class="card-header bg-light">
            Editing Job ID #<?= $job_id ?> (Posted by: **<?= htmlspecialchars($job['employer_name']) ?>**)
        </div>
        <div class="card-body">
            <form method="POST">
                
                <div class="mb-3">
                    <label for="status" class="form-label fw-bold">Job Status</label>
                    <select class="form-select" id="status" name="status" required>
                        <?php foreach ($status_options as $option): ?>
                            <option value="<?= $option ?>" <?= ($job['status'] === $option) ? 'selected' : '' ?>>
                                <?= $option ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <small class="form-text text-muted">Use this to approve (Active) or take down (Closed) the posting.</small>
                </div>
                
                <div class="mb-3">
                    <label for="title" class="form-label fw-bold">Job Title</label>
                    <input type="text" class="form-control" id="title" name="title" value="<?= htmlspecialchars($job['title']) ?>" required>
                </div>
                
                <div class="mb-3">
                    <label for="location" class="form-label fw-bold">Location</label>
                    <input type="text" class="form-control" id="location" name="location" value="<?= htmlspecialchars($job['location']) ?>" required>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label fw-bold">Job Description</label>
                    <textarea class="form-control" id="description" name="description" rows="8" required><?= htmlspecialchars($job['description']) ?></textarea>
                </div>
                
                <button type="submit" name="update_job" class="btn btn-primary-linkedin me-2">
                    <i class="fas fa-save"></i> Save Changes
                </button>
                <a href="manage_jobs.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Cancel
                </a>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
