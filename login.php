<?php
session_start();
// If user is already logged in, redirect them to their respective dashboard
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'Patient') {
        header('Location: book_appointment.php');
    } else {
        header('Location: index.php');
    }
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Clinic Management System</title>
    <link rel="stylesheet" href="assets/css/public_style.css">
</head>
<body>
    <div class="form-card">
        <h2>Clinic Management System Login</h2>
        <form id="loginForm">
            <div id="message"></div>
            <div class="form-group">
                <label for="login_identifier">Email or Username</label>
                <input type="text" id="login_identifier" name="login_identifier" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit" class="form-button">Login</button>
        </form>
        <div class="form-link">
            <p>New Patient? <a href="patient_register.php">Register here</a></p>
        </div>
    </div>
    <script src="assets/js/login.js"></script>
</body>
</html>
