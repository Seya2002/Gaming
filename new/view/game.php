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
    <title>NameGlow Puzzle</title>
    <link rel="stylesheet" href="../assest/css/game.css">
    <style>
        /* Additional CSS for Game Over Message */
        .game-over-message {
            display: none;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: white;
            padding: 20px;
            border: 2px solid #ccc;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            text-align: center;
            z-index: 1000;
        }
        .game-over-message button {
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        .game-over-message button:hover {
            background-color: #45a049;
        }

        /* Disabled Button Style */
        #submitBtn:disabled {
            background-color: #ccc;
            cursor: not-allowed;
        }
        .puzzle-grid {
            grid-template-columns: repeat(15, 1fr);
        }
    </style>
</head>
<body>
    <header class="game-header">
        <div class="logo">NameGlow</div>
        <div class="game-info">
            <div class="stats-container">
                <span>Level: <span id="currentLevel">1</span></span>
                <span>Round: <span id="currentRound">1</span></span>
                <span>Score: <span id="score">0</span></span>
                <span>Time: <span id="timer">60</span>s</span>
                <span>Hearts: <span id="hearts">❤️❤️❤️</span></span>
            </div>
        </div>
        <button class="dashboard-btn" onclick="location.href='dashboard.php'">Dashboard</button>
    </header>

    <div class="game-container">
        <div class="image-section" id="imageContainer"></div>
        <div class="puzzle-section">
            <div class="puzzle-grid" id="puzzleGrid"></div>
            <button class="btn" id="submitBtn" disabled>Submit Answer</button>
        </div>
    </div>

    <!-- Game Over Message -->
    <div id="gameOverMessage" class="game-over-message">
        <p>Game is over! Get one chance to play this game.</p>
        <button onclick="redirectToBanana()">Play</button>
    </div>

    <script>
        // Game Configuration
        const LEVEL_CONFIG = {
            1: {
                rounds: 3,
                imagesPerRound: 1,
                words: ['APPLE', 'BALL', 'BANANA', 'HOME', 'GIRL', 'BIRD'],
                selectedWords: []
            },
            2: {
                rounds: 3,
                imagesPerRound: 2,
                combinations: [
                    { parts: ['CUP', 'CAKE'], target: 'CUPCAKE' },
                    { parts: ['RAIN', 'BOW'], target: 'RAINBOW' },
                    { parts: ['SNOW', 'MAN'], target: 'SNOWMAN' },
                    { parts: ['SUN', 'FLOWER'], target: 'SUNFLOWER' },
                    { parts: ['TOOTH', 'BRUSH'], target: 'TOOTHBRUSH' },
                    { parts: ['BASKET', 'BALL'], target: 'BASKETBALL' }
                ]
            },
            3: {
                rounds: 3,
                imagesPerRound: 3,
                combinations: [
                    { parts: ['BUTTER', 'FLY', 'NET'], target: 'BUTTERFLYNET' },
                    { parts: ['ICE', 'CREAM', 'CONE'], target: 'ICECREAMCONE' },
                    { parts: ['RAIN', 'BOW', 'TREE'], target: 'RAINBOWTREE' },
                    { parts: ['TREE', 'HOUSE', 'LADDER'], target: 'TREEHOUSELADDER' },
                    { parts: ['WATER', 'FALL', 'ROCK'], target: 'WATERFALLROCK' },
                    { parts: ['CLOCK', 'TOWER', 'BELL'], target: 'CLOCKTOWERBELL' }
                ]
            }
        };

        // Game State
        let currentLevel = 1;
        let currentRound = 1;
        let score = 0;
        let timeLeft = 60;
        let hearts = 3;
        let timerInterval;
        let selectedLetters = [];
        let targetWord = '';
        let bananaGamePlayed = { 1: false, 2: false, 3: false }; // Track Banana game played per level

        // DOM Elements
        const puzzleGrid = document.getElementById('puzzleGrid');
        const imageContainer = document.getElementById('imageContainer');
        const gameOverMessage = document.getElementById('gameOverMessage');
        const submitBtn = document.getElementById('submitBtn');

        // Initialize Game
        function initGame(level) {
            currentLevel = level; // Set the current level
            currentRound = 1; // Reset the round to 1
            const config = LEVEL_CONFIG[currentLevel];
            
            if (currentLevel === 1) {
                config.selectedWords = [...config.words].sort(() => Math.random() - 0.5).slice(0, 3);
            }
            
            initRound();
        }

        // Initialize Round
        function initRound() {
            resetTimer();
            const config = LEVEL_CONFIG[currentLevel];
            let targetData;

            if (currentLevel === 1) {
                targetWord = config.selectedWords[currentRound - 1];
                loadImages([targetWord]);
            } else {
                targetData = config.combinations[Math.floor(Math.random() * config.combinations.length)];
                targetWord = targetData.target;
                loadImages(targetData.parts);
            }

            generatePuzzleGrid();
            startTimer();
            updateGameInfo();
        }

        // Generate Puzzle Grid
        function generatePuzzleGrid() {
            puzzleGrid.innerHTML = '';
            const gridSize = 15;
            const letters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
            const isVertical = Math.random() < 0.5;
            const startPos = Math.floor(Math.random() * (gridSize - targetWord.length));

            for (let i = 0; i < gridSize; i++) {
                for (let j = 0; j < gridSize; j++) {
                    const cell = document.createElement('div');
                    cell.className = 'letter-cell';
                    
                    if ((isVertical && j === startPos && i < targetWord.length) || 
                        (!isVertical && i === startPos && j < targetWord.length)) {
                        cell.textContent = targetWord[isVertical ? i : j];
                        cell.dataset.isTarget = 'true';
                    } else {
                        cell.textContent = letters[Math.floor(Math.random() * letters.length)];
                    }
                    
                    cell.addEventListener('click', () => toggleCell(cell));
                    puzzleGrid.appendChild(cell);
                }
            }
        }

        // Cell Selection
        function toggleCell(cell) {
            if (!cell.classList.contains('selected') && selectedLetters.length < targetWord.length) {
                cell.classList.add('selected');
                selectedLetters.push(cell);
            } else {
                cell.classList.remove('selected');
                selectedLetters = selectedLetters.filter(c => c !== cell);
            }

            // Enable or disable the submit button based on selected letters
            submitBtn.disabled = selectedLetters.length === 0;
        }

        // Check Answer
        function checkAnswer() {
            const answer = selectedLetters.map(c => c.textContent).join('');
            if (answer === targetWord) {
                const timeBonus = timeLeft > (60 / 2) ? 100 : 50;
                score += timeBonus;
                document.getElementById('score').textContent = score;
                selectedLetters.forEach(c => c.classList.add('correct'));
                setTimeout(nextRound, 1000);
            } else {
                loseHeart();
            }
            selectedLetters.forEach(c => c.classList.remove('selected'));
            selectedLetters = [];
            submitBtn.disabled = true; // Disable button after submission
        }

        // Game Flow
        function nextRound() {
            currentRound++;
            const config = LEVEL_CONFIG[currentLevel];
            
            if (currentRound > config.rounds) {
                currentLevel++;
                currentRound = 1;
                if (currentLevel > 3) {
                    endGame(true);
                    return;
                }
                bananaGamePlayed[currentLevel] = false; // Reset Banana game tracking for the new level
            }
            
            initRound();
        }

        // Heart System
        function loseHeart() {
    hearts--;
    updateHeartsDisplay();

    if (hearts <= 0) {
        if (!bananaGamePlayed[currentLevel]) {
            showGameOver(); // Show the "Play Banana API Game" message
            bananaGamePlayed[currentLevel] = true; // Mark Banana game as played for this level
        } else {
            // Store score in database before redirecting
            saveScore(score)
                .then(() => {
                    alert(`Game Over! Score: ${score}`);
                    window.location.href = 'dashboard.php'; // Redirect to dashboard after saving
                })
                .catch(error => {
                    console.error('Error saving score:', error);
                    alert('Failed to save score!');
                });
        }
    } else {
        initRound();
    }
}

function saveScore(score) {
    return new Promise((resolve, reject) => {
        fetch('save_score.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: `score=${score}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                resolve();
            } else {
                reject(data.message);
            }
        })
        .catch(error => reject(error));
    });
}


        // Show Game Over Message
        function showGameOver() {
            gameOverMessage.style.display = 'block';
            resetTimer();
        }

        // Redirect to banana.php
        function redirectToBanana() {
            window.open('banana.php', '_blank');
        }

        // Timer Functions
        function startTimer() {
            timeLeft = 60;
            document.getElementById('timer').textContent = timeLeft;
            timerInterval = setInterval(() => {
                timeLeft--;
                document.getElementById('timer').textContent = timeLeft;
                if (timeLeft <= 0) {
                    clearInterval(timerInterval);
                    if (selectedLetters.length < targetWord.length) {
                        // Time ran out before selecting all letters
                        alert('Time is up! You will be redirected to the Banana API game.');
                        redirectToBanana();
                    } else {
                        loseHeart(); // Time ran out after selecting letters
                    }
                }
            }, 1000);
        }

        function resetTimer() {
            clearInterval(timerInterval);
        }

        // Helper Functions
        function loadImages(parts) {
            imageContainer.innerHTML = parts
                .map(part => `<img src="../assest/images/${part.toLowerCase()}.jpg" class="puzzle-image" alt="${part}">`)
                .join('');
        }

        function updateGameInfo() {
            document.getElementById('currentLevel').textContent = currentLevel;
            document.getElementById('currentRound').textContent = currentRound;
        }

        function updateHeartsDisplay() {
            document.getElementById('hearts').textContent = '❤️'.repeat(hearts);
        }

        function endGame(success) {
            clearInterval(timerInterval);
            alert(success ? `Congratulations! Final Score: ${score}` : `Game Over! Score: ${score}`);
            submitScoreToLeaderboard();
            resetGameState();
        }
        

        function resetGameState() {
            currentLevel = 1;
            currentRound = 1;
            score = 0;
            hearts = 3;
            bananaGamePlayed = { 1: false, 2: false, 3: false }; // Reset Banana game tracking
            updateGameInfo();
            updateHeartsDisplay();
            initGame(currentLevel);
        }

        // Listen for messages from banana.html
        window.addEventListener('message', (event) => {
            if (event.data.type === 'regainHeart') {
                if (hearts < 3) hearts++; // Regain one heart
                updateHeartsDisplay();
                gameOverMessage.style.display = 'none'; // Hide the game-over message
                resetTimer(); // Reset the timer
                startTimer(); // Start the timer again
            } else if (event.data.type === 'gameOver') {
                endGame(false); // End the game
            }
        });

        // Event Listeners
        submitBtn.addEventListener('click', checkAnswer);

        // Start Game with the selected level
        const urlParams = new URLSearchParams(window.location.search);
        const level = parseInt(urlParams.get('level')) || 1; // Default to Level 1
        initGame(level);
    </script>
</body>
</html>