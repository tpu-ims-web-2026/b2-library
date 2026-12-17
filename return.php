<?php
// Closes a loan. A member can return only their own books, an admin any book.
require 'includes/functions.php';
require_post();
require_login();

$loan_id = (int) ($_POST['loan_id'] ?? 0);
$back_to = is_admin() && ($_POST['from'] ?? '') === 'admin' ? 'admin.php' : 'my-loans.php';

$sql    = 'UPDATE loans SET returned_at = ? WHERE id = ? AND returned_at IS NULL';
$values = [date('Y-m-d'), $loan_id];

if (!is_admin()) {
    $sql .= ' AND user_id = ?';
    $values[] = $_SESSION['user_id'];
}

$stmt = $pdo->prepare($sql);
$stmt->execute($values);

if ($stmt->rowCount() === 1) {
    flash('success', 'The book is returned. Other members can borrow it now.');
} else {
    flash('error', 'This loan is already closed or is not yours.');
}
redirect($back_to);
