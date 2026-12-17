<?php
// The books that the logged-in user has now and had before.
require 'includes/functions.php';
require_login();

$stmt = $pdo->prepare('SELECT loans.*, books.title, books.author
                       FROM loans
                       JOIN books ON books.id = loans.book_id
                       WHERE loans.user_id = ?
                       ORDER BY loans.due_date, loans.id');
$stmt->execute([$_SESSION['user_id']]);

$open = [];
$past = [];
foreach ($stmt->fetchAll() as $loan) {
    if ($loan['returned_at'] === null) {
        $open[] = $loan;
    } else {
        $past[] = $loan;
    }
}

$today = date('Y-m-d');
$title = 'My loans';
require 'includes/header.php';
?>

<h1>My loans</h1>

<?php if (!$open): ?>
  <p>You have no books at the moment. <a href="index.php">Find a book</a></p>
<?php else: ?>
  <div class="table">
    <table>
      <tr><th>Book</th><th>Borrowed</th><th>Due</th><th></th></tr>
      <?php foreach ($open as $loan): ?>
        <tr>
          <td><strong><?= e($loan['title']) ?></strong><br><?= e($loan['author']) ?></td>
          <td><?= show_date($loan['borrowed_at']) ?></td>
          <td>
            <?= show_date($loan['due_date']) ?>
            <?php if ($loan['due_date'] < $today): ?><span class="late">Late</span><?php endif; ?>
          </td>
          <td>
            <form method="post" action="return.php">
              <input type="hidden" name="loan_id" value="<?= $loan['id'] ?>">
              <button type="submit">Return</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </table>
  </div>
<?php endif; ?>

<?php if ($past): ?>
  <h2>Returned books</h2>
  <div class="table">
    <table>
      <tr><th>Book</th><th>Borrowed</th><th>Returned</th></tr>
      <?php foreach ($past as $loan): ?>
        <tr>
          <td><strong><?= e($loan['title']) ?></strong><br><?= e($loan['author']) ?></td>
          <td><?= show_date($loan['borrowed_at']) ?></td>
          <td><?= show_date($loan['returned_at']) ?></td>
        </tr>
      <?php endforeach; ?>
    </table>
  </div>
<?php endif; ?>

<?php require 'includes/footer.php'; ?>
