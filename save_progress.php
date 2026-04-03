<?php
// save_progress.php
session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_SESSION['user_id'])) {
    echo json_encode(["error" => "Unauthorized access"]);
    exit;
}

$user_id = $_SESSION['user_id'];
$user_answer = strtolower(trim($_POST['answer'])); 
$question_id = $_SESSION['current_question_id'] ?? null;

if (!$question_id) {
    echo json_encode(["error" => "No active question"]);
    exit;
}

$stmt = $pdo->prepare("SELECT correct_choice FROM questions WHERE id = ?");
$stmt->execute([$question_id]);
$question = $stmt->fetch();

$is_correct = ($user_answer === strtolower($question['correct_choice']));

if ($is_correct) {
    // 1. Get current stats
    $stmt = $pdo->prepare("SELECT current_score, current_level, high_score, max_level FROM progress WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $prog = $stmt->fetch();
    
    // 2. Calculate new score and level
    $new_score = $prog['current_score'] + 10;
    $new_level = $prog['current_level'];
    if ($new_score % 50 === 0 && $new_score > 0) { // Level up every 50 points
        $new_level += 1;
    }
    
    // 3. Determine if this is a new ALL-TIME record!
    $high_score = max($new_score, (int)$prog['high_score']);
    $max_level = max($new_level, (int)$prog['max_level']);

    // 4. Save everything to the database
    $updateStmt = $pdo->prepare("
        UPDATE progress 
        SET current_score = ?, 
            current_level = ?,
            high_score = ?,
            max_level = ?
        WHERE user_id = ?
    ");
    $updateStmt->execute([$new_score, $new_level, $high_score, $max_level, $user_id]);
    
    echo json_encode([
        "correct" => true,
        "new_score" => $new_score,
        "new_level" => $new_level
    ]);
} else {
    // Wrong answer: Deduct a life
    $stmt = $pdo->prepare("SELECT lives FROM progress WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $current_lives = $stmt->fetchColumn();
    $new_lives = $current_lives - 1;

    if ($new_lives <= 0) {
        // GAME OVER: Reset active level and score, but leave high_score and max_level untouched!
        $resetStmt = $pdo->prepare("UPDATE progress SET current_level = 1, current_score = 0, lives = 3 WHERE user_id = ?");
        $resetStmt->execute([$user_id]);
        
        echo json_encode(["correct" => false, "game_over" => true]);
    } else {
        // Just deduct a life
        $updateStmt = $pdo->prepare("UPDATE progress SET lives = ? WHERE user_id = ?");
        $updateStmt->execute([$new_lives, $user_id]);
        
        echo json_encode(["correct" => false, "lives" => $new_lives]);
    }
}

unset($_SESSION['current_question_id']);
?>