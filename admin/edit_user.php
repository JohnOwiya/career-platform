<?php
// admin/edit_user.php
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

$user_id = intval($_GET['id'] ?? 0);
$msg = '';

if ($user_id <= 0) {
    header("Location: manage_users.php?msg=" . urlencode("Error: Invalid user ID provided."));
    exit;
}

// --- 1. HANDLE FORM SUBMISSION (UPDATE) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_user'])) {
    $new_fullname = trim($_POST['fullname']);
    $new_email = trim($_POST['email']);
    $new_role = $_POST['role'] ?? 'student';
    $password_change = !empty($_POST['password']);
    
    // Basic validation
    if (empty($new_fullname) || empty($new_email)) {
        $msg = "<div class='alert alert-danger'>Name and Email cannot be empty.</div>";
    } else {
        // Build the query and parameters based on whether the password is being changed
        if ($password_change) {
            $new_password_hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $sql = "UPDATE users SET fullname = ?, email = ?, role = ?, password = ? WHERE id = ?";
            $stmt_update = $conn->prepare($sql);
            $stmt_update->bind_param("ssssi", $new_fullname, $new_email, $new_role, $new_password_hash, $user_id);
        } else {
            $sql = "UPDATE users SET fullname = ?, email = ?, role = ? WHERE id = ?";
            $stmt_update = $conn->prepare($sql);
            $stmt_update->bind_param("sssi", $new_fullname, $new_email, $new_role, $user_id);
        }

        if ($stmt_update->execute()) {
            $msg_suffix = $password_change ? " (Password Reset)" : "";
            $msg = "<div class='alert alert-success'>User ID {$user_id} updated successfully! Role set to **{$new_role}**{$msg_suffix}.</div>";
            
            // Important: If the admin changes their OWN role, update the session
            if ($user_id == $ME['id']) {
                $_SESSION['role'] = $new_role;
            }
        } else {
            $msg = "<div class='alert alert-danger'>Update failed: " . $conn->error . "</div>";
        }
        $stmt_update->close();
    }
}

// --- 2. FETCH USER DETAILS (Always fetch fresh data) ---
$stmt_user = $conn->prepare("
    SELECT id, fullname, email, role, created_at
    FROM users
    WHERE id = ?
");
$stmt_user->bind_param("i", $user_id);
$stmt_user->execute();
$result = $stmt_user->get_result();
$user = $result->fetch_assoc();
$stmt_user->close();

if (!$user) {
    header("Location: manage_users.php?msg=" . urlencode("Error: User not found."));
    exit;
}

// Role options
$role_options = ['student', 'employer', 'admin'];

?>

<div class="container my-5">
    <h3 class="dashboard-title mb-4">
        <i class="fas fa-user-edit"></i> Edit User: <?= htmlspecialchars($user['fullname']) ?>
    </h3>
    
    <?= $msg ?>

    <div class="card shadow-sm">
        <div class="card-header bg-light">
            Editing User ID #<?= $user_id ?> (Joined: <?= date('Y-m-d', strtotime($user['created_at'])) ?>)
        </div>
        <div class="card-body">
            <form method="POST">
                
                <div class="mb-3">
                    <label for="fullname" class="form-label fw-bold">Full Name</label>
                    <input type="text" class="form-control" id="fullname" name="fullname" value="<?= htmlspecialchars($user['fullname']) ?>" required>
                </div>
                
                <div class="mb-3">
                    <label for="email" class="form-label fw-bold">Email</label>
                    <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
                </div>

                <div class="mb-3">
                    <label for="role" class="form-label fw-bold">User Role</label>
                    <select class="form-select" id="role" name="role" required>
                        <?php foreach ($role_options as $option): ?>
                            <option value="<?= $option ?>" <?= ($user['role'] === $option) ? 'selected' : '' ?>>
                                <?= ucfirst($option) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <small class="form-text text-muted">Use caution when changing the role, especially to 'admin'.</small>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label fw-bold">Reset Password (Optional)</label>
                    <input type="password" class="form-control" id="password" name="password" placeholder="Leave blank to keep current password">
                    <small class="form-text text-muted">If a new password is entered, it will be instantly hashed and updated.</small>
                </div>
                
                <button type="submit" name="update_user" class="btn btn-primary-linkedin me-2">
                    <i class="fas fa-save"></i> Save Changes
                </button>
                <a href="manage_users.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Cancel
                </a>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
