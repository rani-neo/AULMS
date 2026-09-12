<?php
// User_dashboard/borrow_book.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Only members can borrow
if (!isset($_SESSION['MemberID']) || $_SESSION['MemberType'] !== 'Member') {
    header('Location: /AULMS/login.php');
    exit;
}

// Show member nav (Borrow Books / My Dashboard / Logout)
$navContext = 'member';

require __DIR__ . '/../inc/database_template.php';

// Collect selected book IDs from either:
//  - single-book link:  borrow_book.php?id=5
//  - multi-select form: selected_books[]
$selectedIds = [];

// single
if (isset($_GET['id'])) {
    $selectedIds[] = (int) $_GET['id'];
}

// multiple (from Browse form)
if (isset($_POST['selected_books']) && is_array($_POST['selected_books'])) {
    foreach ($_POST['selected_books'] as $id) {
        $id = (int) $id;
        if ($id > 0 && !in_array($id, $selectedIds, true)) {
            $selectedIds[] = $id;
        }
    }
}

// If nothing selected → go back to Browse
if (empty($selectedIds)) {
    header('Location: browse_book.php');
    exit;
}

// Build query to fetch details of the selected books
// Build query to fetch details of the selected books
$placeholders = implode(',', array_fill(0, count($selectedIds), '?'));

$sql = "
  SELECT
    BookID,
    BookTitle,
    Author,
    Publisher,
    ISBN,
    Language,
    Category,
    cover AS CoverImage
  FROM books
  WHERE BookID IN ($placeholders)
  ORDER BY BookTitle
";

$stmt  = $conn->prepare($sql);
$types = str_repeat('i', count($selectedIds));   // 'i' for each BookID
$stmt->bind_param($types, ...$selectedIds);
$stmt->execute();
$result = $stmt->get_result();


// Common header (opens <main id="main" class="container my-4">)
require __DIR__ . '/../inc/header.php';
?>

<h1 class="page-title mb-4 text-center">Confirm Borrow</h1>

<p class="text-muted text-center mb-4">
  You are about to borrow
  <?php echo count($selectedIds); ?> book<?php echo count($selectedIds) > 1 ? 's' : ''; ?>.
</p>

<div class="row g-4 mb-2">
  <?php while ($book = $result->fetch_assoc()): ?>
    <div class="col-md-4">
      <div class="book-card h-100 p-3 d-flex flex-column">
        <div class="d-flex gap-3">
          <?php if (!empty($book['CoverImage'])): ?>
            <img
              src="/AULMS/images/<?php echo htmlspecialchars($book['CoverImage']); ?>"
              alt="Cover of <?php echo htmlspecialchars($book['BookTitle']); ?>"
              class="book-cover-img"
            >
          <?php else: ?>
            <div class="book-cover-placeholder"></div>
          <?php endif; ?>

         <div class="book-meta">
  <p>
    <span class="label">Book Title</span><br>
    <?php echo htmlspecialchars($book['BookTitle']); ?>
  </p>
  <p>
    <span class="label">Author</span><br>
    <?php echo htmlspecialchars($book['Author']); ?>
  </p>
  <p>
    <span class="label">Publisher</span><br>
    <?php echo htmlspecialchars($book['Publisher']); ?>
  </p>
  <p>
    <span class="label">ISBN</span><br>
    <?php echo htmlspecialchars($book['ISBN']); ?>
  </p>
  <p>
    <span class="label">Language</span><br>
    <?php echo htmlspecialchars($book['Language']); ?>
  </p>
  <p>
    <span class="label">Category</span><br>
    <?php echo htmlspecialchars($book['Category']); ?>
  </p>
</div>

        </div>
      </div>
    </div>
  <?php endwhile; ?>
</div>

<!-- Confirm button: closer to books, not touching footer -->
<div class="mt-3 mb-4">
  <form method="post" action="borrow_success.php">
    <?php foreach ($selectedIds as $id): ?>
      <input type="hidden" name="selected_books[]" value="<?php echo (int)$id; ?>">
    <?php endforeach; ?>

    <button type="submit" class="btn btn-primary px-5">
      Confirm Borrow
    </button>
  </form>
</div>

<?php
require __DIR__ . '/../inc/footer.php';
