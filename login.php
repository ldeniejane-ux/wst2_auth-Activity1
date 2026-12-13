<?php
// login.php – ACTIVITY 1
declare(strict_types=1);
require __DIR__ . '/includes/init.php';

$error = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    // 1. Fetch the user with a prepared statement
    $stmt = $conn->prepare(
        'SELECT id, username, password_hash, role,
                (locked_until IS NOT NULL AND locked_until > NOW()) AS is_locked
         FROM users WHERE username = ? LIMIT 1'
    );
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    $isLocked = $user && (int) $user['is_locked'] === 1;

    // 2. Correct password and account not locked
    if ($user && !$isLocked && password_verify($password, $user['password_hash'])) {
        $stmt = $conn->prepare('UPDATE users SET failed_attempts = 0, locked_until = NULL WHERE id = ?');
        $stmt->bind_param('i', $user['id']);
        $stmt->execute();

        session_regenerate_id(true);   // stops session fixation
        $_SESSION['user_id']  = (int) $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role']     = $user['role'];
        header('Location: dashboard.php');
        exit;
    }

    // BONUS: count the failure; the 5th one locks the account for 15 minutes.
    // An expired lock starts the count again at 1.
    if ($user && !$isLocked) {
        $stmt = $conn->prepare(
            'UPDATE users SET
                failed_attempts = IF(locked_until <= NOW(), 1, failed_attempts + 1),
                locked_until    = IF(failed_attempts >= 5, DATE_ADD(NOW(), INTERVAL 15 MINUTE), NULL)
             WHERE id = ?'
        );
        $stmt->bind_param('i', $user['id']);
        $stmt->execute();
    }

    // 3. One generic message for every kind of failure
    $error = 'Invalid username or password.';
}

$pageTitle = 'Log in';
require __DIR__ . '/includes/header.php';
?>
<section class="card narrow">
    <h1>Log in</h1>
    <?php if ($error): ?><div class="errors"><?= e($error) ?></div><?php endif; ?>

    <form method="post" action="login.php">
        <label>Username
            <input type="text" name="username" value="<?= e($username) ?>" required autocomplete="username">
        </label>
        <label>Password
            <input type="password" name="password" required autocomplete="current-password">
        </label>
        <button type="submit">Log in</button>
    </form>
    <p class="muted">No account yet? <a href="register.php">Register</a></p>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
