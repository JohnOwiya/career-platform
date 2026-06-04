<?php
session_start();
require_once "includes/db_connect.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, fullname, password, role FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['fullname'] = $user['fullname'];
            $_SESSION['role'] = $user['role'];

            // Redirect by role
            if ($user['role'] == 'student') {
                header("Location: pages/student_dashboard.php");
            } elseif ($user['role'] == 'employer') {
                header("Location: pages/employer_dashboard.php");
            } elseif ($user['role'] == 'admin') {
                header("Location: pages/admin_dashboard.php");
            } else {
                header("Location: pages/dashboard.php");
            }
            exit;
        } else {
            $error = "Invalid password!";
        }
    } else {
        $error = "Email not found!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Career Platform | Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    margin: 0;
    height: 100vh;
    background: url('assets/bg-login.jpg') no-repeat center center/cover;
    display: flex;
    justify-content: center;
    align-items: center;
    font-family: 'Poppins', sans-serif;
}
.overlay {
    position: absolute;
    inset: 0;
    background: rgba(0, 0, 0, 0.55);
    z-index: 1;
}
.card {
    position: relative;
    z-index: 2;
    width: 400px;
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(15px);
    border-radius: 20px;
    box-shadow: 0 5px 25px rgba(0,0,0,0.4);
    padding: 2rem;
    color: #fff;
}
.card h3 {
    font-weight: 600;
    margin-bottom: 1rem;
}
.btn-primary {
    border-radius: 50px;
    padding: 10px 20px;
    font-weight: bold;
    background: linear-gradient(135deg, #007bff, #6610f2);
    border: none;
}
.btn-primary:hover {
    opacity: 0.9;
}
.logo {
    display: block;
    margin: 0 auto 15px;
    width: 80px;
    height: 80px;
    object-fit: contain;
}
a {
    color: #ffc107;
    text-decoration: none;
}
a:hover {
    text-decoration: underline;
}
</style>
</head>
<body>
<div class="overlay"></div>
<div class="card text-center">
    <img src="assets/logo.png" alt="Career Platform Logo" class="logo">
    <h3>Welcome Back</h3>
    <p class="text-light mb-3">Login to continue your career journey</p>
    <?php if (!empty($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
    <form method="POST" action="">
        <div class="mb-3 text-start">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3 text-start">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Login</button>
    </form>
    <p class="mt-3 mb-0">
        Don’t have an account? <a href="register.php">Register here</a>
    </p>
</div>
</body>
</html>
