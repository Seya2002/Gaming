<?php
session_start();
include '../model/config.php';

if (isset($_SESSION['user_id'])) {
    $userId = $_SESSION['user_id'];

    $stmt = $conn->prepare("SELECT score FROM scores WHERE user_id = ?");
    $stmt->execute([$userId]);
    $score = $stmt->fetchColumn();

    echo json_encode(['score' => $score]);
} else {
    echo json_encode(['error' => 'User not logged in']);
}
?>
