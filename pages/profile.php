<?php
session_start();
include '../includes/db_connect.php';

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$error = null;
$success = null;

// --- 1. Handle CV upload ---
if (isset($_POST['upload_cv']) && isset($_FILES['cv_file'])) {
    $cv = $_FILES['cv_file'];
    $allowed_ext = ['pdf', 'doc', 'docx'];

    $file_ext = strtolower(pathinfo($cv['name'], PATHINFO_EXTENSION));

    if (in_array($file_ext, $allowed_ext)) {
        // Generate a clean, unique name
        $new_name = 'CV_' . $user_id . '_' . time() . '.' . $file_ext;
        $target_dir = "../uploads/";
        $target_file = $target_dir . $new_name;

        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        if (move_uploaded_file($cv['tmp_name'], $target_file)) {
            $stmt = $conn->prepare("UPDATE users SET cv_path = ? WHERE id = ?");
            $stmt->bind_param("si", $new_name, $user_id);
            $stmt->execute();
            $stmt->close();
            $success = "CV uploaded successfully!";
        } else {
            $error = "Failed to upload CV.";
        }
    } else {
        $error = "Invalid file type. Only PDF, DOC, DOCX allowed.";
    }
}

// --- 2. Handle Profile Photo Upload (NEW LOGIC) ---
if (isset($_POST['upload_photo']) && isset($_FILES['profile_photo'])) {
    $photo = $_FILES['profile_photo'];
    $allowed_ext = ['jpg', 'jpeg', 'png'];

    $file_ext = strtolower(pathinfo($photo['name'], PATHINFO_EXTENSION));

    if (in_array($file_ext, $allowed_ext)) {
        $new_name = 'PHOTO_' . $user_id . '.' . $file_ext; // Overwrite previous photo
        $target_dir = "../uploads/photos/";
        $target_file = $target_dir . $new_name;

        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        if (move_uploaded_file($photo['tmp_name'], $target_file)) {
            $stmt = $conn->prepare("UPDATE users SET photo_path = ? WHERE id = ?");
            $stmt->bind_param("si", $new_name, $user_id);
            $stmt->execute();
            $stmt->close();
            $success = "Profile photo uploaded successfully!";
        } else {
            $error = "Failed to upload profile photo.";
        }
    } else {
        $error = "Invalid image type. Only JPG, JPEG, PNG allowed.";
    }
}


// --- 3. Fetch user details and NEW 'photo_path' ---
$stmt = $conn->prepare("SELECT fullname, email, role, cv_path, photo_path, tagline, skills FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

$photo_path = !empty($user['photo_path']) ? '../uploads/photos/' . htmlspecialchars($user['photo_path']) : '../assets/default_avatar.png';

include '../includes/header.php'; // Include the new professional header
?>

<div class="container my-5">
    <?php if (isset($success)): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php elseif (isset($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <div class="card shadow-lg mb-4 bg-white border-0">
        <div class="card-body p-5">
            <div class="row align-items-center">
                <div class="col-md-auto text-center mb-4 mb-md-0">
                    <img src="<?= $photo_path ?>" alt="<?= htmlspecialchars($user['fullname']) ?>" 
                         class="rounded-circle border border-primary-linkedin border-4" 
                         style="width: 150px; height: 150px; object-fit: cover;">
                    <br>
                    <form method="POST" enctype="multipart/form-data" class="mt-2" id="photoUploadForm">
                        <input type="file" name="profile_photo" id="profile_photo_input" class="d-none" onchange="document.getElementById('photoUploadForm').submit();" required>
                        <input type="hidden" name="upload_photo" value="1">
                        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="document.getElementById('profile_photo_input').click();">
                            <i class="fas fa-camera"></i> Upload Photo
                        </button>
                    </form>
                </div>
                
                <div class="col-md">
                    <h2 class="display-5 fw-bold mb-1"><?= htmlspecialchars($user['fullname']) ?></h2>
                    <p class="lead text-muted mb-2">
                        <?= htmlspecialchars($user['tagline'] ?? 'Aspiring ' . ucfirst($user['role']) . ' seeking opportunities.') ?>
                    </p>
                    <p class="text-primary-linkedin mb-0">
                        <i class="fas fa-envelope"></i> <?= htmlspecialchars($user['email']) ?>
                    </p>
                    <p class="text-secondary small">
                        Role: <?= ucfirst(htmlspecialchars($user['role'])) ?>
                    </p>
                    
                    <a href="edit_profile.php" class="btn btn-primary-linkedin mt-3">
                        <i class="fas fa-pen"></i> Edit Contact Info & Tagline
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-lg-8">
            
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-light fw-bold">
                    <i class="fas fa-info-circle"></i> About
                </div>
                <div class="card-body">
                    <p class="text-muted">
                        This is where your professional summary or bio will go. Tell employers about your career goals, key achievements, and what you are passionate about. 
                        <a href="edit_profile.php" class="text-primary-linkedin">Add Summary</a>
                    </p>
                </div>
            </div>
            
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-light fw-bold d-flex justify-content-between align-items-center">
                    <span><i class="fas fa-cogs"></i> Skills & Endorsements</span>
                    <button class="btn btn-sm btn-primary-linkedin"><i class="fas fa-plus"></i> Add Skill</button>
                </div>
                <div class="card-body">
                    <div class="d-flex flex-wrap">
                        <?php 
                        $skills_array = array_filter(explode(',', $user['skills'] ?? 'PHP, SQL, React, Project Management'));
                        foreach ($skills_array as $skill):
                        ?>
                            <span class="badge bg-secondary me-2 mb-2 p-2"><?= trim(htmlspecialchars($skill)) ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-light fw-bold d-flex justify-content-between align-items-center">
                    <span><i class="fas fa-history"></i> Experience</span>
                    <button class="btn btn-sm btn-primary-linkedin"><i class="fas fa-plus"></i> Add Experience</button>
                </div>
                <div class="card-body">
                    <h6 class="fw-bold">Software Developer Intern</h6>
                    <p class="text-muted mb-1 small">Acme Corp | Jan 2024 - Present</p>
                    <ul class="small">
                        <li>Developed responsive front-end components using React.</li>
                        <li>Contributed to database schema design (MySQL).</li>
                    </ul>
                    <hr>
                    <p class="text-center text-muted small">No more entries.</p>
                </div>
            </div>
            
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-light fw-bold d-flex justify-content-between align-items-center">
                    <span><i class="fas fa-graduation-cap"></i> Education</span>
                    <button class="btn btn-sm btn-primary-linkedin"><i class="fas fa-plus"></i> Add Education</button>
                </div>
                <div class="card-body">
                    <h6 class="fw-bold">BSc. Computer Science</h6>
                    <p class="text-muted mb-1 small">University of Technology | 2021 - 2025</p>
                    <p class="small">Focus in AI and Database Systems. GPA: 4.0/5.0</p>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-light fw-bold">
                    <i class="fas fa-file-pdf"></i> Resume/CV Status
                </div>
                <div class="card-body">
                    <p class="mb-2"><strong>Current CV:</strong>
                        <?php if (!empty($user['cv_path'])): ?>
                            <a href="../uploads/<?= htmlspecialchars($user['cv_path']) ?>" target="_blank" class="text-success small"><i class="fas fa-check-circle"></i> View Uploaded CV</a>
                        <?php else: ?>
                            <span class="text-danger small"><i class="fas fa-times-circle"></i> None uploaded</span>
                        <?php endif; ?>
                    </p>
                    
                    <h6 class="mt-3">Upload/Replace CV</h6>
                    <form method="POST" enctype="multipart/form-data">
                        <div class="mb-2">
                            <input type="file" name="cv_file" class="form-control form-control-sm" required>
                        </div>
                        <button type="submit" name="upload_cv" class="btn btn-sm btn-warning w-100">
                            <i class="fas fa-upload"></i> Upload CV
                        </button>
                    </form>
                </div>
            </div>
            
            <div class="card shadow-sm mb-4 text-center">
                <div class="card-header bg-light fw-bold">
                    <i class="fas fa-chart-line"></i> Profile Strength
                </div>
                <div class="card-body">
                    <div class="progress mb-3" style="height: 10px;">
                        <div class="progress-bar bg-success" role="progressbar" style="width: 75%;" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <h4 class="text-success mb-3">75% Complete</h4>
                    <ul class="list-unstyled text-start small text-muted">
                        <li><i class="fas fa-check text-success"></i> Add Education</li>
                        <li><i class="fas fa-check text-success"></i> Add 2 Skills</li>
                        <li><i class="fas fa-times text-danger"></i> **Add Professional Summary** (Missing)</li>
                        <li><i class="fas fa-times text-danger"></i> **Add 1 Experience Entry** (Missing)</li>
                    </ul>
                    <small>Complete your profile to unlock top job recommendations!</small>
                </div>
            </div>
            
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
