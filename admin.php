<?php
// Admin page: which books are out, and the list of all books.
require 'includes/functions.php';
require_admin();

$loans = $pdo->query('SELECT loans.*, books.title, users.name, users.email
                      FROM loans
                      JOIN books ON books.id = loans.book_id
                      JOIN users ON users.id = loans.user_id
                      WHERE loans.returned_at IS NULL
                      ORDER BY loans.due_date')->fetchAll();

$books = $pdo->query('SELECT books.*, categories.name AS category
                      FROM books
                      JOIN categories ON categories.id = books.category_id
                      ORDER BY books.title')->fetchAll();

$today = date('Y-m-d');
$title = 'Admin';
require 'includes/header.php';
?>

<h1>Admin</h1>

<h2>Books on loan</h2>
<?php if (!$loans): ?>
  <p>All books are on the shelf.</p>
<?php else: ?>
  <div class="table">
    <table>
      <tr><th>Book</th><th>Member</th><th>Due</th><th></th></tr>
      <?php foreach ($loans as $loan): ?>
        <tr>
          <td><strong><?= e($loan['title']) ?></strong></td>
          <td><?= e($loan['name']) ?><br><?= e($loan['email']) ?></td>
          <td>
            <?= show_date($loan['due_date']) ?>
            <?php if ($loan['due_date'] < $today): ?><span class="late">Late</span><?php endif; ?>
          </td>
          <td>
            <form method="post" action="return.php">
              <input type="hidden" name="loan_id" value="<?= $loan['id'] ?>">
              <input type="hidden" name="from" value="admin">
              <button type="submit">Return</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </table>
  </div>
<?php endif; ?>

<div class="title-row">
  <h2>All books</h2>
  <a class="button" href="book-form.php">Add a book</a>
</div>
<div class="table">
  <table>
    <tr><th>Title</th><th>Author</th><th>Category</th><th>Year</th><th></th></tr>
    <?php foreach ($books as $book): ?>
      <tr>
        <td><strong><?= e($book['title']) ?></strong></td>
        <td><?= e($book['author']) ?></td>
        <td><?= e($book['category']) ?></td>
        <td><?= e($book['published_year']) ?></td>
        <td class="actions">
          <a class="button light" href="book-form.php?id=<?= $book['id'] ?>">Edit</a>
          <form class="delete-form" method="post" action="delete-book.php" data-title="<?= e($book['title']) ?>">
            <input type="hidden" name="id" value="<?= $book['id'] ?>">
            <button class="light" type="submit">Delete</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
  </table>
</div>

<?php require 'includes/footer.php'; ?>
