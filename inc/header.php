<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// $navContext is set by each page: 'public', 'member', 'admin_books', 'admin_users', etc.
$context = $navContext ?? 'public';

// Helper: is this an admin page?
$isAdmin = in_array($context, ['admin', 'admin_books', 'admin_users'], true);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Australian University LMS</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- 1. Bootstrap FIRST -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
        rel="stylesheet">

  <!-- 2. Global AULMS CSS (applies to everything) -->
  <link rel="stylesheet" href="/AULMS/css/aulms.css">

  <!-- 3. Admin styles (only on admin pages) -->
  <?php if ($isAdmin): ?>
    <link rel="stylesheet" href="/AULMS/Admin_dashboard/css/admin.css">
  <?php endif; ?>

  <!-- 4. User dashboard styles (only on member pages) -->
  <?php if ($context === 'member'): ?>
    <link rel="stylesheet" href="/AULMS/User_dashboard/css/user.css">
  <?php endif; ?>
</head>

<body class="<?php echo $isAdmin ? 'admin-body' : ''; ?>">

<header class="border-bottom mb-3">
  <nav class="navbar navbar-expand-lg navbar-light bg-white">
    <div class="container">

      <!-- Brand: logo + site name -->
      <a class="navbar-brand d-flex align-items-center fw-bold" href="/AULMS/index.html">
        <img
          src="/AULMS/images/aulms_logo.jpg"
          alt="Australian University Library logo"
          class="me-2 header-logo"
        >
        <span>Australian University Library</span>
      </a>

      <div class="ms-auto">
        <?php if ($context === 'public'): ?>

          <a href="/AULMS/login.php" class="btn btn-outline-primary btn-sm">Login</a>
          <a href="/AULMS/signup.php" class="btn btn-primary btn-sm ms-2">Sign up</a>

        <?php elseif ($context === 'member'): ?>

          <!-- Member navigation: Browse Book / My Dashboard / Logout -->
          <a href="/AULMS/User_dashboard/browse_book.php"
             class="btn btn-primary btn-sm browse-btn me-2">
            Browse Books
          </a>

          <a href="/AULMS/User_dashboard/user_dashboard.php"
             class="btn btn-outline-secondary btn-sm ms-2">
            My Dashboard
          </a>

          <a href="/AULMS/logout.php" class="btn btn-danger btn-sm ms-2">
            Logout
          </a>

        <?php elseif ($context === 'admin_books'): ?>

          <a href="/AULMS/Admin_dashboard/admin_dashboard.php"
             class="btn btn-outline-secondary btn-sm">
            Dashboard
          </a>
          <a href="/AULMS/Admin_dashboard/book/view_book.php"
             class="btn btn-primary btn-sm ms-2">
            Manage Books
          </a>
          <a href="/AULMS/Admin_dashboard/user/view_user.php"
             class="btn btn-outline-primary btn-sm ms-2">
            Manage Users
          </a>
          <a href="/AULMS/logout.php" class="btn btn-danger btn-sm ms-2">Logout</a>

        <?php elseif ($context === 'admin_users'): ?>

          <a href="/AULMS/Admin_dashboard/admin_dashboard.php"
             class="btn btn-outline-secondary btn-sm">
            Dashboard
          </a>
          <a href="/AULMS/Admin_dashboard/user/view_user.php"
             class="btn btn-primary btn-sm ms-2">
            Manage Users
          </a>
          <a href="/AULMS/Admin_dashboard/book/view_book.php"
             class="btn btn-outline-primary btn-sm ms-2">
            Manage Books
          </a>
          <a href="/AULMS/logout.php" class="btn btn-danger btn-sm ms-2">Logout</a>

        <?php endif; ?>
      </div>

    </div> <!-- /.container -->
  </nav>
</header>

<?php if ($isAdmin): ?>
  <!-- ADMIN PAGES: use #admin-main so we can control scroll -->
  <main class="container my-4" id="admin-main">
<?php else: ?>
  <!-- NORMAL PAGES -->
  <main class="container my-4" id="main">
<?php endif; ?>
