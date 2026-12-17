<?php
// Admin: adds a new book, or edits one when the address has ?id=...
require 'includes/functions.php';
require_admin();

$id   = (int) ($_GET['id'] ?? 0);
$book = ['title' => '', 'author' => '', 'category_id' => 0, 'published_year' => ''];

if ($id > 0) {
    $stmt = $pdo->prepare('SELECT * FROM books WHERE id = ?');
    $stmt->execute([$id]);
    $book = $stmt->fetch();
    if (!$book) {
        flash('error', 'This book does not exist.');
        redirect('admin.php');
    }
}

$categories = $pdo->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $book['title']          = trim($_POST['title'] ?? '');
    $book['author']         = trim($_POST['author'] ?? '');
    $book['category_id']    = (int) ($_POST['category_id'] ?? 0);
    $book['published_year'] = trim($_POST['published_year'] ?? '');

    if ($book['title'] === '' || mb_strlen($book['title']) > 200) {
        $errors[] = 'Write a title (at most 200 characters).';
    }
    if ($book['author'] === '' || mb_strlen($book['author']) > 150) {
        $errors[] = 'Write an author (at most 150 characters).';
    }
    if (!in_array($book['category_id'], array_column($categories, 'id'))) {
        $errors[] = 'Choose a category.';
    }

    $year = null; // the year may stay empty
    if ($book['published_year'] !== '') {
        $year = filter_var($book['published_year'], FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1, 'max_range' => (int) date('Y')]]);
        if ($year === false) {
            $errors[] = 'The year must be a number up to ' . date('Y') . '.';
        }
    }

    // Cover image (optional): check the size and the type
    $file = $_FILES['cover'] ?? ['error' => UPLOAD_ERR_NO_FILE];
    $ext  = '';

    if ($file['error'] !== UPLOAD_ERR_NO_FILE) {
        $types = ['image/jpeg' => 'jpg', 'image/png' => 'png'];

        if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > 1024 * 1024) {
            $errors[] = 'The image can be at most 1 MB.';
        } else {
            $info = getimagesize($file['tmp_name']);
            $ext  = $types[$info['mime'] ?? ''] ?? '';
            if ($ext === '') {
                $errors[] = 'Choose a JPG or PNG image.';
            }
        }
    }

    if (!$errors) {
        $values = [$book['title'], $book['author'], $book['category_id'], $year];
        if ($id > 0) {
            $values[] = $id;
            $stmt = $pdo->prepare('UPDATE books SET title = ?, author = ?, category_id = ?, published_year = ? WHERE id = ?');
        } else {
            $stmt = $pdo->prepare('INSERT INTO books (title, author, category_id, published_year) VALUES (?, ?, ?, ?)');
        }
        $stmt->execute($values);

        // Save the image in the uploads folder and its name in the database
        if ($ext !== '') {
            $book_id = $id > 0 ? $id : $pdo->lastInsertId();
            $cover   = 'book-' . $book_id . '.' . $ext;
            // Make the uploads folder if it is not there yet
            if (!is_dir('uploads')) {
                mkdir('uploads');
            }

            // Save the name only when the image really is in the folder
            if (move_uploaded_file($file['tmp_name'], 'uploads/' . $cover)) {
                $stmt = $pdo->prepare('UPDATE books SET cover_image = ? WHERE id = ?');
                $stmt->execute([$cover, $book_id]);
            }
        }

        flash('success', "\"{$book['title']}\" is saved.");
        redirect('admin.php');
    }
}

$title = $id > 0 ? 'Edit book' : 'Add a book';
require 'includes/header.php';
?>

<h1><?= e($title) ?></h1>

<form class="box" method="post" enctype="multipart/form-data" action="book-form.php<?= $id > 0 ? "?id=$id" : '' ?>">
  <?php foreach ($errors as $error): ?>
    <p class="message error"><?= e($error) ?></p>
  <?php endforeach; ?>

  <label for="title">Title</label>
  <input id="title" name="title" type="text" maxlength="200" required value="<?= e($book['title']) ?>">  <p id="title-count">0 / 200</p>

  <label for="author">Author</label>
  <input id="author" name="author" type="text" maxlength="150" required value="<?= e($book['author']) ?>">

  <label for="category_id">Category</label>
  <select id="category_id" name="category_id" required>
    <option value="">Choose a category</option>
    <?php foreach ($categories as $c): ?>
      <option value="<?= $c['id'] ?>" <?= $c['id'] == $book['category_id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
    <?php endforeach; ?>
  </select>

  <label for="published_year">Year (optional)</label>
  <input id="published_year" name="published_year" type="number" min="1" max="<?= date('Y') ?>" value="<?= e($book['published_year']) ?>">

  <label for="cover">Cover image (JPG or PNG, at most 1 MB)</label>
  <input id="cover" name="cover" type="file" accept="image/jpeg,image/png">

  <button type="submit">Save book</button>
</form>

<p><a href="admin.php">Back to the admin page</a></p>

<?php require 'includes/footer.php'; ?>
