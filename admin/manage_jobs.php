<?php
// admin/manage_jobs.php
session_start();
include __DIR__ . '/../includes/db_connect.php';
include __DIR__ . '/../includes/header.php';

$ME = [
    'id' => $_SESSION['user_id'] ?? $_SESSION['user']['id'] ?? null,
    'role' => $_SESSION['role'] ?? $_SESSION['user']['role'] ?? null
];
$msg = '';

// Security check: Only allow 'admin' access
if (!$ME['id'] || $ME['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// Check for status message after a successful deletion/action
if (isset($_GET['msg'])) {
    $msg = htmlspecialchars($_GET['msg']);
}

// Fetch all jobs, joining with the users table to get the employer's name
$jobs_query = $conn->query("
    SELECT 
        j.id, j.title, j.location, j.type, j.created_at, j.status,
        u.fullname AS employer_name
    FROM jobs j
    JOIN users u ON j.employer_id = u.id
    ORDER BY j.created_at DESC
");

?>

<div class="container-fluid mt-4">
    <h3 class="dashboard-title"><i class="fas fa-tasks"></i> Manage All Jobs</h3>
    <p class="text-muted">Centralized management of all job and internship postings across the platform.</p>

    <?php if($msg): ?>
        <div class="alert alert-info"><?= $msg ?></div>
    <?php endif; ?>

    <div class="card shadow-sm mt-4">
        <div class="card-header bg-light fw-bold">
            All Job Postings (<?= $jobs_query->num_rows ?>)
        </div>
        <div class="card-body p-0">
            <?php if ($jobs_query->num_rows > 0): ?>
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0 align-middle">
                    <thead>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Job Title</th>
                            <th scope="col">Employer</th>
                            <th scope="col">Type</th>
                            <th scope="col">Status</th>
                            <th scope="col">Date Posted</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($job = $jobs_query->fetch_assoc()): ?>
                        <tr>
                            <th scope="row"><?= $job['id'] ?></th>
                            <td><?= htmlspecialchars($job['title']) ?></td>
                            <td><?= htmlspecialchars($job['employer_name']) ?></td>
                            <td><?= htmlspecialchars($job['type']) ?></td>
                            <td>
                                <span class="badge 
                                    <?php 
                                        if ($job['status'] === 'Active') echo 'bg-success';
                                        elseif ($job['status'] === 'Pending') echo 'bg-warning text-dark';
                                        else echo 'bg-danger';
                                    ?> 
                                    text-capitalize">
                                    <?= htmlspecialchars($job['status']) ?>
                                </span>
                            </td>
                            <td><?= date('Y-m-d', strtotime($job['created_at'])) ?></td>
                            <td>
                                <a href="delete_job.php?id=<?= $job['id'] ?>" class="btn btn-sm btn-outline-danger" title="Delete" 
                                   onclick="return confirm('Are you sure you want to delete job #<?= $job['id'] ?>? This action is permanent.')">
                                    <i class="fas fa-trash"></i>
                                </a>
                                <a href="edit_job.php?id=<?= $job['id'] ?>" class="btn btn-sm btn-outline-info me-1" title="Edit/Approve">
                                    <i class="fas fa-pen"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
                <p class="p-3 text-muted">No job postings found in the system.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
