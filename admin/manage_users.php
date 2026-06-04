<?php
// admin/manage_users.php
session_start();
include __DIR__ . '/../includes/db_connect.php';
include __DIR__ . '/../includes/header.php';

$ME = [
    'id' => $_SESSION['user_id'] ?? $_SESSION['user']['id'] ?? null,
    'role' => $_SESSION['role'] ?? $_SESSION['user']['role'] ?? null
];

// Security check: Only allow 'admin' access
if (!$ME['id'] || $ME['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// Fetch all users
$users_query = $conn->query("
    SELECT id, fullname, email, role, created_at
    FROM users
    ORDER BY created_at DESC
");

?>

<div class="container-fluid mt-4">
    <h3 class="dashboard-title"><i class="fas fa-users"></i> Manage All Users</h3>
    <p class="text-muted">Overview and management of all platform accounts (Students, Employers, and Admins).</p>

    <div class="card shadow-sm mt-4">
        <div class="card-header bg-light fw-bold">
            All Registered Users (<?= $users_query->num_rows ?>)
        </div>
        <div class="card-body p-0">
            <?php if ($users_query->num_rows > 0): ?>
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0 align-middle">
                    <thead>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Name</th>
                            <th scope="col">Email</th>
                            <th scope="col">Role</th>
                            <th scope="col">Joined Date</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($user = $users_query->fetch_assoc()): ?>
                        <tr>
                            <th scope="row"><?= $user['id'] ?></th>
                            <td><?= htmlspecialchars($user['fullname']) ?></td>
                            <td><?= htmlspecialchars($user['email']) ?></td>
                            <td>
                                <span class="badge 
                                    <?php 
                                        if ($user['role'] === 'admin') echo 'bg-danger';
                                        elseif ($user['role'] === 'employer') echo 'bg-dark';
                                        else echo 'bg-secondary';
                                    ?> 
                                    text-capitalize">
                                    <?= htmlspecialchars($user['role']) ?>
                                </span>
                            </td>
                            <td><?= date('Y-m-d', strtotime($user['created_at'])) ?></td>
                            <td>
                                <a href="edit_user.php?id=<?= $user['id'] ?>" class="btn btn-sm btn-outline-info me-1" title="Edit">
                                    <i class="fas fa-pen"></i>
                                </a>
                               <a href="delete_user.php?id=<?= $user['id'] ?>" class="btn btn-sm btn-outline-danger" title="Delete" 
   onclick="return confirm('Are you sure you want to delete user: <?= htmlspecialchars($user['fullname']) ?> (ID: <?= $user['id'] ?>)? This action is permanent.')">
    <i class="fas fa-trash"></i>
</a>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
                <p class="p-3 text-muted">No users found in the system.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
