<?php
// Start the session to check if the patient is already logged in
session_start();

// If a patient is already logged in, redirect them to the booking page
if (isset($_SESSION['patient_id'])) {
    header('Location: book_appointment.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Login - Clinic Management System</title>
    <link rel="stylesheet" href="assets/css/public_style.css">
</head>
<body>
    <div class="form-card">
        <h2>Patient Login</h2>
        <form id="loginForm">
            <div id="message"></div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit" class="form-button">Login</button>
        </form>
        <div class="form-link">
            <p>Don't have an account? <a href="patient_register.php">Register here</a></p>
        </div>
    </div>
    <script src="assets/js/patient_auth.js"></script>
</body>
</html>

