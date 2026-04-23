<?php
include '../controller/signuphandler.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>NameGlow - Sign Up</title>
    <link rel="stylesheet" href="../assest/css/signup.css">
</head>
<body>
    <nav class="navbar"><div class="logo">NameGlow</div></nav>

    <div class="container">
        <div class="auth-card">
            <h2>Create Account</h2>
            <form action="../controller/signuphandler.php" method="POST">
                <input type="text" name="username" placeholder="Username" required>
                <input type="password" name="password" placeholder="Password" required>
                <input type="password" name="confirmPassword" placeholder="Confirm Password" required>
                <button type="submit" class="btn" style="margin-top: 10px;">Sign Up</button>
            </form>
            <p>Already have an account? <a href="login.php">Login</a></p>
        </div>
    </div>
</body>
</html>
