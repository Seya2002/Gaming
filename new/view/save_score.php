<?php
session_start();
include '../model/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id']; // Assuming user is logged in and session holds user ID
    $score = intval($_POST['score']);

    if ($user_id && $score >= 0) {
        // Check if user already has a score
        $result = $conn->query("SELECT * FROM scores WHERE user_id = '$user_id'");
        
        if ($result->num_rows > 0) {
            // Update score if already exists
            $conn->query("UPDATE scores SET score = score + '$score' WHERE user_id = '$user_id'");
        } else {
            // Insert new score
            $conn->query("INSERT INTO scores (user_id, score) VALUES ('$user_id', '$score')");
        }

        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid user or score']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}

$conn->close();
?>
