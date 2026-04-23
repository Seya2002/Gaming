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
    <title>Leaderboard</title>
    <link rel="stylesheet" href="../assest/css/leaderboard.css">
</head>
<body>
<nav class="navbar">
        <div class="logo">NameGlow</div>
        <button onclick="location.href='dashboard.php'" class="btn">Dashboard</button>
    </nav>
    <h1 style="position: absolute;
    bottom: 471px;
    color: purple;">Leaderboard  </h1>
    <?php
    include '../model/config.php'; // Include the MySQLi connection

    $result = $conn->query("SELECT u.username, s.score FROM users u JOIN scores s ON u.id = s.user_id ORDER BY s.score DESC LIMIT 10");

    if ($result->num_rows > 0) {
        echo "<table border='1'>
                <tr>
                    <th>Rank</th>
                    <th>Username</th>
                    <th>Score</th>
                </tr>";
        
        $rank = 1;
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$rank}</td>
                    <td>{$row['username']}</td>
                    <td>{$row['score']}</td>
                  </tr>";
            $rank++;
        }
        echo "</table>";
    } else {
        echo "<p class='no-scores'>No scores available.</p>";
    }

    $conn->close(); // Close the connection
    ?>
</body>
</html>
