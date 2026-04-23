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
    <title>NameGlow - Banana Game</title>
    <link rel="stylesheet" href="../assest/css/dashboard.css">
    <style>
        .container {
            padding: 2rem;
            text-align: center;
        }

        .game-result {
            font-size: 2rem;
            margin: 2rem 0;
        }

        .score-display {
            color: var(--neon-primary);
            font-size: 1.5rem;
        }

        .game-container {
            margin: 2rem 0;
            padding: 1rem;
            border: 2px solid var(--neon-primary);
            border-radius: 10px;
            background-color: #f9f9f9;
        }

        .game-question {
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }

        .game-image {
            max-width: 100%;
            height: auto;
            border-radius: 10px;
            margin-bottom: 1rem;
        }

        .game-input {
            padding: 0.5rem;
            font-size: 1rem;
            border: 1px solid #ccc;
            border-radius: 5px;
            margin-right: 0.5rem;
        }

        .game-button {
            padding: 0.5rem 1rem;
            font-size: 1rem;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            background-color: var(--neon-primary);
            color: white;
            transition: background-color 0.3s ease;
        }

        .game-button:hover {
            background-color: var(--neon-secondary);
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="logo">NameGlow</div>
        <button onclick="location.href='dashboard.php'" class="btn">Dashboard</button>
    </nav>

    <div class="container">
        <div class="game-result" id="gameResult"></div>
        <div class="score-display">
            <span id="finalScore"></span>
        </div>
        <!-- Banana Game Container -->
        <div class="game-container">
            <!-- Display an image -->
            <img src="https://source.unsplash.com/400x300/?banana" alt="Game Image" class="game-image" id="gameImage">
            <div class="game-question" id="gameQuestion">Loading question...</div>
            <input type="text" class="game-input" id="gameInput" placeholder="Your answer">
            <button class="game-button" onclick="checkAnswer()">Submit</button>
        </div>
    </div>

    <script>
        let currentScore = 0;
        let currentQuestion = null;

        // Fetch a new question from the Banana API
        async function fetchQuestion() {
            try {
                const response = await fetch('https://marcconrad.com/uob/banana/api.php');
                const data = await response.json();
                currentQuestion = data;
                document.getElementById('gameImage').src = data.question; // Update image dynamically
            } catch (error) {
                console.error('Error fetching question:', error);
                document.getElementById('gameQuestion').textContent = 'Failed to load question. Please try again.';
            }
        }

        // Check the user's answer
        function checkAnswer() {
            const userAnswer = document.getElementById('gameInput').value.trim();
            if (!userAnswer) {
                alert('Please enter an answer!');
                return;
            }

            if (userAnswer == currentQuestion.solution) {
                currentScore += 1;
                document.getElementById('finalScore').textContent = currentScore;
                document.getElementById('gameResult').textContent = '🎉 Correct! 🎉';
                // Regain one heart in the puzzle game
                window.opener.postMessage({ type: 'regainHeart' }, '*');
                window.close(); // Close the banana game window
            } else {
                document.getElementById('gameResult').textContent = '💔 Incorrect! Game Over!';
                // End the game and redirect to the dashboard
                setTimeout(() => {
                    window.location.href = 'dashboard.php'; // Redirect to dashboard
                });
            }

            // Clear input field after submission
            document.getElementById('gameInput').value = '';
        }

        // Initialize the game
        fetchQuestion();
    </script>
</body>
</html>