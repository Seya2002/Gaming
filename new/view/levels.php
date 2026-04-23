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
    <title>NameGlow - Levels</title>
    <link rel="stylesheet" href="../assest/css/dashboard.css">
</head>
<body>
    <nav class="navbar">
        <div class="logo">NameGlow</div>
        <button onclick="location.href='dashboard.php'" class="btn">Dashboard</button>
    </nav>

    <div class="container dashboard">
        <div id="levels" class="tab" style="display: block; width: 100%;">
            <div class="tab-content" style="margin-top: 2rem;">
                <h2>Levels</h2><br><br>
                <div class="levels-grid">
                    <div class="level-card">
                        <h3>Level 1</h3>
                        <button class="btn" onclick="location.href='game.php?level=1'">Play Again</button>
                    </div>
                    <div class="level-card">
                        <h3>Level 2</h3>
                        <button class="btn" onclick="location.href='game.php?level=2'">Play Again</button>
                    </div>
                    <div class="level-card">
                        <h3>Level 3</h3>
                        <button class="btn" onclick="location.href='game.php?level=3'">Play Again</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>