<?php
session_start();
include '../includes/db_connect.php';

// 1. SECURITY CHECK: Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$error = null;
$success = null;

// 2. HANDLE FORM SUBMISSION (UPDATE USER DATA)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_profile'])) {
    $fullname = $_POST['fullname'];
    $tagline = $_POST['tagline'];

    // Basic validation
    if (empty($fullname) || empty($tagline)) {
        $error = "Full Name and Tagline cannot be empty.";
    } else {
        // Prepare and execute the update query
        $stmt = $conn->prepare("UPDATE users SET fullname = ?, tagline = ? WHERE id = ?");
        $stmt->bind_param("ssi", $fullname, $tagline, $user_id);
        
        if ($stmt->execute()) {
            $success = "Profile information updated successfully!";
            // Update the session variable for the name immediately
            $_SESSION['fullname'] = $fullname; 
        } else {
            $error = "Error updating profile: " . $conn->error;
        }
        $stmt->close();
    }
}

// 3. FETCH CURRENT USER DATA (for pre-filling the form)
$stmt = $conn->prepare("SELECT fullname, email, tagline, role FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

include '../includes/header.php'; // Use the professional header
?>

<div class="container my-5">
    <h2 class="mb-4"><i class="fas fa-pen-square"></i> Edit Contact Information</h2>
    
    <?php if (isset($success)): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= $success ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php elseif (isset($error)): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= $error ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-lg p-4">
        <div class="card-body">
            <h5 class="card-title fw-bold">Basic Profile Details</h5>
            <p class="text-muted small">Update your public name and professional headline.</p>
            <hr>
            
            <form method="POST" action="">
                <input type="hidden" name="update_profile" value="1">
                
                <div class="mb-3">
                    <label for="fullname" class="form-label fw-bold">Full Name</label>
                    <input type="text" class="form-control" id="fullname" name="fullname" 
                           value="<?= htmlspecialchars($user['fullname']) ?>" required>
                    <div class="form-text">This is the name that appears on your profile and applications.</div>
                </div>

                <div class="mb-3">
                    <label for="tagline" class="form-label fw-bold">Professional Headline/Tagline</label>
                    <input type="text" class="form-control" id="tagline" name="tagline" maxlength="150"
                           value="<?= htmlspecialchars($user['tagline'] ?? '') ?>" required>
                    <div class="form-text">Example: "Final Year Computer Science Student | Aspiring Full Stack Developer." (Max 150 characters)</div>
                </div>
                
                <div class="mb-4">
                    <label for="email" class="form-label fw-bold">Email Address</label>
                    <input type="email" class="form-control bg-light" id="email" name="email" 
                           value="<?= htmlspecialchars($user['email']) ?>" readonly>
                    <div class="form-text">Email cannot be changed here.</div>
                </div>
                
                <button type="submit" class="btn btn-primary-linkedin me-2">
                    <i class="fas fa-save"></i> Save Changes
                </button>
                <a href="profile.php" class="btn btn-outline-secondary">
                    Cancel
                </a>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
