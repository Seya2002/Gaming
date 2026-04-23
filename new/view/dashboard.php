<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NameGlow - Dashboard</title>
    <link rel="stylesheet" href="../assest/css/dashboard.css">
</head>
<body>
    <nav class="navbar">
        <div class="logo">NameGlow</div>
        <button onclick="location.href='game.html'" class="btn">Play Now</button>
    </nav>

    <div class="container dashboard">
        <div class="sidebar">
           <h1 style="text-align:center">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>
           <!-- In dashboard.html sidebar section -->
          <button class="btn tab-button" onclick="location.href='profile.php'">Profile</button>
          <button class="btn tab-button" onclick="location.href='levels.php'">Levels</button>
          <button class="btn tab-button" onclick="location.href='leaderboard.php'">Leaderboard</button>
          <button class="btn tab-button" onclick="location.href='help.php'">Help</button>
          <button class="btn tab-button" ><a href="logout.php">Logout</a></button>
        </div>

          

</body>
</html>