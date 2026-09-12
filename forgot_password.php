```php
<?php
session_start();

$navContext = 'public';

// Database connection
require __DIR__ . '/inc/database_template.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email           = trim($_POST['email'] ?? '');
    $newPassword     = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    // Basic validation
    if ($email === '' || $newPassword === '' || $confirmPassword === '') {

        $error = 'Please fill in all fields.';

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = 'Please enter a valid email address.';

    } elseif (strlen($newPassword) < 6) {

        $error = 'Password must be at least 6 characters long.';

    } elseif ($newPassword !== $confirmPassword) {

        $error = 'The passwords do not match.';

    } else {

        // Check whether the email exists
        $stmt = $conn->prepare("
            SELECT MemberID, MemberType, FirstName, LastName, EmailAddress
            FROM users
            WHERE EmailAddress = ?
            LIMIT 1
        ");

        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();
        $user   = $result->fetch_assoc();

        $stmt->close();

        if (!$user) {

            $error = 'No account was found with that email address.';

        } else {

            // Your AULMS login uses MD5, so keep the same format
            $passwordHash = md5($newPassword);

            $update = $conn->prepare("
                UPDATE users
                SET PasswordMD5Hash = ?
                WHERE MemberID = ?
            ");

            $update->bind_param(
                "si",
                $passwordHash,
                $user['MemberID']
            );

            if ($update->execute()) {

                $success = 'Password reset successfully. You can now log in with your new password.';

            } else {

                $error = 'Unable to reset the password. Please try again.';
            }

            $update->close();
        }
    }
}

// Load header
require __DIR__ . '/inc/header.php';
?>

<div class="signup-wrapper">
  <div class="signup-inner">

    <h1 class="mb-4 text-center">Forgot Password</h1>

    <?php if ($success): ?>

      <div class="alert alert-success">
        <?= htmlspecialchars($success) ?>
      </div>

      <div class="text-center mt-3">
        <a href="login.php" class="btn btn-primary">
          Back to Login
        </a>
      </div>

    <?php else: ?>

      <?php if ($error): ?>
        <div class="alert alert-danger">
          <?= htmlspecialchars($error) ?>
        </div>
      <?php endif; ?>

      <div class="auth-card lms-card login-card">

        <form method="post">

          <div class="mb-3">
            <label class="form-label">Email address</label>

            <input
              type="email"
              name="email"
              class="form-control"
              placeholder="Enter your registered email"
              required
            >
          </div>

          <div class="mb-3">
            <label class="form-label">New Password</label>

            <input
              type="password"
              name="new_password"
              class="form-control"
              placeholder="Enter new password"
              minlength="6"
              required
            >
          </div>

          <div class="mb-3">
            <label class="form-label">Confirm New Password</label>

            <input
              type="password"
              name="confirm_password"
              class="form-control"
              placeholder="Confirm new password"
              minlength="6"
              required
            >
          </div>

          <button
            type="submit"
            class="btn btn-primary w-100 mb-3"
          >
            Reset Password
          </button>

          <div class="text-center">
            <a
              href="login.php"
              class="text-decoration-none"
            >
              Back to Login
            </a>
          </div>

        </form>

      </div>

    <?php endif; ?>

  </div>
</div>

<?php require __DIR__ . '/inc/footer.php'; ?>
```
