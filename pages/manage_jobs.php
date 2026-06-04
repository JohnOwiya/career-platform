<?php
session_start();
include('../includes/db_connect.php');
include('../includes/header.php');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'employer') {
    header("Location: ../login.php");
    exit();
}

$employer_id = $_SESSION['user_id'];
$msg = '';

// Handle delete
if (isset($_GET['delete'])) {
    $jid = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM jobs WHERE id = ? AND employer_id = ?");
    $stmt->bind_param("ii", $jid, $employer_id);
    $stmt->execute();
    $msg = $stmt->affected_rows ? "Job deleted." : "Unable to delete job.";
    $stmt->close();
}

// Fetch jobs
$stmt = $conn->prepare("SELECT id, title, location, type, created_at FROM jobs WHERE employer_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $employer_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<div class="container mt-4">
    <h3>Manage Your Jobs</h3>
    <?php if($msg) echo "<div class='alert alert-info'>".htmlspecialchars($msg)."</div>"; ?>
    <a class="btn btn-success mb-3" href="post_job.php">Post New Job</a>

    <table class="table table-striped">
        <thead><tr><th>Title</th><th>Location</th><th>Type</th><th>Posted</th><th>Actions</th></tr></thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?=htmlspecialchars($row['title'])?></td>
                <td><?=htmlspecialchars($row['location'])?></td>
                <td><?=htmlspecialchars($row['type'])?></td>
                <td><?=htmlspecialchars($row['created_at'])?></td>
                <td>
                    <a class="btn btn-sm btn-primary" href="job_applicants.php?job_id=<?=$row['id']?>">Applicants</a>
                    <a class="btn btn-sm btn-danger" href="?delete=<?=$row['id']?>" onclick="return confirm('Delete job?')">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include('../includes/footer.php'); ?>
