<?php
require __DIR__ . '/../../inc/database_template.php';

if (!isset($_SESSION['MemberID']) || $_SESSION['MemberType'] !== 'Admin') {
    header('Location: /AULMS/login.php');
    exit;
}
$navContext = 'admin_users';
$hideManageUsers = true;
require __DIR__ . '/../../inc/header.php';


// Fetch all users
$result = $conn->query("
    SELECT MemberID, MemberType, FirstName, LastName, EmailAddress
    FROM users
    ORDER BY MemberID ASC
");
?>

<h1 class="mb-4">Registered Users</h1>

<div class="mb-3 text-end">
    <a href="create_user.php" class="btn btn-primary">+ Create New User</a>
</div>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>Member ID</th>
            <th>Full Name</th>
            <th>Email</th>
            <th>Member Type</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
    <?php while ($row = $result->fetch_assoc()): ?>

        <?php
        // Format Member ID
        $prefix = ($row['MemberType'] === 'Admin') ? 'A' : 'M';
        $memberCode = $prefix . str_pad($row['MemberID'], 4, '0', STR_PAD_LEFT);
        ?>

        <tr>
            <td><?php echo $memberCode; ?></td>
            <td><?php echo htmlspecialchars($row['FirstName'] . ' ' . $row['LastName']); ?></td>
            <td><?php echo htmlspecialchars($row['EmailAddress']); ?></td>
            <td><?php echo htmlspecialchars($row['MemberType']); ?></td>
            <td>Active</td>
            <td>
                <a href="edit_user.php?id=<?php echo $row['MemberID']; ?>" class="btn btn-sm btn-primary">Edit</a>
                <a href="delete_user.php?id=<?php echo $row['MemberID']; ?>"
                   class="btn btn-sm btn-danger"
                   onclick="return confirm('Are you sure you want to delete this user?');">
                   Delete
                </a>
            </td>
        </tr>

    <?php endwhile; ?>
    </tbody>
</table>

<?php require __DIR__ . '/../../inc/footer.php'; ?>
