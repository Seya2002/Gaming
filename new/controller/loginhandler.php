<?php
session_start();
include '../model/config.php';  // Make sure this file contains your mysqli connection setup

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (!empty($username) && !empty($password)) {
        try {
            // Correct query using `?` placeholder for `mysqli`
            $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE username = ?");
            $stmt->bind_param("s", $username); // Bind the username to the placeholder

            $stmt->execute();
            $result = $stmt->get_result();  // Use get_result() to fetch the result set
            $user = $result->fetch_assoc();  // Fetch associative array

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                header("Location: ../view/dashboard.php");
                exit();
            } else {
                echo "<script>alert('Invalid username or password!');window.location.href='../view/login.php';</script>";
            }
        } catch (mysqli_sql_exception $e) {
            die("Database error: " . $e->getMessage());
        }
    } else {
        echo "<script>alert('All fields are required!');window.location.href='../view/login.php';</script>";
    }
}
?>
