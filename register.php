<?php
// Creates a new member account.
require 'includes/functions.php';

if (is_logged_in()) {
    redirect('index.php');
}

$name   = trim($_POST['name'] ?? '');
$email  = trim($_POST['email'] ?? '');
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';

    if ($name === '' || mb_strlen($name) > 100) {
        $errors[] = 'Write your name (at most 100 characters).';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) {
        $errors[] = 'Write a valid email address.';
    }
    if (strlen($password) < 8) {
        $errors[] = 'The password needs at least 8 characters.';
    }
    if ($password !== ($_POST['password_again'] ?? '')) {
        $errors[] = 'The two passwords are not the same.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM users WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetchColumn() > 0) {
            $errors[] = 'This email already has an account. Log in instead.';
        }
    }

    if (!$errors) {
        // Only the hash is saved, never the password itself.
        // The role is always 'member' (the default in the database).
        $stmt = $pdo->prepare('INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)');
        $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);

        log_in(['id' => $pdo->lastInsertId(), 'name' => $name, 'role' => 'member']);
        flash('success', "Welcome, $name. Your account is ready.");
        redirect('index.php');
    }
}

$title = 'Register';
require 'includes/header.php';
?>

<h1>Register</h1>

<form id="register-form" class="box" method="post" action="register.php">
  <?php foreach ($errors as $error): ?>
    <p class="message error"><?= e($error) ?></p>
  <?php endforeach; ?>
  <p id="register-message" class="message error" hidden></p>

  <label for="name">Name</label>
  <input id="name" name="name" type="text" maxlength="100" autocomplete="name" required value="<?= e($name) ?>">

  <label for="email">Email</label>
  <input id="email" name="email" type="email" maxlength="150" autocomplete="email" required value="<?= e($email) ?>">

  <label for="password">Password (at least 8 characters)</label>
  <input id="password" name="password" type="password" minlength="8" autocomplete="new-password" required>

  <label for="password-again">Password again</label>
  <input id="password-again" name="password_again" type="password" autocomplete="new-password" required>

  <button type="submit">Register</button>
</form>

<p>Already a member? <a href="login.php">Log in</a></p>

<?php require 'includes/footer.php'; ?>
