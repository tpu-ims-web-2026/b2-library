<?php
// Checks the email and the password, then starts the user's session.
require 'includes/functions.php';

if (is_logged_in()) {
    redirect('index.php');
}

$email = trim($_POST['email'] ?? '');
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($_POST['password'] ?? '', $user['password_hash'])) {
        log_in($user);
        redirect($user['role'] === 'admin' ? 'admin.php' : 'index.php');
    }

    // The same message for both cases, so nobody can find out who is a member.
    $error = 'The email or the password is wrong.';
}

$title = 'Log in';
require 'includes/header.php';
?>

<h1>Log in</h1>

<form class="box" method="post" action="login.php">
  <?php if ($error): ?>
    <p class="message error"><?= e($error) ?></p>
  <?php endif; ?>

  <label for="email">Email</label>
  <input id="email" name="email" type="email" autocomplete="email" required value="<?= e($email) ?>">

  <label for="password">Password</label>
  <input id="password" name="password" type="password" autocomplete="current-password" required>

  <button type="submit">Log in</button>
</form>

<p>Not a member yet? <a href="register.php">Register</a></p>

<?php require 'includes/footer.php'; ?>
