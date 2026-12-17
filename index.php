<?php
// The catalogue: search, filter by category, borrow.
require 'includes/functions.php';

$search   = trim($_GET['search'] ?? '');
$category = (int) ($_GET['category'] ?? 0);

// The LEFT JOIN finds the open loan of each book. No open loan: loan_id is NULL.
$sql = 'SELECT books.*, categories.name AS category, categories.color,
               loans.id AS loan_id, loans.user_id AS borrower_id, loans.due_date
        FROM books
        JOIN categories ON categories.id = books.category_id
        LEFT JOIN loans ON loans.book_id = books.id AND loans.returned_at IS NULL
        WHERE (books.title LIKE ? OR books.author LIKE ?)';
$values = ["%$search%", "%$search%"];

if ($category > 0) {
    $sql .= ' AND books.category_id = ?';
    $values[] = $category;
}

$stmt = $pdo->prepare($sql . ' ORDER BY books.title');
$stmt->execute($values);
$books = $stmt->fetchAll();

$categories = $pdo->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();

$title = 'Books';
require 'includes/header.php';
?>

<h1>Find a book and take it home</h1>

<form class="search" method="get" action="index.php">
  <div>
    <label for="search">Title or author</label>
    <input id="search" name="search" type="search" value="<?= e($search) ?>">
  </div>
  <div>
    <label for="category">Category</label>
    <select id="category" name="category">
      <option value="0">All categories</option>
      <?php foreach ($categories as $c): ?>
        <option value="<?= $c['id'] ?>" <?= $c['id'] == $category ? 'selected' : '' ?>><?= e($c['name']) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <button type="submit">Search</button>
</form>

<?php if (!$books): ?>
  <p>No book matches your search. <a href="index.php">Show all books</a></p>
<?php endif; ?>

<section class="shelf">
  <?php foreach ($books as $book): ?>
    <article class="book">
      <a class="cover" href="book.php?id=<?= $book['id'] ?>" style="background-color: <?= e($book['color']) ?>">
        <h2><?= e($book['title']) ?></h2>
        <p><?= e($book['author']) ?></p>
        <?php if ($book['cover_image']): ?>
          <img src="uploads/<?= e($book['cover_image']) ?>" alt="">
        <?php endif; ?>
      </a>

      <p class="details"><?= e($book['category']) ?><?= $book['published_year'] ? ', ' . e($book['published_year']) : '' ?></p>

      <?php require 'includes/loan-status.php'; ?>
    </article>
  <?php endforeach; ?>
</section>

<?php require 'includes/footer.php'; ?>
