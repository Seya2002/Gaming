<?php
include '../controller/loginhandler.php';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>NameGlow - Login</title>
    <link rel="stylesheet" href="../assest/css/login.css">
</head>
<body>
    <nav class="navbar"><div class="logo">NameGlow</div></nav>

    <div class="container">
        <div class="auth-card">
            <h2 >Login</h2>
            <form action="../controller/loginhandler.php" method="POST">
                <input type="text" name="username" placeholder="Username" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit" class="btn" style="margin-top: 10px;">Login</button>
            </form>
            <p>Don't have an account? <a href="signup.php">Sign Up</a></p>
        </div>
    </div>
</body>
</html>
