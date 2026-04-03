<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_question'])) {
    $level = (int)$_POST['level'];
    $q_text = trim($_POST['question_text']);
    $a = trim($_POST['choice_a']);
    $b = trim($_POST['choice_b']);
    $c = trim($_POST['choice_c']);
    $d = trim($_POST['choice_d']);
    $correct = strtolower(trim($_POST['correct_choice']));

    $stmt = $pdo->prepare("INSERT INTO questions (level, question_text, choice_a, choice_b, choice_c, choice_d, correct_choice) VALUES (?, ?, ?, ?, ?, ?, ?)");
    if ($stmt->execute([$level, $q_text, $a, $b, $c, $d, $correct])) {
        $message = "Question added successfully!";
    } else {
        $message = "Failed to add question.";
    }
}

$stmt = $pdo->query("SELECT * FROM questions ORDER BY level ASC, id DESC");
$questions = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Java Quest - Admin</title>
    <link rel="stylesheet" href="../css/style.css">
    
    <style>
        input[type="number"], textarea, select {
            width: 100%;
            padding: 15px;
            background-color: #331a4d; /* Matches mythical input bg */
            border: 2px solid #9933FF;
            color: #cc99ff;
            font-size: 16px;
            font-family: 'Jersey 10', sans-serif;
            transition: all 0.1s ease;
            box-shadow: 4px 4px 0px #000000;
            border-radius: 0;
            margin-bottom: 15px;
            box-sizing: border-box;
        }
        input[type="number"]:focus, textarea:focus, select:focus, input[type="text"]:focus {
            outline: none;
            border-color: #ff99ff;
        }
        
        /* Admin Table Retro Styling */
        .admin-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            background: #0d001a;
            border: 2px solid #9933FF;
            box-shadow: 4px 4px 0px #000000;
        }
        .admin-table th, .admin-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #9933FF;
        }
        .admin-table th {
            background-color: #9933FF;
            color: #0d001a;
            font-size: 1.2rem;
            text-transform: uppercase;
        }
        .admin-table td {
            color: #cc99ff;
        }
    </style>
</head>
<body class="mythical-body mythical-theme jersey-10-regular"> 
    <div class="container">
        <div class="screen">
            <h1>⚙️ Admin Control Panel</h1>
            
            <div style="margin-bottom: 20px; display: flex; justify-content: center;">
                <a href="index.php" class="btn" style="text-decoration: none;">&larr; Back to Home</a>
            </div>

            <?php if ($message): ?>
                <div class="fastest-player" style="margin-bottom: 20px;">
                    <?= htmlspecialchars($message) ?>
                </div>
            <?php endif; ?>

            <div class="leaderboard" style="padding: 30px;">
                <h2 style="margin-top: 0;">Add New Question</h2>
                <form method="POST" action="admin.php">
                    <input type="number" name="level" placeholder="Difficulty Level (e.g., 1, 2, 3)" required min="1">
                    <textarea name="question_text" placeholder="Question Text" required rows="3"></textarea>
            <div style="width: 100%;">
                    <input type="text" name="choice_a" placeholder="Choice A" required 
                        value="<?= isset($edit_q['choice_a']) ? htmlspecialchars($edit_q['choice_a']) : '' ?>" 
                        style="background-color: #331a4d; color: #cc99ff; border: 2px solid #9933FF; box-sizing: border-box !important; width: 100%; display: block; margin-bottom: 15px; padding: 15px;">
    
                    <input type="text" name="choice_b" placeholder="Choice B" required 
                        value="<?= isset($edit_q['choice_b']) ? htmlspecialchars($edit_q['choice_b']) : '' ?>" 
                        style="background-color: #331a4d; color: #cc99ff; border: 2px solid #9933FF; box-sizing: border-box !important; width: 100%; display: block; margin-bottom: 15px; padding: 15px;">
    
                    <input type="text" name="choice_c" placeholder="Choice C" required 
                        value="<?= isset($edit_q['choice_c']) ? htmlspecialchars($edit_q['choice_c']) : '' ?>" 
                        style="background-color: #331a4d; color: #cc99ff; border: 2px solid #9933FF; box-sizing: border-box !important; width: 100%; display: block; margin-bottom: 15px; padding: 15px;">
    
                    <input type="text" name="choice_d" placeholder="Choice D" required 
                        value="<?= isset($edit_q['choice_d']) ? htmlspecialchars($edit_q['choice_d']) : '' ?>" 
                        style="background-color: #331a4d; color: #cc99ff; border: 2px solid #9933FF; box-sizing: border-box !important; width: 100%; display: block; margin-bottom: 15px; padding: 15px;">
            </div>
                    
                    <select name="correct_choice" required>
                        <option value="">Select Correct Choice</option>
                        <option value="a">A</option>
                        <option value="b">B</option>
                        <option value="c">C</option>
                        <option value="d">D</option>
                    </select>
                    
                    <button type="submit" name="add_question" class="btn btn-full">Save Question</button>
                </form>
            </div>

            <h2 style="margin-top: 40px;">Question Database (<?= count($questions) ?>)</h2>
            <div style="overflow-x: auto;">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Lvl</th>
                            <th>Question</th>
                            <th>Answer</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($questions as $q): ?>
                            <tr>
                                <td><?= $q['level'] ?></td>
                                <td><?= htmlspecialchars($q['question_text']) ?></td>
                                <td style="font-weight: bold; color: #ff99ff;"><?= strtoupper($q['correct_choice']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>