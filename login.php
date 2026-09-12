<?php
session_start(); 

$navContext = 'public';  // show public navbar (Login + Signup)

// Database connection
require __DIR__ . '/inc/database_template.php';

$error         = '';
$registeredMsg = '';

// Show success if redirected from signup
if (isset($_GET['registered'])) {
    $registeredMsg = 'Account created successfully. Please log in.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {

        $error = 'Please enter both email and password.';

    } else {

        // MD5 per LMS requirement
        $passHash = md5($password);

        $stmt = $conn->prepare("
            SELECT MemberID, MemberType, FirstName, LastName, EmailAddress
            FROM users
            WHERE EmailAddress = ? AND PasswordMD5Hash = ?
            LIMIT 1
        ");
        $stmt->bind_param("ss", $email, $passHash);
        $stmt->execute();
        $result = $stmt->get_result();
        $user   = $result->fetch_assoc();
        $stmt->close();

        if ($user) {
            // Store user session data
            $_SESSION['MemberID']   = (int)$user['MemberID'];
            $_SESSION['MemberType'] = $user['MemberType'];
            $_SESSION['FirstName']  = $user['FirstName'];
            $_SESSION['Email']      = $user['EmailAddress'];

            // Redirect by role
            if ($user['MemberType'] === 'Admin') {
                header('Location: /AULMS/Admin_dashboard/admin_dashboard.php');
            } else {
                header('Location: /AULMS/User_dashboard/user_dashboard.php');
            }
            exit;

        } else {
            $error = 'Invalid email or password.';
        }
    }
}

// Load header AFTER setting $navContext
require __DIR__ . '/inc/header.php';
?>

<div class="signup-wrapper">
  <div class="signup-inner">

    <h1 class="mb-4 text-center">Login</h1>

    <?php if ($registeredMsg): ?>
      <div class="alert alert-success">
        <?= htmlspecialchars($registeredMsg) ?>
      </div>
    <?php endif; ?>

    <?php if ($error): ?>
      <div class="alert alert-danger">
        <?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>

    <!-- Larger, wider form card -->
    <div class="auth-card lms-card login-card">
      <form method="post">

        <div class="mb-3">
          <label class="form-label">Email address</label>
          <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Password</label>
          <input type="password" name="password" class="form-control" required>
        </div>

        <!-- Forgot password -->
        <div class="text-end mb-3">
          <a href="forgot_password.php" class="small text-decoration-none">
            Forgot password?
          </a>
        </div>

        <button type="submit" class="btn btn-primary w-100 mb-3">Login</button>

        <!-- ADD THIS → Don't have an account -->
        <div class="text-center">
          <span class="small">
            Don’t have an account?
            <a href="signup.php" class="text-decoration-none">Create Account</a>
          </span>
        </div>

      </form>
    </div>

  </div>
</div>

<?php require __DIR__ . '/inc/footer.php'; ?>
