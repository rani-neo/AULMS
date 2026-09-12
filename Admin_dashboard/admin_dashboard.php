<?php
// AULMS/Admin_dashboard/admin_dashboard.php

// Go up one level (Admin_dashboard → AULMS) then into inc/
require __DIR__ . '/../inc/database_template.php';

if (!isset($_SESSION['MemberID']) || $_SESSION['MemberType'] !== 'Admin') {
    header('Location: /AULMS/login.php');
    exit;
}

// Common header
require __DIR__ . '/../inc/header.php';
?>

<h1 class="mb-4">Admin Dashboard</h1>

<p class="lead">
  Welcome, <strong><?php echo htmlspecialchars($_SESSION['FirstName'] ?? 'Admin'); ?></strong>!
</p>

<div class="d-flex flex-wrap gap-3 mb-4">
  <a href="/AULMS/Admin_dashboard/book/view_book.php" class="btn btn-primary">
    Manage Books
  </a>

  <a href="/AULMS/Admin_dashboard/user/view_user.php" class="btn btn-secondary">
    Manage Users
  </a>

  <a href="/AULMS/logout.php" class="btn btn-outline-danger">
    Logout
  </a>
</div>

<?php
// Correct footer include (back to AULMS, then inc/footer.php)
require __DIR__ . '/../inc/footer.php';
?>
