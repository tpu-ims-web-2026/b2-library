<?php
// Top of every page. Set $title before you include this file.
$current = basename($_SERVER['SCRIPT_NAME']);

function nav_link(string $page, string $text, string $current): void
{
    $active = $page === $current ? ' aria-current="page"' : '';
    echo "<a href=\"$page\"$active>$text</a>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title) ?> | Corner Shelf Library</title>
  <link rel="stylesheet" href="style.css">
  <script defer src="script.js"></script>
</head>
<body>
  <header>
    <a class="logo" href="index.php">Corner Shelf Library</a>
    <nav>
      <?php
      nav_link('index.php', 'Books', $current);
      if (is_logged_in()) {
          nav_link('my-loans.php', 'My loans', $current);
          if (is_admin()) {
              nav_link('admin.php', 'Admin', $current);
          }
          nav_link('logout.php', 'Log out', $current);
      } else {
          nav_link('login.php', 'Log in', $current);
          nav_link('register.php', 'Register', $current);
      }
      ?>
    </nav>
  </header>

  <main>
    <?php if (isset($_SESSION['flash'])): ?>
      <p class="message <?= e($_SESSION['flash']['type']) ?>" role="status"><?= e($_SESSION['flash']['text']) ?></p>
      <?php unset($_SESSION['flash']); ?>
    <?php endif; ?>
