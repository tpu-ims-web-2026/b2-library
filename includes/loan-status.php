<?php
// Shows the Borrow button, or the date stamp when $book is on loan.
// Used by index.php and book.php. Needs $book with its open loan (or NULL).
?>
<?php if ($book['loan_id'] === null): ?>
  <form method="post" action="borrow.php">
    <input type="hidden" name="book_id" value="<?= $book['id'] ?>">
    <button type="submit">Borrow</button>
  </form>
<?php elseif (is_logged_in() && $book['borrower_id'] == $_SESSION['user_id']): ?>
  <p class="stamp">Yours until <?= date('j M', strtotime($book['due_date'])) ?></p>
<?php else: ?>
  <p class="stamp">On loan, due <?= date('j M', strtotime($book['due_date'])) ?></p>
<?php endif; ?>
