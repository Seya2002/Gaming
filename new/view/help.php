<?php
session_start();

if(!isset($_SESSION['user_id'])){
    die("user not logged in");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NameGlow - Help</title>
    <link rel="stylesheet" href="../assest/css/dashboard.css">
</head>
<body>
    <nav class="navbar">
        <div class="logo">NameGlow</div>
        <button onclick="location.href='dashboard.php'" class="btn">Dashboard</button>
    </nav>

    <div class="container dashboard">
        <div id="help" class="tab" style="display: block; width: 100%;">
            <div class="tab-content" style="margin-top: 2rem;">
                <h2>Help & Support</h2><br><br>
                <p>How to play: Select letters to form words matching the picture clues!</p>
                <p>Game Rules:</p>
                <ul class="leaderboard-list">
                    <li class="leaderboard-item">1. Each level has a time limit</li>
                    <li class="leaderboard-item">2. Earn bonus points for quick solutions</li>
                    <li class="leaderboard-item">3. Unlock new levels as you progress</li>
                </ul>
            </div>
        </div>
    </div>
</body>
</html>