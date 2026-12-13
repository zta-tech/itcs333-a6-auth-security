<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/users.php';
require_once __DIR__ . '/../src/csrf.php';

csrf_start_session();

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_validate($_POST['csrf_token'] ?? null)) {
        http_response_code(403);
        $message = 'Invalid security token.';
    } else {
        $newUsername = trim($_POST['username'] ?? '');
        $newPassword = $_POST['password'] ?? '';

        if ($newUsername === '' || $newPassword === '') {
            $message = 'Please complete all fields.';
        } elseif (strlen($newUsername) > 50) {
            $message = 'Username is too long.';
        } elseif (user_create($newUsername, $newPassword)) {
            header('Location: login.php', true, 302);
            exit;
        } else {
            $message = 'Registration failed. Username may already exist.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Register</title>
</head>
<body>
    <h1>Register</h1>

    <?php if ($message !== ''): ?>
        <p><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <form method="post" action="register.php">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">

        <label>Username
            <input type="text" name="username" required>
        </label>
        <br>

        <label>Password
            <input type="password" name="password" required>
        </label>
        <br>

        <button type="submit">Register</button>
    </form>

    <p><a href="login.php">Already have an account? Login</a></p>
</body>
</html>