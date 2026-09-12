<?php
// AULMS/Admin_dashboard/book/edit_book.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Only Admins allowed
if (!isset($_SESSION['MemberID']) || $_SESSION['MemberType'] !== 'Admin') {
    header('Location: /AULMS/login.php');
    exit;
}

// For header nav highlighting
$navContext = 'admin_books';

// DB connection (book → Admin_dashboard → AULMS → inc)
require __DIR__ . '/../../inc/database_template.php';

// Get book id from query
$bookId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// If no ID, go back to manage books
if ($bookId <= 0) {
    header('Location: /AULMS/Admin_dashboard/book/view_book.php');
    exit;
}

$updateError   = '';
$updateSuccess = '';

// Handle form submit (update)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $isbn      = trim($_POST['isbn']      ?? '');
    $title     = trim($_POST['title']     ?? '');
    $author    = trim($_POST['author']    ?? '');
    $publisher = trim($_POST['publisher'] ?? '');
    $language  = trim($_POST['language']  ?? '');
    $category  = trim($_POST['category']  ?? '');
    $cover     = trim($_POST['cover']     ?? '');

    if ($isbn === '' || $title === '' || $author === '' || $publisher === '') {
        $updateError = 'Please fill in all required fields (ISBN, Title, Author, Publisher).';
    } else {
        $stmt = $conn->prepare("
            UPDATE books
            SET ISBN = ?, BookTitle = ?, Author = ?, Publisher = ?, Language = ?, Category = ?, cover = ?
            WHERE BookID = ?
        ");
        $stmt->bind_param(
            "sssssssi",
            $isbn,
            $title,
            $author,
            $publisher,
            $language,
            $category,
            $cover,
            $bookId
        );

        if ($stmt->execute()) {
            $updateSuccess = 'Book updated successfully.';
            // Optionally redirect straight back to list:
            header('Location: /AULMS/Admin_dashboard/book/view_book.php');
            $stmt->close();
            exit;
        } else {
            $updateError = 'There was a problem updating this book.';
        }

        $stmt->close();
    }
}

// Fetch current book data for the form
$stmt = $conn->prepare("
    SELECT BookID, ISBN, BookTitle, Author, Publisher, Language, Category, cover
    FROM books
    WHERE BookID = ?
");
$stmt->bind_param("i", $bookId);
$stmt->execute();
$result = $stmt->get_result();
$book   = $result->fetch_assoc();
$stmt->close();

// If no book found, go back
if (!$book) {
    header('Location: /AULMS/Admin_dashboard/book/view_book.php');
    exit;
}

// Common header (opens <main>)
require __DIR__ . '/../../inc/header.php';
?>

<h1 class="h4 mb-3">Edit Book</h1>

<?php if ($updateError): ?>
  <div class="alert alert-danger py-2">
    <?php echo htmlspecialchars($updateError); ?>
  </div>
<?php endif; ?>

<?php if ($updateSuccess): ?>
  <div class="alert alert-success py-2">
    <?php echo htmlspecialchars($updateSuccess); ?>
  </div>
<?php endif; ?>

<div class="row justify-content-center">
  <div class="col-lg-8">
    <div class="card shadow-sm">
      <div class="card-body">

        <form method="post" novalidate>

          <!-- ISBN -->
          <div class="mb-3">
            <label class="form-label">ISBN <span class="text-danger">*</span></label>
            <input type="text"
                   name="isbn"
                   class="form-control"
                   value="<?php echo htmlspecialchars($book['ISBN']); ?>"
                   required>
          </div>

          <!-- Title -->
          <div class="mb-3">
            <label class="form-label">Title <span class="text-danger">*</span></label>
            <input type="text"
                   name="title"
                   class="form-control"
                   value="<?php echo htmlspecialchars($book['BookTitle']); ?>"
                   required>
          </div>

          <!-- Author -->
          <div class="mb-3">
            <label class="form-label">Author <span class="text-danger">*</span></label>
            <input type="text"
                   name="author"
                   class="form-control"
                   value="<?php echo htmlspecialchars($book['Author']); ?>"
                   required>
          </div>

          <!-- Publisher -->
          <div class="mb-3">
            <label class="form-label">Publisher <span class="text-danger">*</span></label>
            <input type="text"
                   name="publisher"
                   class="form-control"
                   value="<?php echo htmlspecialchars($book['Publisher']); ?>"
                   required>
          </div>

          <!-- Language -->
          <div class="mb-3">
            <label class="form-label">Language</label>
            <input type="text"
                   name="language"
                   class="form-control"
                   value="<?php echo htmlspecialchars($book['Language']); ?>">
          </div>

          <!-- Category -->
          <div class="mb-3">
            <label class="form-label">Category</label>
            <input type="text"
                   name="category"
                   class="form-control"
                   value="<?php echo htmlspecialchars($book['Category']); ?>">
          </div>

          <!-- Cover -->
          <div class="mb-3">
            <label class="form-label">Cover filename (optional)</label>
            <input type="text"
                   name="cover"
                   class="form-control"
                   value="<?php echo htmlspecialchars($book['cover']); ?>"
                   placeholder="e.g., great_expectations.png (stored in /AULMS/images/)">
          </div>

          <!-- Buttons -->
          <div class="d-flex gap-2 mt-3">
            <button type="submit" class="btn btn-primary">Save Changes</button>
            <a href="/AULMS/Admin_dashboard/book/view_book.php"
               class="btn btn-outline-secondary">
              Cancel
            </a>
          </div>

        </form>

      </div>
    </div>
  </div>
</div>

<?php
// Common footer
require __DIR__ . '/../../inc/footer.php';
?>
