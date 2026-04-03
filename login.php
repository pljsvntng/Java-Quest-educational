<?php
session_start();
require 'db.php'; 

if (isset($_SESSION['user_id'])) {
    header("Location: game.php");
    exit;
}

$message = '';
$is_error = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $action = $_POST['action']; 

    if ($action === 'register') {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            $message = "Username already taken!";
            $is_error = true;
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $insertStmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
            
            if ($insertStmt->execute([$username, $hashed_password])) {
                $new_user_id = $pdo->lastInsertId();
                $progStmt = $pdo->prepare("INSERT INTO progress (user_id, current_level, current_score, lives) VALUES (?, 1, 0, 3)");
                $progStmt->execute([$new_user_id]);
                $message = "Registration successful! You can now log in.";
                $is_error = false;
            } else {
                $message = "Error creating account.";
                $is_error = true;
            }
        }
    } elseif ($action === 'login') {
        // IT MUST LOOK EXACTLY LIKE THIS:
        $stmt = $pdo->prepare("SELECT id, password, role FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            // IT MUST HAVE THIS LINE:
            $_SESSION['role'] = $user['role']; 
            header("Location: game.php");
            exit;
        } else {
            $message = "Invalid username or password!";
            $is_error = true;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Java Quest - Login</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        /* Make password inputs match the text inputs in the Mythical Theme */
        input[type="password"], input[type="text"] {
            width: 100%;
            padding: 15px;
            background-color: #331a4d;
            border: 2px solid #9933FF;
            color: #cc99ff;
            font-size: 16px;
            font-family: 'Jersey 10', sans-serif;
            transition: all 0.1s ease;
            box-shadow: 4px 4px 0px #000000;
            border-radius: 0;
            margin-bottom: 20px;
            box-sizing: border-box;
        }
        input[type="password"]:focus, input[type="text"]:focus {
            outline: none;
            border-color: #ff99ff;
        }
    </style>
</head>
<body class="mythical-body mythical-theme jersey-10-regular">

<div class="container" style="max-width: 500px;">
    <div class="screen">
        <h1 style="color: #ff99ff; text-shadow: 4px 4px 0px #000000; margin-bottom: 5px;">Java Quest</h1>
        <h2 style="color: #cc99ff; text-shadow: 2px 2px 0px #000000; margin-top: 0; margin-bottom: 30px;">Code Master Challenge</h2>
        
        <?php if ($message): ?>
            <div class="fastest-player <?= $is_error ? 'no-correct' : '' ?>" style="margin-bottom: 25px; padding: 15px;">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <div class="input-group">
                <input type="text" name="username" placeholder="Enter Username" required>
            </div>
            <div class="input-group">
                <input type="password" name="password" placeholder="Enter Password" required>
            </div>
            
            <button type="submit" name="action" value="login" class="btn btn-full">Log In</button>
            <button type="submit" name="action" value="register" class="btn btn-full" style="background-color: #331a4d;">Register New Account</button>
        </form>
        
        <div style="margin-top: 25px; text-align: center;">
            <a href="index.php" class="btn" style="background: transparent; border: none; box-shadow: none; color: #cc99ff; text-decoration: underline;">&larr; Back to Home</a>
        </div>
    </div>
</div>

</body>
</html>