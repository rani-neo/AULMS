<?php
require __DIR__ . '/../../inc/database_template.php';

if (!isset($_SESSION['MemberID']) || $_SESSION['MemberType'] !== 'Admin') {
    header('Location: /AULMS/login.php');
    exit;
}

$userId = (int)($_GET['id'] ?? 0);

$stmt = $conn->prepare("SELECT * FROM users WHERE MemberID = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();
$navContext = 'admin_users';
require __DIR__ . '/../../inc/header.php';

if (!$user): ?>
  <div class="alert alert-danger">User not found.</div>
<?php require __DIR__ . '/../../inc/footer.php'; exit; endif;

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $memberType = $_POST['member_type'] ?? 'Member';
    $firstName  = trim($_POST['first_name'] ?? '');
    $lastName   = trim($_POST['last_name'] ?? '');
    $email      = trim($_POST['email'] ?? '');
    $password   = $_POST['password'] ?? '';

    if ($firstName === '' || $lastName === '' || $email === '') {
        $error = 'Please fill in required fields.';
    } else {
        if ($password !== '') {
            $passHash = md5($password);
            $update = $conn->prepare("
                UPDATE users
                SET MemberType=?, FirstName=?, LastName=?, EmailAddress=?, PasswordMD5Hash=?
                WHERE MemberID=?
            ");
            $update->bind_param("sssssi", $memberType, $firstName, $lastName, $email, $passHash, $userId);
        } else {
            $update = $conn->prepare("
                UPDATE users
                SET MemberType=?, FirstName=?, LastName=?, EmailAddress=?
                WHERE MemberID=?
            ");
            $update->bind_param("ssssi", $memberType, $firstName, $lastName, $email, $userId);
        }

        if ($update->execute()) {
            header('Location: view_user.php?msg=updated');
            exit;
        } else {
            $error = 'Error updating user.';
        }
        $update->close();
    }
}
?>

<h1 class="mb-4">Edit User</h1>

<?php if ($error): ?>
  <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<form method="post" class="card p-4 shadow-sm">
  <div class="mb-3">
    <label class="form-label">Member Type</label>
    <select name="member_type" class="form-select">
      <option value="Member" <?php if($user['MemberType']=='Member') echo 'selected'; ?>>Member</option>
      <option value="Admin" <?php if($user['MemberType']=='Admin') echo 'selected'; ?>>Admin</option>
    </select>
  </div>

  <div class="mb-3">
    <label class="form-label">First Name</label>
    <input type="text" name="first_name" class="form-control"
           value="<?php echo htmlspecialchars($user['FirstName']); ?>" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Last Name</label>
    <input type="text" name="last_name" class="form-control"
           value="<?php echo htmlspecialchars($user['LastName']); ?>" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Email</label>
    <input type="email" name="email" class="form-control"
           value="<?php echo htmlspecialchars($user['EmailAddress']); ?>" required>
  </div>

  <div class="mb-3">
    <label class="form-label">New Password (leave blank to keep existing)</label>
    <input type="password" name="password" class="form-control">
  </div>

  <button type="submit" class="btn btn-primary">Save Changes</button>
  <a href="view_user.php" class="btn btn-secondary">Cancel</a>
</form>

<?php
// Correct footer include (back to AULMS, then inc/footer.php)
require __DIR__ . '/../../inc/footer.php';
?>

