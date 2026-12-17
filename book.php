<?php
// One book, chosen by the address: book.php?id=3
require 'includes/functions.php';

$stmt = $pdo->prepare('SELECT books.*, categories.name AS category, categories.color,
                              loans.id AS loan_id, loans.user_id AS borrower_id, loans.due_date
                       FROM books
                       JOIN categories ON categories.id = books.category_id
                       LEFT JOIN loans ON loans.book_id = books.id AND loans.returned_at IS NULL
                       WHERE books.id = ?');
$stmt->execute([(int) ($_GET['id'] ?? 0)]);
$book = $stmt->fetch();

if (!$book) {
    http_response_code(404);
    $title = 'Book not found';
    require 'includes/header.php';
    echo '<h1>Book not found</h1><p><a href="index.php">Show all books</a></p>';
    require 'includes/footer.php';
    exit;
}

$stmt = $pdo->prepare('SELECT COUNT(*) FROM loans WHERE book_id = ?');
$stmt->execute([$book['id']]);
$times = $stmt->fetchColumn();

$title = $book['title'];
require 'includes/header.php';
?>

<section class="book-page">
  <div class="cover" style="background-color: <?= e($book['color']) ?>">
    <h2><?= e($book['title']) ?></h2>
    <p><?= e($book['author']) ?></p>
    <?php if ($book['cover_image']): ?>
      <img src="uploads/<?= e($book['cover_image']) ?>" alt="">
    <?php endif; ?>
  </div>

  <div class="facts">
    <h1><?= e($book['title']) ?></h1>
    <p>
      <strong>Author:</strong> <?= e($book['author']) ?><br>
      <strong>Category:</strong> <?= e($book['category']) ?><br>
      <?php if ($book['published_year']): ?>
        <strong>First published:</strong> <?= e($book['published_year']) ?><br>
      <?php endif; ?>
      <strong>Times borrowed:</strong> <?= $times ?>
    </p>
    <?php require 'includes/loan-status.php'; ?>
  </div>
</section>

<p><a href="index.php">Back to all books</a></p>

<?php require 'includes/footer.php'; ?>
