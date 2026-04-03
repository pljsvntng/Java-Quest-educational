<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Java Quest - Welcome</title>
    <link rel="stylesheet" href="../css/style.css"> 
    <style>
        /* Special formatting for the index page hero section */
        .hero-title {
            color: #ff99ff;
            text-shadow: 4px 4px 0px #000000;
            font-size: 3.5rem;
            margin-bottom: 10px;
        }
        .hero-subtitle {
            color: #cc99ff;
            margin-top: 0;
            margin-bottom: 30px;
            text-shadow: 2px 2px 0px #000000;
        }
        .hero-description {
            font-size: 1.3rem; 
            line-height: 1.5; 
            color: #cc99ff;
            max-width: 600px;
            margin: 0 auto;
        }
        
        /* 8-bit Blocky Feature List */
        .feature-list {
            list-style: none;
            padding: 0;
            margin: 30px auto;
            text-align: left;
            display: inline-block;
        }
        .feature-list li {
            background: #0d001a;
            border: 2px solid #9933FF;
            padding: 15px 20px;
            margin-bottom: 12px;
            box-shadow: 4px 4px 0px #000000;
            color: #cc99ff;
            font-size: 1.2rem;
            transition: transform 0.1s ease;
        }
        .feature-list li:hover {
            transform: translate(2px, 2px);
            box-shadow: 2px 2px 0px #000000;
        }
        .feature-list li strong {
            color: #ff99ff;
        }

        /* Stack buttons neatly */
        .btn-group {
            display: flex;
            flex-direction: column;
            gap: 15px;
            max-width: 400px;
            margin: 0 auto;
        }
    </style>
</head>
<body class="mythical-body mythical-theme jersey-10-regular">

<div class="container">
    <div class="screen" style="text-align: center;">
        
        <h1 class="hero-title">☕ Java Quest</h1>
        <h2 class="hero-subtitle">Code Master Challenge</h2>
        
        <p class="hero-description">
            Embark on an epic journey to master Java programming. Test your knowledge, beat the clock, and climb to the top of the global rankings!
        </p>

        <ul class="feature-list">
            <li>🚀 <strong>Scale the Ranks:</strong> Questions adapt from Easy to Hard.</li>
            <li>⏱️ <strong>Beat the Clock:</strong> 15 seconds per question.</li>
            <li>❤️ <strong>Survival Mode:</strong> 3 strikes and you're out.</li>
            <li>🏆 <strong>Compete:</strong> Real-time global leaderboard.</li>
        </ul>

        <div class="btn-group">
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="game.php" class="btn">▶️ Resume Journey</a>
                
                <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                    <a href="admin.php" class="btn" style="background-color: #e74c3c;">⚙️ Admin Panel</a>
                <?php endif; ?>
                
            <?php else: ?>
                <a href="login.php" class="btn">Play Now (Login / Register)</a>
            <?php endif; ?>
            
            <a href="dashboard.php" class="btn" style="background-color: #331a4d;">🏆 View Leaderboard</a>
            
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="logout.php" class="btn" style="background: transparent; border: 2px dashed #9933FF; color: #ff99ff; box-shadow: none;">🚪 Log Out</a>
            <?php endif; ?>
        </div>

    </div>
</div>

</body>
</html>