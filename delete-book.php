<?php
// Admin: deletes a book. A book with loans stays, so the history is not lost.
require 'includes/functions.php';
require_post();
require_admin();

$id = (int) ($_POST['id'] ?? 0);

$stmt = $pdo->prepare('SELECT COUNT(*) FROM loans WHERE book_id = ?');
$stmt->execute([$id]);

if ($stmt->fetchColumn() > 0) {
    flash('error', 'This book has been borrowed before, so it cannot be deleted.');
    redirect('admin.php');
}

$stmt = $pdo->prepare('DELETE FROM books WHERE id = ?');
$stmt->execute([$id]);

flash('success', 'The book is deleted.');
redirect('admin.php');
