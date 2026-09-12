<?php
// User_dashboard/borrow_success.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Only members can see this page
if (!isset($_SESSION['MemberID']) || $_SESSION['MemberType'] !== 'Member') {
    header('Location: /AULMS/login.php');
    exit;
}

$navContext = 'member';

require __DIR__ . '/../inc/database_template.php';

// 1. Get selected book IDs from Confirm Borrow form
$selectedIds = [];
if (isset($_POST['selected_books']) && is_array($_POST['selected_books'])) {
    foreach ($_POST['selected_books'] as $id) {
        $id = (int)$id;
        if ($id > 0) {
            $selectedIds[] = $id;
        }
    }
}

// If we somehow got here with no books, go back to browse
if (empty($selectedIds)) {
    header('Location: browse_book.php');
    exit;
}

$memberId = (int) $_SESSION['MemberID'];

// 2. Insert rows into bookstatus (Onloan for each selected book)
$conn->begin_transaction();

try {
    $sql = "
      INSERT INTO bookstatus (BookID, MemberID, Status, AppliedDate)
      VALUES (?, ?, 'Onloan', NOW())
    ";
    $stmt = $conn->prepare($sql);

    foreach ($selectedIds as $bookId) {
        $stmt->bind_param('ii', $bookId, $memberId);
        $stmt->execute();
    }

    $conn->commit();

} catch (Throwable $e) {
    $conn->rollback();
    die("Error borrowing books: " . $e->getMessage());
}

// 3. Fetch details of borrowed books for display
$placeholders = implode(',', array_fill(0, count($selectedIds), '?'));
$sql = "
  SELECT BookID, BookTitle, Author, Publisher, ISBN, cover AS CoverImage
  FROM books
  WHERE BookID IN ($placeholders)
";

$stmt = $conn->prepare($sql);
$types = str_repeat('i', count($selectedIds));
$stmt->bind_param($types, ...$selectedIds);
$stmt->execute();
$result = $stmt->get_result();

// Header after all PHP processing
require __DIR__ . '/../inc/header.php';
?>

<div class="container my-4">
  <h1 class="mb-4 text-success text-center">Borrow Successful</h1>

  <p class="lead text-center">
    Thank you, <strong><?php echo htmlspecialchars($_SESSION['FirstName']); ?></strong>.
    You have borrowed the following book(s):
  </p>

  <div class="row g-4 mt-3">
    <?php while ($book = $result->fetch_assoc()): ?>
      <div class="col-md-4">
        <div class="card h-100 shadow-sm border-0">
          <?php if (!empty($book['CoverImage'])): ?>
            <img src="../images/<?php echo htmlspecialchars($book['CoverImage']); ?>"
                 class="card-img-top"
                 alt="Cover of <?php echo htmlspecialchars($book['BookTitle']); ?>">
          <?php endif; ?>
          <div class="card-body">
            <h5 class="card-title"><?php echo htmlspecialchars($book['BookTitle']); ?></h5>
            <p class="card-text mb-1"><strong>Author:</strong> <?php echo htmlspecialchars($book['Author']); ?></p>
            <p class="card-text mb-1"><strong>Publisher:</strong> <?php echo htmlspecialchars($book['Publisher']); ?></p>
            <p class="card-text mb-1"><strong>ISBN:</strong> <?php echo htmlspecialchars($book['ISBN']); ?></p>
            <p class="card-text mb-1"><strong>Status:</strong> Onloan</p>
          </div>
        </div>
      </div>
    <?php endwhile; ?>
  </div>

  <div class="mt-4 text-center">
    <a href="browse_book.php" class="btn btn-primary">Browse More Books</a>
    <a href="user_dashboard.php" class="btn btn-outline-secondary ms-2">Go to My Dashboard</a>
  </div>
</div>

<?php require __DIR__ . '/../inc/footer.php'; ?>
