<?php
session_start();
// PROTECT THIS PAGE – only Members allowed
if (!isset($_SESSION['MemberID']) || $_SESSION['MemberType'] !== 'Member') {
    header('Location: /AULMS/login.php');
    exit;
}

// Use member nav (Borrow Book / My Dashboard / Logout)
$navContext = 'member';

// DB connection
require __DIR__ . '/../inc/database_template.php';

// Get up to 5 books; "cover" column is aliased as CoverImage for PHP
// Get all books
// Get all books
$sql = "
  SELECT 
      b.BookID,
       b.ISBN,
      b.BookTitle,
      b.Author,
      b.Publisher,
      b.Language,
      b.Category,
      b.cover AS CoverImage,
      bs.Status
  FROM books b
  LEFT JOIN (
      SELECT bs1.*
      FROM bookstatus bs1
      INNER JOIN (
          SELECT BookID, MAX(BookStatusID) AS MaxStatusID
          FROM bookstatus
          GROUP BY BookID
      ) latest
        ON bs1.BookID = latest.BookID
       AND bs1.BookStatusID = latest.MaxStatusID
  ) AS bs
    ON b.BookID = bs.BookID
  WHERE bs.Status <> 'Deleted' OR bs.Status IS NULL
  ORDER BY b.BookTitle ASC
";

$result = $conn->query($sql);


// Optional: show error if something still wrong
if (!$result) {
    die('SQL error: ' . $conn->error);
}

// Common header (this already opens <main id="main">)
require __DIR__ . '/../inc/header.php';
?>

<div class="container my-4 user-browse-main">

  <h1 class="page-title mb-4 text-center">Browse Books</h1>

  <!-- Form so user can select multiple books -->
  <form method="post" action="borrow_book.php">

    <!-- Grid of book cards -->
    <div class="row g-4">

      <?php if ($result && $result->num_rows > 0): ?>
        <?php while ($book = $result->fetch_assoc()): ?>
          <div class="col-md-4">
            <div class="book-card h-100 p-3 d-flex flex-column">

              <!-- Checkbox to select this book -->
              <div class="form-check mb-2">
                <input
                  class="form-check-input"
                  type="checkbox"
                  name="selected_books[]"
                  value="<?= (int)$book['BookID'] ?>"
                  id="book<?= (int)$book['BookID'] ?>"
                >
                <label class="form-check-label" for="book<?= (int)$book['BookID'] ?>">
                  Select this book
                </label>
              </div>

              <div class="d-flex gap-3">
                <?php if (!empty($book['CoverImage'])): ?>
                  <!-- Real cover image -->
                  <img
                    src="/AULMS/images/<?=
                      htmlspecialchars($book['CoverImage'])
                    ?>"
                    alt="Cover of <?= htmlspecialchars($book['BookTitle']) ?>"
                    class="book-cover-img"
                  >
                <?php else: ?>
                  <!-- Grey placeholder if no cover set -->
                  <div class="book-cover-placeholder"></div>
                <?php endif; ?>

                <div class="book-meta">
                  <p>
                    <span class="label">Book Title</span><br>
                    <?= htmlspecialchars($book['BookTitle']) ?>
                  </p>
                  <p>
                    <span class="label">Author</span><br>
                    <?= htmlspecialchars($book['Author']) ?>
                  </p>
                  <p>
                    <span class="label">Publisher</span><br>
                    <?= htmlspecialchars($book['Publisher']) ?>
                  </p>
                  <p>
                    <span class="label">ISBN</span><br>
                    <?= htmlspecialchars($book['ISBN']) ?>
                  </p>
                  <p>
                    <span class="label">Language</span><br>
                    <?= htmlspecialchars($book['Language']) ?>
                  </p>
                  <p>
                    <span class="label">Category</span><br>
                    <?= htmlspecialchars($book['Category']) ?>
                  </p>
                </div>
              </div>

              <div class="mt-3 d-flex flex-column gap-2">
                <!-- Single-book borrow still works -->
                <a
                  href="borrow_book.php?id=<?= (int)$book['BookID'] ?>"
                  class="btn btn-outline-primary w-100"
                >
                  Borrow Book
                </a>
              </div>
            </div>
          </div>
        <?php endwhile; ?>

      <?php else: ?>
        <div class="col-12">
          <p>No books found.</p>
        </div>
      <?php endif; ?>

    </div><!-- /.row -->

    <?php if ($result && $result->num_rows > 0): ?>
      <!-- Borrow all selected books -->
      <div class="mt-4 text-end">
        <button type="submit" class="btn btn-primary">
          Borrow Selected Books
        </button>
      </div>
    <?php endif; ?>

  </form>

</div><!-- /.user-browse-main -->

<?php
// Common footer (closes </main> and adds JS)
require __DIR__ . '/../inc/footer.php';
?>
