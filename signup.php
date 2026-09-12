<?php
session_start();

$navContext = 'public'; // show public nav (Login + Sign up)

// DB connection
require __DIR__ . '/inc/database_template.php';

$signupError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName = trim($_POST['first_name'] ?? '');
    $lastName  = trim($_POST['last_name'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $password  = $_POST['password'] ?? '';
    $confirm   = $_POST['confirm_password'] ?? '';

    // ---- Basic validation ----
    if ($firstName === '' || $lastName === '' || $email === '' || $password === '' || $confirm === '') {
        $signupError = 'Please complete all fields.';
    } elseif ($password !== $confirm) {
        $signupError = 'Passwords do not match.';
    } else {
        // ---- Check if email already exists ----
        $check = $conn->prepare("SELECT MemberID FROM users WHERE EmailAddress = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $checkResult = $check->get_result();

        if ($checkResult->num_rows > 0) {
            $signupError = 'An account with this email already exists.';
        } else {
            // ---- Create account ----
            $passwordHash = md5($password); // required by LMS design

            $stmt = $conn->prepare("
                INSERT INTO users (MemberType, FirstName, LastName, EmailAddress, PasswordMD5Hash)
                VALUES ('Member', ?, ?, ?, ?)
            ");
            $stmt->bind_param("ssss", $firstName, $lastName, $email, $passwordHash);

            if ($stmt->execute()) {
                $stmt->close();
                $check->close();
                header("Location: login.php?registered=1");
                exit;
            } else {
                $signupError = 'Something went wrong while creating your account. Please try again.';
            }

            $stmt->close();
        }

        $check->close();
    }
}

// Load header AFTER setting $navContext
require __DIR__ . '/inc/header.php';
?>

<div class="signup-wrapper">
  <div class="signup-inner">

    <h1 class="mb-4 text-center">Sign Up</h1>

    <div class="auth-card lms-card">
      <?php if ($signupError): ?>
        <div class="alert alert-danger">
          <?= htmlspecialchars($signupError) ?>
        </div>
      <?php endif; ?>

      <form action="signup.php" method="post">
        <div class="mb-3">
          <label class="form-label" for="first_name">First Name</label>
          <input type="text" class="form-control" id="first_name" name="first_name" required>
        </div>

        <div class="mb-3">
          <label class="form-label" for="last_name">Last Name</label>
          <input type="text" class="form-control" id="last_name" name="last_name" required>
        </div>

        <div class="mb-3">
          <label class="form-label" for="email">Email Address</label>
          <input type="email" class="form-control" id="email" name="email" required>
        </div>

        <div class="mb-3">
          <label class="form-label" for="password">Password</label>
          <input type="password" class="form-control" id="password" name="password" required>
        </div>

        <div class="mb-3">
          <label class="form-label" for="confirm_password">Confirm Password</label>
          <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
        </div>

        <button type="submit" class="btn btn-primary w-100 mb-2">Create Account</button>

        <div class="text-center mt-2">
          <span class="small">
            Already have an account?
            <a href="login.php" class="text-decoration-none">Login</a>
          </span>
        </div>

      </form>
    </div>

  </div>
</div>

<?php require __DIR__ . '/inc/footer.php'; ?>
