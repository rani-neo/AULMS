<?php
require __DIR__ . '/../../inc/database_template.php';

if (!isset($_SESSION['MemberID']) || $_SESSION['MemberType'] !== 'Admin') {
    header('Location: /AULMS/login.php');
    exit;
}
$navContext = 'admin_users';
require __DIR__ . '/../../inc/header.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $memberType = $_POST['member_type'] ?? 'Member';
    $firstName  = trim($_POST['first_name'] ?? '');
    $lastName   = trim($_POST['last_name'] ?? '');
    $email      = trim($_POST['email'] ?? '');
    $password   = $_POST['password'] ?? '';

    if ($firstName === '' || $lastName === '' || $email === '' || $password === '') {
        $error = 'Please fill in all fields.';
    } else {
        // check duplicate email
        $check = $conn->prepare("SELECT MemberID FROM users WHERE EmailAddress = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $res = $check->get_result();

        if ($res->num_rows > 0) {
            $error = 'A user with this email already exists.';
        } else {
            $passHash = md5($password);

            $stmt = $conn->prepare("
                INSERT INTO users (MemberType, FirstName, LastName, EmailAddress, PasswordMD5Hash)
                VALUES (?, ?, ?, ?, ?)
            ");
            $stmt->bind_param("sssss", $memberType, $firstName, $lastName, $email, $passHash);

            if ($stmt->execute()) {
                // redirect back to list
                header('Location: view_user.php?msg=created');
                exit;
            } else {
                $error = 'Error creating user.';
            }

            $stmt->close();
        }
        $check->close();
    }
}
?>
<h1 class="mb-3">Create User</h1>

<?php if ($error): ?>
  <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<div class="admin-page-inner admin-form-wrap">
  <form method="post" class="card p-4 shadow-sm">
    <div class="mb-3">
      <label class="form-label">Member Type</label>
      <select name="member_type" class="form-select">
        <option value="Member">Member</option>
        <option value="Admin">Admin</option>
      </select>
    </div>

    <div class="mb-3">
      <label class="form-label">First Name</label>
      <input type="text" name="first_name" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Last Name</label>
      <input type="text" name="last_name" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Email</label>
      <input type="email" name="email" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Password</label>
      <input type="password" name="password" class="form-control" required>
      <small class="text-muted">Stored as MD5 hash (for assignment only).</small>
    </div>

    <!-- Actions -->
    <button type="submit" class="btn btn-primary w-100 mb-2">
      Create User
    </button>
    <a href="view_user.php" class="btn btn-secondary w-100 mt-1">
      Cancel
    </a>
  </form>
</div>

<?php require __DIR__ . '/../../inc/footer.php'; ?>
