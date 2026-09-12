<?php
// AULMS/Admin_dashboard/book/add_book.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Only Admins
if (!isset($_SESSION['MemberID']) || $_SESSION['MemberType'] !== 'Admin') {
    header('Location: /AULMS/login.php');
    exit;
}

// For header nav + admin layout
$navContext = 'admin_books';

// DB connection  (book → Admin_dashboard → AULMS → inc)
require __DIR__ . '/../../inc/database_template.php';

// Common header (opens <html>, <body>, and <main id="admin-main"> for admin)
require __DIR__ . '/../../inc/header.php';

// -------------------------
// Form handling
// -------------------------
$addError   = '';
$addSuccess = '';

// Sticky values
$isbn      = '';
$title     = '';
$author    = '';
$publisher = '';
$language  = '';
$category  = '';
$cover     = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $isbn      = trim($_POST['isbn'] ?? '');
    $title     = trim($_POST['title'] ?? '');
    $author    = trim($_POST['author'] ?? '');
    $publisher = trim($_POST['publisher'] ?? '');
    $language  = trim($_POST['language'] ?? '');
    $category  = trim($_POST['category'] ?? '');
    $cover     = trim($_POST['cover'] ?? '');   // filename only

    if ($isbn === '' || $title === '' || $author === '' || $publisher === '' || $category === '') {
        $addError = 'Please fill in all required fields.';
    } else {
        // Insert into books
        $stmt = $conn->prepare("
            INSERT INTO books (ISBN, cover, BookTitle, Author, Publisher, Language, Category)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->bind_param("sssssss", $isbn, $cover, $title, $author, $publisher, $language, $category);

        if ($stmt->execute()) {
            $newBookId = $stmt->insert_id;

            // Default status row (Available, not on loan)
            $statusStmt = $conn->prepare("
                INSERT INTO bookstatus (BookID, MemberID, Status, AppliedDate)
                VALUES (?, NULL, 'Available', NOW())
            ");
            $statusStmt->bind_param("i", $newBookId);
            $statusStmt->execute();
            $statusStmt->close();

            $addSuccess = 'Book added successfully.';

            // Clear fields after success
            $isbn = $title = $author = $publisher = $language = $category = $cover = '';
        } else {
            $addError = 'Error adding book (maybe duplicate ISBN?).';
        }

        $stmt->close();
    }
}
?>

<section class="container my-4" role="region" aria-labelledby="addBookHeading">
  <div class="row justify-content-center">
    <div class="col-lg-8">

      <h1 id="addBookHeading" class="h5 mb-4">Add a New Book</h1>

      <?php if ($addError): ?>
        <div class="alert alert-danger">
          <?php echo htmlspecialchars($addError); ?>
        </div>
      <?php elseif ($addSuccess): ?>
        <div class="alert alert-success">
          <?php echo htmlspecialchars($addSuccess); ?>
        </div>
      <?php endif; ?>

      <!-- Card-style wrapper (same as your HTML) -->
      <div class="admin-table-wrapper">

        <form id="addBookForm" action="add_book.php" method="post" novalidate>

          <!-- ISBN -->
          <div class="mb-3">
            <label for="isbn" class="form-label">ISBN <span class="text-danger">*</span></label>
            <input
              type="text"
              id="isbn"
              name="isbn"
              class="form-control"
              maxlength="20"
              value="<?php echo htmlspecialchars($isbn); ?>"
              required
            >
            <div class="form-text">Enter the 13-digit ISBN or library ID.</div>
          </div>

          <!-- Title -->
          <div class="mb-3">
            <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
            <input
              type="text"
              id="title"
              name="title"
              class="form-control"
              maxlength="30"
              pattern="[A-Za-z0-9\s\-'&,:.!?]+"
              placeholder="e.g., Great Expectations"
              value="<?php echo htmlspecialchars($title); ?>"
              required
            >
            <div class="form-text">Max 30 characters; letters/numbers allowed.</div>
          </div>

          <!-- Author -->
          <div class="mb-3">
            <label for="author" class="form-label">Author <span class="text-danger">*</span></label>
            <input
              type="text"
              id="author"
              name="author"
              class="form-control"
              maxlength="30"
              pattern="[A-Za-z\s\-']+"
              placeholder="e.g., Charles Dickens"
              value="<?php echo htmlspecialchars($author); ?>"
              required
            >
            <div class="form-text">Letters only (spaces, hyphen, apostrophe allowed).</div>
          </div>

          <!-- Publisher -->
          <div class="mb-3">
            <label for="publisher" class="form-label">Publisher <span class="text-danger">*</span></label>
            <input
              type="text"
              id="publisher"
              name="publisher"
              class="form-control"
              maxlength="30"
              pattern="[A-Za-z0-9\s\-'&]+"
              placeholder="e.g., Macmillan Collectors Library"
              value="<?php echo htmlspecialchars($publisher); ?>"
              required
            >
          </div>

          <!-- Language -->
          <div class="mb-3">
            <label for="language" class="form-label">Language</label>
            <select id="language" name="language" class="form-select">
              <option value="" <?php echo $language === '' ? 'selected' : ''; ?>>Choose...</option>
              <option <?php echo $language === 'English' ? 'selected' : ''; ?>>English</option>
              <option <?php echo $language === 'Hindi' ? 'selected' : ''; ?>>Hindi</option>
              <option <?php echo $language === 'Chinese' ? 'selected' : ''; ?>>Chinese</option>
              <option <?php echo $language === 'Spanish' ? 'selected' : ''; ?>>Spanish</option>
              <option <?php echo $language === 'Other' ? 'selected' : ''; ?>>Other</option>
            </select>
          </div>

          <!-- Category -->
          <div class="mb-3">
            <label for="category" class="form-label">Category <span class="text-danger">*</span></label>
            <select id="category" name="category" class="form-select" required>
              <option value="" <?php echo $category === '' ? 'selected' : ''; ?>>Choose...</option>
              <option <?php echo $category === 'Fiction' ? 'selected' : ''; ?>>Fiction</option>
              <option <?php echo $category === 'Non-Fiction' ? 'selected' : ''; ?>>Non-Fiction</option>
              <option <?php echo $category === 'Reference' ? 'selected' : ''; ?>>Reference</option>
            </select>
          </div>

          <!-- Cover image filename -->
          <div class="mb-3">
            <label for="cover" class="form-label">Cover image filename</label>
            <input
              type="text"
              id="cover"
              name="cover"
              class="form-control"
              maxlength="255"
              placeholder="e.g., wings_of_fire.jpg"
              value="<?php echo htmlspecialchars($cover); ?>"
            >
            <div class="form-text">
              This must match a file in <code>/AULMS/images/</code>.
            </div>
          </div>

          <!-- Buttons -->
          <div class="d-flex align-items-center mt-4 gap-2">
            <a href="view_book.php" class="btn btn-outline-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary">Add Book</button>
          </div>

        </form>
      </div>

    </div>
  </div>
</section>

<?php
// Common footer (closes </main>, footer HTML, scripts)
require __DIR__ . '/../../inc/footer.php';
?>
