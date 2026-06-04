<?php
session_start();
include('../includes/db_connect.php');
include('../includes/header.php');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'employer') {
    header("Location: ../login.php");
    exit();
}

$employer_id = $_SESSION['user_id'];
$job_id = intval($_GET['job_id'] ?? 0);
if ($job_id <= 0) {
    echo "<div class='container mt-4 alert alert-danger'>Invalid job id.</div>";
    include('../includes/footer.php');
    exit();
}

// Confirm job belongs to employer
$stmt = $conn->prepare("SELECT title FROM jobs WHERE id = ? AND employer_id = ?");
$stmt->bind_param("ii", $job_id, $employer_id);
$stmt->execute();
$r = $stmt->get_result()->fetch_assoc();
if (!$r) {
    echo "<div class='container mt-4 alert alert-danger'>Job not found or you don't own it.</div>";
    include('../includes/footer.php');
    exit();
}
$job_title = $r['title'];
$stmt->close();

// Fetch applicants
$sql = "SELECT a.id, a.cover_letter, a.status, a.applied_at, u.fullname, u.email, u.cv_file
        FROM applications a JOIN users u ON a.user_id = u.id
        WHERE a.job_id = ? ORDER BY a.applied_at DESC";
$stmt2 = $conn->prepare($sql);
$stmt2->bind_param("i", $job_id);
$stmt2->execute();
$res = $stmt2->get_result();
?>

<div class="container mt-4">
    <h3>Applicants for: <?=htmlspecialchars($job_title)?></h3>
    <table class="table">
        <thead><tr><th>Applicant</th><th>Email</th><th>CV</th><th>Cover Letter</th><th>Status</th><th>Action</th></tr></thead>
        <tbody>
            <?php while ($app = $res->fetch_assoc()): ?>
            <tr>
                <td><?=htmlspecialchars($app['fullname'])?></td>
                <td><?=htmlspecialchars($app['email'])?></td>
                <td>
                    <?php if ($app['cv_file']): ?>
                        <a href="/career_platform/uploads/cvs/<?=urlencode($app['cv_file'])?>" target="_blank">Download</a>
                    <?php else: ?>
                        -
                    <?php endif; ?>
                </td>
                <td><?=nl2br(htmlspecialchars($app['cover_letter']))?></td>
                <td><?=htmlspecialchars($app['status'])?></td>
                <td>
                    <form method="POST" action="update_app_status.php" style="display:inline">
                        <input type="hidden" name="app_id" value="<?=$app['id']?>">
                        <select name="status" class="form-select form-select-sm" style="display:inline-block;width:auto">
                            <option <?=$app['status']=='Pending'?'selected':''?>>Pending</option>
                            <option <?=$app['status']=='Shortlisted'?'selected':''?>>Shortlisted</option>
                            <option <?=$app['status']=='Interview'?'selected':''?>>Interview</option>
                            <option <?=$app['status']=='Accepted'?'selected':''?>>Accepted</option>
                            <option <?=$app['status']=='Rejected'?'selected':''?>>Rejected</option>
                        </select>
                        <button class="btn btn-sm btn-primary" type="submit">Update</button>
                    </form>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include('../includes/footer.php'); ?>
