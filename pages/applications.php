<?php
include '../includes/db_connect.php';
include '../includes/header.php';

if (!isset($_SESSION['user'])) {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user']['id'];

// Fetch job applications for this student
$sql = "
    SELECT a.id AS application_id, 
           j.title AS job_title, 
           u.fullname AS employer_name, 
           j.location, 
           j.type, 
           a.status, 
           a.applied_at
    FROM applications a
    JOIN jobs j ON a.job_id = j.id
    JOIN users u ON j.employer_id = u.id
    WHERE a.student_id = ?
    ORDER BY a.applied_at DESC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<div class="container mt-4">
    <h2 class="mb-4 text-primary">My Applications</h2>

    <?php if ($result->num_rows > 0): ?>
        <table class="table table-striped table-hover">
            <thead class="table-primary">
                <tr>
                    <th>#</th>
                    <th>Job Title</th>
                    <th>Employer</th>
                    <th>Location</th>
                    <th>Type</th>
                    <th>Status</th>
                    <th>Applied At</th>
                </tr>
            </thead>
            <tbody>
                <?php $count = 1; while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $count++; ?></td>
                    <td><?php echo htmlspecialchars($row['job_title']); ?></td>
                    <td><?php echo htmlspecialchars($row['employer_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['location']); ?></td>
                    <td><?php echo htmlspecialchars($row['type']); ?></td>
                    <td>
                        <span class="badge bg-<?php 
                            echo ($row['status'] === 'Accepted') ? 'success' : 
                                 (($row['status'] === 'Rejected') ? 'danger' : 'secondary');
                        ?>">
                            <?php echo htmlspecialchars($row['status']); ?>
                        </span>
                    </td>
                    <td><?php echo htmlspecialchars($row['applied_at']); ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="alert alert-info">You haven’t applied for any jobs yet.</div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
