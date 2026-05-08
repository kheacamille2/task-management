<?php
require_once __DIR__ . '/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

$login    = trim(isset($_POST['username']) ? $_POST['username'] : '');
$password = isset($_POST['password']) ? $_POST['password'] : '';
$next     = safe_redirect_target(isset($_POST['next']) ? $_POST['next'] : '../index.php', '../index.php');

if ($login === '' || $password === '') {
    header('Location: login.php?error=missing&next=' . rawurlencode($next));
    exit;
}

try {
    $user = authenticate_user($login, $password);

    if (!$user) {
        header('Location: login.php?error=invalid&next=' . rawurlencode($next));
        exit;
    }

    set_authenticated_user($user);
    header('Location: ' . $next);
    exit;
} catch (Throwable $e) {
    error_log('Login failed: ' . $e->getMessage());
    header('Location: login.php?error=db&next=' . rawurlencode($next));
    exit;
}