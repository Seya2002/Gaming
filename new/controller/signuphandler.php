<?php
include '../model/config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $confirmPassword = trim($_POST['confirmPassword']);

    if (!empty($username) && !empty($password) && !empty($confirmPassword)) {
        if ($password === $confirmPassword) {
            try {
                // Check if username exists
                $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
                $stmt->bind_param("s", $username); // "s" for string

                $stmt->execute();
                $stmt->store_result();

                if ($stmt->num_rows > 0) {
                    echo "<script>alert('Username already exists!');window.location.href='../view/signup.php';</script>";
                    exit();
                }

                // Hash the password
                $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

                // Insert user
                $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
                $stmt->bind_param("ss", $username, $hashedPassword); // "ss" for two strings

                if ($stmt->execute()) {
                    echo "<script>alert('Registration successful! Please login.');window.location.href='../view/login.php';</script>";
                } else {
                    echo "<script>alert('Registration failed, try again!');window.location.href='../view/signup.php';</script>";
                }
            } catch (mysqli_sql_exception $e) {
                die("Database error: " . $e->getMessage());
            }
        } else {
            echo "<script>alert('Passwords do not match!');window.location.href='../view/signup.php';</script>";
        }
    } else {
        echo "<script>alert('All fields are required!');window.location.href='../view/signup.php';</script>";
    }
}
?>
