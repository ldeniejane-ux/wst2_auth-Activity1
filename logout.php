<?php
// logout.php – ACTIVITY 1
// Goal: FULLY destroy the session so the old session ID becomes useless.
declare(strict_types=1);
require __DIR__ . '/includes/init.php';

// 1. Clear all session variables
$_SESSION = [];

// 2. Delete the session cookie in the browser
$p = session_get_cookie_params();
setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);

// 3. Destroy the session on the server
session_destroy();

// 4. Back to the login page
header('Location: login.php');
exit;
