<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/csrf.php';

csrf_start_session();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php', true, 302);
    exit;
}

$displayName = htmlspecialchars($_SESSION['username'] ?? 'User', ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Dashboard</title>
</head>
<body>
    <h1>Dashboard</h1>
    <p>Welcome, <?= $displayName ?>!</p>
    <p>You are successfully logged in.</p>
    <p><a href="logout.php">Logout</a></p>
</body>
</html>