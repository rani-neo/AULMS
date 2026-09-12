<?php
require __DIR__ . '/../../inc/database_template.php';

if (!isset($_SESSION['MemberID']) || $_SESSION['MemberType'] !== 'Admin') {
    header('Location: /AULMS/login.php');
    exit;
}

$userId = (int)($_GET['id'] ?? 0);

if ($userId > 0) {
    // Check if user still has books on loan
    $check = $conn->prepare("
        SELECT COUNT(*) AS cnt
        FROM bookstatus
        WHERE MemberID = ? AND Status = 'Onloan'
    ");
    $check->bind_param("i", $userId);
    $check->execute();
    $res = $check->get_result()->fetch_assoc();
    $check->close();

    if ($res['cnt'] > 0) {
        header('Location: view_user.php?error=has_loans');
        exit;
    }

    // Safe to delete
    $del = $conn->prepare("DELETE FROM users WHERE MemberID = ?");
    $del->bind_param("i", $userId);
    $del->execute();
    $del->close();
}

// Always go back to list with a message
header('Location: view_user.php?msg=deleted');
exit;
