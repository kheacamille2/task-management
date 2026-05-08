<?php
require_once __DIR__ . '/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function is_logged_in() {
    return !empty($_SESSION['user_id']);
}

function current_user() {
    return isset($_SESSION['user']) && is_array($_SESSION['user']) ? $_SESSION['user'] : array();
}

function login_page_path() {
    $script = isset($_SERVER['SCRIPT_NAME']) ? str_replace('\\', '/', $_SERVER['SCRIPT_NAME']) : '';
    return strpos($script, '/auth/') !== false ? 'login.php' : 'auth/login.php';
}

function require_login() {
    if (!is_logged_in()) {
        $next = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '';
        $url  = login_page_path();
        if ($next !== '') {
            $url .= '?next=' . rawurlencode($next);
        }
        header('Location: ' . $url);
        exit;
    }
}

function redirect_if_authenticated($target) {
    if (is_logged_in()) {
        header('Location: ' . $target);
        exit;
    }
}

function safe_redirect_target($target, $fallback) {
    $target = trim((string)$target);
    if ($target === '') return $fallback;
    if (preg_match('/^(https?:)?\/\//i', $target)) return $fallback;
    return $target;
}

function authenticate_user($login, $password) {
    $sql  = 'SELECT * FROM `users` WHERE `username` = :login OR `email` = :login2 LIMIT 1';
    $stmt = getDB()->prepare($sql);
    $stmt->execute([':login' => $login, ':login2' => $login]);
    $user = $stmt->fetch();

    if (!$user) return null;

    $stored = (string)$user['password'];

    if (!password_verify($password, $stored)) return null;

    unset($user['password']);
    return $user;
}

function set_authenticated_user($user) {
    session_regenerate_id(true);
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user']    = [
        'id'    => $user['id'],
        'name'  => isset($user['username']) ? $user['username'] : 'User',
        'email' => isset($user['email'])    ? $user['email']    : '',
        'role'  => isset($user['role'])     ? $user['role']     : '',
    ];
}

function logout_user() {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}