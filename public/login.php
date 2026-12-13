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
        $enteredUsername = trim($_POST['username'] ?? '');
        $enteredPassword = $_POST['password'] ?? '';

        $account = user_find($enteredUsername);

        if ($account !== null && password_verify($enteredPassword, $account['password_hash'])) {
            session_regenerate_id(true);

            $_SESSION['user_id'] = $account['id'];
            $_SESSION['username'] = $account['username'];

            header('Location: dashboard.php', true, 302);
            exit;
        }

        $message = 'Incorrect username or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Login</title>
</head>
<body>
    <h1>Login</h1>

    <?php if ($message !== ''): ?>
        <p><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <form method="post" action="login.php">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">

        <label>Username
            <input type="text" name="username" required>
        </label>
        <br>

        <label>Password
            <input type="password" name="password" required>
        </label>
        <br>

        <button type="submit">Login</button>
    </form>

    <p><a href="register.php">Create an account</a></p>
</body>
</html>