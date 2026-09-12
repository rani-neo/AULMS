<?php
// AULMS/Admin_dashboard/book/return_book.php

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

// Get BookID from query string
$bookId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($bookId <= 0) {
    header('Location: view_book.php');
    exit;
}

// If form submitted, actually mark as returned then go back
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status = 'Available';

    // Does a bookstatus row already exist?
    $check = $conn->prepare("SELECT BookID FROM bookstatus WHERE BookID = ?");
    $check->bind_param('i', $bookId);
    $check->execute();
    $hasRow = $check->get_result()->num_rows > 0;
    $check->close();

    if ($hasRow) {
        $stmt = $conn->prepare("
            UPDATE bookstatus
            SET Status = ?
            WHERE BookID = ?
        ");
        $stmt->bind_param('si', $status, $bookId);
    } else {
        $stmt = $conn->prepare("
            INSERT INTO bookstatus (BookID, Status)
            VALUES (?, ?)
        ");
        $stmt->bind_param('is', $bookId, $status);
    }

    $stmt->execute();
    $stmt->close();

    // Back to Manage Books
    header('Location: view_book.php');
    exit;
}

// Fetch book details + current status for display
$sql = "
    SELECT 
        b.BookID,
        b.ISBN,
        b.cover,
        b.BookTitle,
        b.Author,
        b.Publisher,
        b.Language,
        b.Category,
        bs.Status
    FROM books b
    LEFT JOIN bookstatus bs ON b.BookID = bs.BookID
    WHERE b.BookID = ?
    LIMIT 1
";

$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $bookId);
$stmt->execute();
$book = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$book) {
    header('Location: view_book.php');
    exit;
}

$currentStatus = $book['Status'] ?: 'Available';

// Header
require __DIR__ . '/../../inc/header.php';
?>

<h1 class="h4 mb-4">Return a Book</h1>

<div class="card shadow-sm border-0 mb-3">
  <div class="card-body">
    <div class="row g-4 align-items-center">

      <!-- Cover image -->
      <div class="col-md-3 text-center">
        <?php if (!empty($book['cover'])): ?>
          <img src="/AULMS/images/<?php echo htmlspecialchars($book['cover']); ?>"
               alt="Cover of <?php echo htmlspecialchars($book['BookTitle']); ?>"
               class="img-fluid rounded"
               style="max-height: 220px; object-fit: cover;">
        <?php else: ?>
          <div class="bg-light border rounded d-flex align-items-center justify-content-center"
               style="height: 220px;">
            <span class="text-muted small">No image</span>
          </div>
        <?php endif; ?>
      </div>

      <!-- Details -->
      <div class="col-md-9">
        <h2 class="h4 mb-3">
          <?php echo htmlspecialchars($book['BookTitle']); ?>
        </h2>

        <div class="row">
          <div class="col-sm-4 fw-semibold">
            Author<br>
            Publisher<br>
            Language<br>
            Category<br>
            ISBN
          </div>
          <div class="col-sm-8">
            <?php echo htmlspecialchars($book['Author']); ?><br>
            <?php echo htmlspecialchars($book['Publisher']); ?><br>
            <?php echo htmlspecialchars($book['Language']); ?><br>
            <?php echo htmlspecialchars($book['Category']); ?><br>
            <?php echo htmlspecialchars($book['ISBN']); ?>
          </div>
        </div>

        <div class="mt-3">
          <span class="fw-semibold me-2">Borrowing status:</span>
          <?php if (strtolower($currentStatus) === 'on loan'): ?>
            <span class="badge bg-warning text-dark">On loan</span>
          <?php else: ?>
            <span class="badge bg-success">On Loan</span>
          <?php endif; ?>
        </div>

        <form method="post" class="mt-4">
          <button type="submit" class="btn btn-primary px-4">
            Return
          </button>
          <a href="view_book.php" class="btn btn-outline-secondary ms-2">
            Cancel
          </a>
        </form>
      </div>

    </div>
  </div>
</div>

<p class="text-muted small">
  * Admin only: Use this page to process returns for items currently <strong>On loan</strong>.
</p>

<?php require __DIR__ . '/../../inc/footer.php'; ?>
