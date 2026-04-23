<?php
session_start();
include '../model/config.php'; // Ensure correct connection to the database

// Get logged-in user ID
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];

    try {
        // Query to get username and score using JOIN
        $sql = "SELECT u.username, s.score 
                FROM users u
                LEFT JOIN score s ON u.id = s.user_id
                WHERE u.id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $stmt->bind_result($username, $score);
        $stmt->fetch();
        $stmt->close();
    } catch (mysqli_sql_exception $e) {
        die("Database error: " . $e->getMessage());
    }
} else {
    // Redirect to login if not logged in
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NameGlow - Profile</title>
    <link rel="stylesheet" href="../assest/css/dashboard.css">
</head>
<body>
    <nav class="navbar">
        <div class="logo">NameGlow</div>
        <button onclick="location.href='dashboard.php'" class="btn">Dashboard</button>
    </nav>

    <div class="container dashboard">
        <div id="profile" class="tab" style="display: block; width: 100%;">
            <div class="tab-content" style="margin-top: 2rem;">
                <h2>Profile</h2><br><br>
                <div class="profile-info">
                    <p>Username: <?php echo htmlspecialchars($username); ?></p><br>
                    <p>Total Score: <?php echo htmlspecialchars($score !== null ? $score : 0); ?></p><br>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
