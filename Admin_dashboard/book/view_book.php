<?php
// view_book.php
// Location: AULMS/Admin_dashboard/book/view_book.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Only admin allowed
if (!isset($_SESSION['MemberID']) || $_SESSION['MemberType'] !== 'Admin') {
    header('Location: /AULMS/login.php');
    exit;
}

// For header nav highlighting
$navContext = 'admin_books';

// DB connection
require __DIR__ . '/../../inc/database_template.php';

$actionError = '';
$searchTerm  = '';

// ✅ HANDLE TOP BUTTON ACTIONS (Search / Clear / Edit / Delete / Return)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'search') {
        // 🔎 SEARCH: capture term, use in query
        $searchTerm = trim($_POST['search'] ?? '');

    } elseif ($action === 'clear') {
        // 🔄 CLEAR: reset term so all books show
        $searchTerm = '';

    } else {
        // For edit / delete / return we need selected books
        $selectedIds = $_POST['book_select'] ?? [];

        if (empty($selectedIds)) {
            $actionError = 'Please select at least one book.';
        } else {
            // Use only the first selected book for now
            $bookId = (int)$selectedIds[0];

            if ($action === 'edit') {
                header('Location: /AULMS/Admin_dashboard/book/edit_book.php?id=' . $bookId);
                exit;
            } elseif ($action === 'delete') {
                //  redirect to delete page
                header('Location: /AULMS/Admin_dashboard/book/delete_book.php?id=' . $bookId);
                exit;
            } elseif ($action === 'return') {
                //  redirect to return page
                header('Location: /AULMS/Admin_dashboard/book/return_book.php?id=' . $bookId);
                exit;
            }
        }
    }
}

// Common header (opens <main>)
require __DIR__ . '/../../inc/header.php';

// Fetch books (optionally filtered by search)
$sqlBase = "
    SELECT 
        b.BookID,
        b.ISBN,
        b.BookTitle,
        b.Author,
        b.Publisher,
        b.Language,
        b.Category,
        b.cover,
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
";

if ($searchTerm !== '') {
    // Filter by title, author, ISBN or category
    $sql = $sqlBase . "
        WHERE b.BookTitle LIKE ?
           OR b.Author    LIKE ?
           OR b.ISBN      LIKE ?
           OR b.Category  LIKE ?
        ORDER BY b.BookID ASC
    ";

    $like = '%' . $searchTerm . '%';

    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ssss', $like, $like, $like, $like);
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();
} else {
    $sql = $sqlBase . " ORDER BY b.BookID ASC";
    $result = $conn->query($sql);
}
?>

<h1 class="h4 mb-1">Manage Books</h1>
<p class="text-muted mb-3">
    View, add, edit, delete and manage returned books.
</p>

<?php if (!empty($actionError)): ?>
  <div class="alert alert-danger py-2">
    <?php echo htmlspecialchars($actionError); ?>
  </div>
<?php endif; ?>

<!-- Wrap toolbar + table in ONE form -->
<form method="post" id="bookActionsForm">

  <!-- Top bar: search + action buttons -->
  <div class="row align-items-center mb-3 g-2">
      <!-- Search area -->
      <div class="col-lg-6">
          <div class="d-flex" role="search">
              <input class="form-control form-control-sm me-2"
                     type="search"
                     name="search"
                     placeholder="Search by title, author, ISBN, category"
                     value="<?php echo htmlspecialchars($searchTerm); ?>">
              
              <!-- Search submits with action=search -->
              <button class="btn btn-outline-primary btn-sm"
                      type="submit"
                      name="action"
                      value="search">
                  Search
              </button>

              <!--  Show all / clear search -->
     <button class="btn btn-secondary btn-sm ms-2"
        type="submit"
        name="action"
        value="clear">
    Show all
</button>

          </div>
      </div>

      <div class="col-lg-3"></div>

      <!-- Action buttons on the right -->
      <div class="col-lg-3 text-lg-end">
          <div class="btn-group">
              <!-- ADD goes to separate page -->
              <a href="add_book.php" class="btn btn-primary btn-sm">
                  Add
              </a>

              <!-- EDIT (needs 1 selected) -->
              <button type="submit"
                      name="action"
                      value="edit"
                      class="btn btn-outline-secondary btn-sm">
                  Edit
              </button>

              <!-- DELETE -->
              <button type="submit"
                      name="action"
                      value="delete"
                      class="btn btn-outline-danger btn-sm">
                  Delete
              </button>

              <!-- RETURN -->
              <button type="submit"
                      name="action"
                      value="return"
                      class="btn btn-outline-success btn-sm">
                  Return
              </button>
          </div>
      </div>
  </div>

  <!-- BOOK TABLE -->
  <div class="table-responsive">
     <table class="table table-bordered table-striped align-middle admin-books-table">
          <thead class="table-light">
              <tr>
                  <th style="width:40px;">
                      <input type="checkbox" id="checkAll">
                  </th>
                  <th>ID</th>
                  <th>ISBN</th>
                  <th>Image</th>
                  <th>Title</th>
                  <th>Author</th>
                  <th>Publisher</th>
                  <th>Language</th>
                  <th>Category</th>
                  <th>Status</th>
              </tr>
          </thead>
          <tbody>

          <?php if ($result && $result->num_rows > 0): ?>
              <?php while ($row = $result->fetch_assoc()): ?>
                  <?php
                      $status = $row['Status'] ?? 'Available';
                      $statusClass = ($status === 'Overdue') ? 'text-danger fw-bold' : '';
                  ?>

                  <tr>
                      <td>
                          <input type="checkbox"
                                 name="book_select[]"
                                 value="<?php echo (int)$row['BookID']; ?>">
                      </td>
                      <td><?php echo htmlspecialchars($row['BookID']); ?></td>
                      <td><?php echo htmlspecialchars($row['ISBN']); ?></td>

                      <td>
                          <?php if (!empty($row['cover'])): ?>
                              <img src="/AULMS/images/<?php echo htmlspecialchars($row['cover']); ?>"
                                   style="width:40px;height:60px;object-fit:cover;"
                                   alt="Cover of <?php echo htmlspecialchars($row['BookTitle']); ?>">
                          <?php else: ?>
                              <span class="text-muted small">No Image</span>
                          <?php endif; ?>
                      </td>

                      <td><?php echo htmlspecialchars($row['BookTitle']); ?></td>
                      <td><?php echo htmlspecialchars($row['Author']); ?></td>
                      <td><?php echo htmlspecialchars($row['Publisher']); ?></td>
                      <td><?php echo htmlspecialchars($row['Language']); ?></td>
                      <td><?php echo htmlspecialchars($row['Category']); ?></td>

                      <td class="<?php echo $statusClass; ?>">
                          <?php echo htmlspecialchars($status); ?>
                      </td>
                  </tr>

              <?php endwhile; ?>
          <?php else: ?>
              <tr>
                  <td colspan="10" class="text-center text-muted">
                      No books found.
                  </td>
              </tr>
          <?php endif; ?>

          </tbody>
      </table>
  </div>

</form>

<?php require __DIR__ . '/../../inc/footer.php'; ?>
