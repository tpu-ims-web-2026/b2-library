<?php
// SIGNATURE FEATURE: a book that is on loan cannot be borrowed again.
require 'includes/functions.php';
require_post();
require_login();

$book_id = (int) ($_POST['book_id'] ?? 0);

$pdo->beginTransaction();

// Lock this book. If two people click at the same moment, the second waits here.
$stmt = $pdo->prepare('SELECT id, title FROM books WHERE id = ? FOR UPDATE');
$stmt->execute([$book_id]);
$book = $stmt->fetch();

if (!$book) {
    $pdo->rollBack();
    flash('error', 'This book does not exist.');
    redirect('index.php');
}

// Is there a loan of this book that has not been returned yet?
$stmt = $pdo->prepare('SELECT COUNT(*) FROM loans WHERE book_id = ? AND returned_at IS NULL');
$stmt->execute([$book_id]);

if ($stmt->fetchColumn() > 0) {
    $pdo->rollBack();
    flash('error', "\"{$book['title']}\" is already on loan. You can borrow it after it is returned.");
    redirect('index.php');
}

$due_date = date('Y-m-d', strtotime('+' . LOAN_DAYS . ' days'));

$stmt = $pdo->prepare('INSERT INTO loans (user_id, book_id, borrowed_at, due_date) VALUES (?, ?, ?, ?)');
$stmt->execute([$_SESSION['user_id'], $book_id, date('Y-m-d'), $due_date]);

$pdo->commit();

flash('success', "You borrowed \"{$book['title']}\". Bring it back by " . show_date($due_date) . '.');
redirect('my-loans.php');
