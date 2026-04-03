<?php
session_start();
// Ensure the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Java Quest - Game</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .hud-bar {
            display: flex; 
            justify-content: space-between; 
            align-items: center;
            border-bottom: 2px solid #9933FF; 
            padding-bottom: 15px; 
            margin-bottom: 25px;
            font-size: 1.5rem;
            text-transform: uppercase;
        }
        .hud-level { color: #ff99ff; text-shadow: 2px 2px 0px #000000; }
        .hud-score { color: #ffd700; text-shadow: 2px 2px 0px #000000; }
        .hud-lives { font-size: 1.2rem; }
        
        #timer-display.warning {
            color: #ef4444 !important;
            border-color: #ef4444;
            animation: pulse 1s infinite;
        }
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.02); }
            100% { transform: scale(1); }
        }
    </style>
</head>
<body class="mythical-body mythical-theme jersey-10-regular">

<div class="container">
    <div class="screen" id="quiz-card">
        
        <div class="hud-bar">
            <span class="hud-level">⭐ Lvl: <span id="level-display">1</span></span>
            <span class="hud-score">🏆 Score: <span id="score-display">0</span></span>
            <span class="hud-lives" id="lives-display">❤️❤️❤️</span>
        </div>

        <div class="timer" id="timer-display">
            Time: 15s
        </div>

        <div class="question-header">
            <h2 class="question-title" id="question-text">Loading your quest...</h2>
        </div>

        <div class="options" id="quiz-area">
            <button class="option-btn" id="btn-a" onclick="submitAnswer('a')">A. </button>
            <button class="option-btn" id="btn-b" onclick="submitAnswer('b')">B. </button>
            <button class="option-btn" id="btn-c" onclick="submitAnswer('c')">C. </button>
            <button class="option-btn" id="btn-d" onclick="submitAnswer('d')">D. </button>
        </div>

        <div id="feedback-msg" style="text-align: center; font-size: 1.5rem; margin-top: 15px; text-shadow: 2px 2px 0px #000000;"></div>

        <div style="text-align: center; margin-top: 30px;" class="timer-container">
            <a href="dashboard.php" class="btn" style="background-color: #331a4d; font-size: 1.2rem; padding: 10px 20px;">⛺ Flee to Camp (Save & Quit)</a>
        </div>

    </div>
</div>

<script src="../js/script.js"></script>

</body>
</html>