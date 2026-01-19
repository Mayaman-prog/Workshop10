<?php
require 'session.php';
require 'db.php';

// Logout handler
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['logout'])) {
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit;
}

// If not logged in, show login button
if (!isset($_SESSION['user_id'])) {
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="utf-8">
        <title>Dashboard</title>
    </head>
    <body>
        <h2>You are not logged in</h2>
        <a href="login.php"><button type="button">Login</button></a>
    </body>
    </html>
    <?php
    exit;
}

// Fetch user email safely
$stmt = $pdo->prepare("SELECT email FROM users WHERE id = :id LIMIT 1");
$stmt->execute([':id' => (int)$_SESSION['user_id']]);
$user = $stmt->fetch();

$email = $user ? $user['email'] : '';
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Dashboard</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>

<h2>Dashboard</h2>

<p>Welcome! Your email is: <?= htmlspecialchars($email) ?></p>

<div class="container">
    <form method="post">
        <button type="submit" name="logout">Logout</button>
    </form>
</div>
</body>
</html>
