<?php
// fetch_question.php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["error" => "Not logged in"]);
    exit;
}

$user_id = $_SESSION['user_id'];

// Get user's current progress AND lives
$stmt = $pdo->prepare("SELECT current_level, current_score, high_score, lives FROM progress WHERE user_id = ?");
$stmt->execute([$user_id]);
$progress = $stmt->fetch();

$level = $progress ? $progress['current_level'] : 1;
$score = $progress ? $progress['current_score'] : 0;
$lives = $progress ? $progress['lives'] : 3;

$stmt = $pdo->prepare("SELECT id, question_text, choice_a, choice_b, choice_c, choice_d FROM questions WHERE level = ? ORDER BY RAND() LIMIT 1");
$stmt->execute([$level]);
$question = $stmt->fetch();

if ($question) {
    $_SESSION['current_question_id'] = $question['id'];
    echo json_encode([
        "status" => "success",
        "question" => $question,
        "level" => $level,
        "score" => $score,
        "lives" => $lives // Send lives back to JS
    ]);
} else {
    echo json_encode(["status" => "complete", "message" => "You beat the game!"]);
}
?>