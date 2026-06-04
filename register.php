<?php
require_once "includes/db_connect.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    // Check if email already exists
    $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $error = "Email already registered!";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (fullname, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $fullname, $email, $password, $role);
        if ($stmt->execute()) {
            header("Location: login.php");
            exit;
        } else {
            $error = "Error creating account!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Career Platform | Register</title>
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
    width: 450px;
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
    <h3>Create Your Account</h3>
    <p class="text-light mb-3">Join and start your career journey</p>
    <?php if (!empty($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
    <form method="POST" action="">
        <div class="mb-3 text-start">
            <label>Full Name</label>
            <input type="text" name="fullname" class="form-control" required>
        </div>
        <div class="mb-3 text-start">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3 text-start">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <div class="mb-3 text-start">
            <label>Role</label>
            <select name="role" class="form-select" required>
                <option value="student">Student</option>
                <option value="employer">Employer</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary w-100">Register</button>
    </form>
    <p class="mt-3 mb-0">
        Already have an account? <a href="login.php">Login here</a>
    </p>
</div>
</body>
</html>
