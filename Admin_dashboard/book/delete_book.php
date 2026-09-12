<?php
// AULMS/Admin_dashboard/book/delete_book.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Only admin allowed
if (!isset($_SESSION['MemberID']) || $_SESSION['MemberType'] !== 'Admin') {
    header('Location: /AULMS/login.php');
    exit;
}

$navContext = 'admin_books';

require __DIR__ . '/../../inc/database_template.php';

$bookId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($bookId <= 0) {
    header('Location: view_book.php');
    exit;
}

// If form submitted, actually DELETE then redirect
// If form submitted, flag as Deleted (soft delete) then redirect
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['confirm']) && $_POST['confirm'] === 'yes') {

        // Insert a new status row marking this book as Deleted
        $stmt = $conn->prepare("
            INSERT INTO bookstatus (BookID, MemberID, Status)
            VALUES (?, NULL, 'Deleted')
        ");
        $stmt->bind_param('i', $bookId);
        $stmt->execute();
        $stmt->close();

        // Back to Manage Books with success flag
        header('Location: view_book.php?deleted=1');
        exit;
    } else {
        // Cancel → go back without doing anything
        header('Location: view_book.php');
        exit;
    }
}


// Fetch book details for confirmation display
$stmt = $conn->prepare("
    SELECT BookID, ISBN, BookTitle, Author, Publisher, Category
    FROM books
    WHERE BookID = ?
");
$stmt->bind_param('i', $bookId);
$stmt->execute();
$book = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$book) {
    header('Location: view_book.php');
    exit;
}

// Header
require __DIR__ . '/../../inc/header.php';
?>

<h1 class="h4 mb-3">Delete Book</h1>

<div class="alert alert-warning">
    <strong>Warning:</strong> This book will be marked as Deleted in the system
    and will no longer be available for borrowing.
</div>


<div class="card mb-3">
  <div class="card-body">
    <h5 class="card-title mb-2">
      <?php echo htmlspecialchars($book['BookTitle']); ?>
    </h5>
    <p class="mb-1"><strong>ISBN:</strong> <?php echo htmlspecialchars($book['ISBN']); ?></p>
    <p class="mb-1"><strong>Author:</strong> <?php echo htmlspecialchars($book['Author']); ?></p>
    <p class="mb-1"><strong>Publisher:</strong> <?php echo htmlspecialchars($book['Publisher']); ?></p>
    <p class="mb-0"><strong>Category:</strong> <?php echo htmlspecialchars($book['Category']); ?></p>
  </div>
</div>

<form method="post">
  <button type="submit" name="confirm" value="yes" class="btn btn-danger">
    Yes, delete this book
  </button>
  <a href="view_book.php" class="btn btn-secondary ms-2">
    Cancel
  </a>
</form>

<?php require __DIR__ . '/../../inc/footer.php'; ?>
