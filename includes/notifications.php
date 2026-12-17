<?php
function create_notification(PDO $pdo, int $userId, ?int $complaintId, string $title, string $message): void {
    $stmt = $pdo->prepare("INSERT INTO notifications (user_id, complaint_id, title, message) VALUES (?, ?, ?, ?)");
    $stmt->execute([$userId, $complaintId, $title, $message]);
}

function unread_notification_count(PDO $pdo, int $userId): int {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0");
    $stmt->execute([$userId]);
    return (int)$stmt->fetchColumn();
}
