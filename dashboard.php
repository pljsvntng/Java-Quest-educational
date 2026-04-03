<?php
session_start();
require 'db.php';

// --- AUTO FIX DATABASE ---
// This safely adds the tracking columns to your database if they are missing
try { $pdo->exec("ALTER TABLE progress ADD COLUMN high_score INT DEFAULT 0 AFTER current_score"); } catch(Exception $e) {}
try { $pdo->exec("ALTER TABLE progress ADD COLUMN max_level INT DEFAULT 1 AFTER current_level"); } catch(Exception $e) {}
// -------------------------

// Pull the highest scores and levels ever achieved by users
$stmt = $pdo->query("
    SELECT 
        u.username, 
        GREATEST(p.max_level, p.current_level) as top_level, 
        GREATEST(p.high_score, p.current_score) as top_score 
    FROM progress p
    JOIN users u ON p.user_id = u.id
    WHERE u.role = 'user'
    ORDER BY top_score DESC, top_level DESC
    LIMIT 10
");
$top_players = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Java Quest - Leaderboard</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .mythical-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: #0d001a;
            border: 4px solid #9933FF;
            box-shadow: 6px 6px 0px #000000;
        }
        .mythical-table th, .mythical-table td {
            padding: 15px;
            text-align: center;
            border-bottom: 2px solid #331a4d;
            font-size: 1.2rem;
        }
        .mythical-table th {
            background-color: #9933FF;
            color: #0d001a;
            font-size: 1.5rem;
            text-transform: uppercase;
        }
        .mythical-table td {
            color: #cc99ff;
        }
        
        .rank-1 td { background-color: rgba(255, 215, 0, 0.15); color: #ffd700; font-weight: bold; } /* Gold */
        .rank-2 td { background-color: rgba(192, 192, 192, 0.15); color: #e5e7eb; font-weight: bold; } /* Silver */
        .rank-3 td { background-color: rgba(205, 127, 50, 0.15); color: #fed7aa; font-weight: bold; } /* Bronze */
        
        .title-text { color: #ff99ff; text-shadow: 2px 2px 0px #000000; margin-bottom: 5px; }
        .subtitle-text { text-align: center; color: #cc99ff; font-size: 1.2rem; margin-top: 0; margin-bottom: 30px; }
    </style>
</head>
<body class="mythical-body mythical-theme jersey-10-regular">

<div class="container">
    <div class="screen">
        <h1 class="title-text">🏆 Hall of Fame 🏆</h1>
        <p class="subtitle-text">Top Java Masters</p>

        <table class="mythical-table">
            <thead>
                <tr>
                    <th>Rank</th>
                    <th>Player</th>
                    <th>Level</th>
                    <th>Score</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($top_players) > 0): ?>
                    <?php $rank = 1; foreach ($top_players as $player): ?>
                        <?php 
                            $rowClass = '';
                            if ($rank == 1) $rowClass = 'rank-1';
                            elseif ($rank == 2) $rowClass = 'rank-2';
                            elseif ($rank == 3) $rowClass = 'rank-3';
                        ?>
                        <tr class="<?= $rowClass ?>">
                            <td style="font-weight: bold;">#<?= $rank++ ?></td>
                            <td style="text-transform: uppercase;"><?= htmlspecialchars($player['username']) ?></td>
                            <td><?= $player['top_level'] ?></td>
                            <td><?= $player['top_score'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" style="text-align:center; padding: 30px;">No scores yet. Be the first to conquer the quest!</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <div style="margin-top: 40px; display: flex; justify-content: center;">
            <a href="index.php" class="btn" style="text-decoration:none; padding: 15px 40px; font-size: 1.5rem;">Back to Main Menu</a>
        </div>
    </div>
</div>

</body>
</html>