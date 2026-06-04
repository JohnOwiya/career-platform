<?php
session_start();
include('../includes/db_connect.php');
include('../includes/header.php');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'employer') {
    header("Location: ../login.php");
    exit();
}

$employer_id = $_SESSION['user_id'];
$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $type = $_POST['type'] ?? 'Internship';

    if ($title === '' || $description === '') $errors[] = "Title and description are required.";

    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO jobs (employer_id, title, description, location, type) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("issss", $employer_id, $title, $description, $location, $type);
        if ($stmt->execute()) {
            $success = "Job posted successfully.";
        } else {
            $errors[] = "DB error: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>

<div class="container mt-4">
    <h3>Post a Job</h3>
    <?php if ($success) echo "<div class='alert alert-success'>$success</div>"; ?>
    <?php if ($errors) foreach ($errors as $e) echo "<div class='alert alert-danger'>".htmlspecialchars($e)."</div>"; ?>

    <form method="POST" action="">
        <div class="mb-3">
            <label class="form-label">Job Title</label>
            <input class="form-control" name="title" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea class="form-control" name="description" rows="6" required></textarea>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Location</label>
                <input class="form-control" name="location">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Type</label>
                <select class="form-control" name="type">
                    <option>Internship</option>
                    <option>Part-time</option>
                    <option>Full-time</option>
                    <option>Attachment</option>
                </select>
            </div>
        </div>
        <button class="btn btn-primary" type="submit">Post Job</button>
    </form>
</div>

<?php include('../includes/footer.php'); ?>
