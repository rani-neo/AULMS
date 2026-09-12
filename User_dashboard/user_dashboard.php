<?php
// User_dashboard/user_dashboard.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Only members can see this page
if (!isset($_SESSION['MemberID']) || $_SESSION['MemberType'] !== 'Member') {
    header('Location: /AULMS/login.php');
    exit;
}

$memberId  = (int) $_SESSION['MemberID'];
$firstName = $_SESSION['FirstName'] ?? 'Member';

// Tell the header we are on a MEMBER page (so it shows Browse Book, My Dashboard, Logout)
$navContext = 'member';

// DB connection
require __DIR__ . '/../inc/database_template.php';

// Get all books this member currently has Onloan
$sql = "
  SELECT
    b.BookID,
    b.BookTitle,
    b.Author,
    b.Publisher,
    b.ISBN,
    b.Language,
    b.Category,
    b.cover AS CoverImage,
    bs.AppliedDate
  FROM books b
  JOIN bookstatus bs
    ON bs.BookID = b.BookID
   AND bs.MemberID = ?
   AND bs.Status = 'Onloan'
  ORDER BY bs.AppliedDate DESC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $memberId);
$stmt->execute();
$result = $stmt->get_result();

// Shared header (includes <!doctype>, <html>, <body>, navbar, and opens <main>)
require __DIR__ . '/../inc/header.php';
?>

<div class="my-4">

  <!-- Dashboard header -->
  <div class="mb-4">
    <h1 class="h4 mb-1">
      Welcome, <?php echo htmlspecialchars($firstName); ?>
    </h1>
    <p class="text-muted mb-0">Here are your current loans.</p>
  </div>

  <!-- Loans card -->
  <section class="lms-card table-lms" role="region" aria-label="My Borrowed Books">
    <h2 class="h5 mb-3">My Borrowed Books</h2>

    <div class="table-responsive">
      <table class="table mb-0" summary="List of books you have borrowed with due dates">
        <thead class="table-light">
          <tr>
            <th scope="col">Title</th>
            <th scope="col">Borrowed On</th>
            <th scope="col">Due Date</th>
          </tr>
        </thead>
        <tbody>
        <?php if ($result->num_rows > 0): ?>
          <?php while ($book = $result->fetch_assoc()): ?>
            <?php
              // 14-day loan period
              $borrowedDate = $book['AppliedDate'];
              $borrowedTs   = strtotime($borrowedDate);
              $dueTs        = strtotime('+14 days', $borrowedTs);
              $borrowedFmt  = date('d M Y', $borrowedTs);
              $dueFmt       = date('d M Y', $dueTs);
            ?>
            <tr>
              <td><?php echo htmlspecialchars($book['BookTitle']); ?></td>
              <td><?php echo htmlspecialchars($borrowedFmt); ?></td>
              <td><?php echo htmlspecialchars($dueFmt); ?></td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr>
            <td colspan="3">You have no books on loan at the moment.</td>
          </tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </section>

</div>

<?php
// Shared footer (closes </main>, </body>, </html>)
require __DIR__ . '/../inc/footer.php';
?>
