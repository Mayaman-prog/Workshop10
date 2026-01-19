<?php
require 'db.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'] ?? '';

    if (!$email) {
        $error = "Invalid input";
    } elseif (empty($password)) {
        $error = "Invalid input";
    } elseif (strlen($password) < 6) {
        $error = "Invalid input";
    } else {

        $check = $pdo->prepare("SELECT id FROM users WHERE email = :email LIMIT 1");
        $check->execute([':email' => $email]);
        if ($check->fetch()) {
            $error = "Invalid input";
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare("INSERT INTO users (email, password) VALUES (:email, :password)");
            $stmt->execute([
                ':email' => $email,
                ':password' => $hashedPassword
            ]);

            $success = "Signup successful. You can now login.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Signup</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>

<h2>Signup</h2>

<?php if ($error): ?>
    <p><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<?php if ($success): ?>
    <p><?= htmlspecialchars($success) ?></p>
<?php endif; ?>

<div class="container">
    <form method="post" autocomplete="off">
        <label>Email</label><br>
        <input type="email" name="email" required><br><br>

        <label>Password (min 6 chars)</label><br>
        <input type="password" name="password" required><br><br>

        <button type="submit">Signup</button>
    </form>
</div>
<p><a href="login.php">Go to Login</a></p>

</body>
</html>
