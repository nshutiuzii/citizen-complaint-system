<?php
function e(?string $value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function set_flash(string $type, string $message): void {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash(): ?array {
    if (!empty($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

function generate_reference_number(PDO $pdo): string {
    $year = date('Y');
    $prefix = "CMP-{$year}-";
    $stmt = $pdo->prepare("SELECT reference_number FROM complaints WHERE reference_number LIKE ? ORDER BY id DESC LIMIT 1");
    $stmt->execute([$prefix . '%']);
    $last = $stmt->fetchColumn();
    $next = $last ? ((int)substr($last, -6) + 1) : 1;
    return $prefix . str_pad((string)$next, 6, '0', STR_PAD_LEFT);
}

function status_badge(string $status): string {
    $map = [
        'Submitted'           => 'secondary',
        'Under Review'        => 'info',
        'Assigned'            => 'primary',
        'Under Investigation' => 'warning text-dark',
        'Resolved'            => 'success',
        'Closed'              => 'dark',
        'Rejected'            => 'danger',
        'Reopened'            => 'warning text-dark',
        'Escalated'           => 'danger',
    ];
    $cls = $map[$status] ?? 'secondary';
    return '<span class="badge bg-' . $cls . '">' . e($status) . '</span>';
}

function priority_badge(string $priority): string {
    $map = ['low' => 'light text-dark border', 'medium' => 'info', 'high' => 'warning text-dark', 'urgent' => 'danger'];
    return '<span class="badge bg-' . ($map[$priority] ?? 'secondary') . '">' . e(ucfirst($priority)) . '</span>';
}

function log_audit(PDO $pdo, ?int $userId, string $action, ?string $entityType = null, ?int $entityId = null, ?string $details = null): void {
    $ip = $_SERVER['REMOTE_ADDR'] ?? null;
    $hashPayload = json_encode([$userId, $action, $entityType, $entityId, $details, date('c')]);
    $eventHash = hash('sha256', $hashPayload);
    $stmt = $pdo->prepare("INSERT INTO audit_logs (user_id, action, entity_type, entity_id, details, ip_address, event_hash) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$userId, $action, $entityType, $entityId, $details, $ip, $eventHash]);
}

function handle_evidence_upload(PDO $pdo, int $complaintId, int $userId, string $fileKey, string $type = 'submission'): array {
    $uploaded = [];
    if (empty($_FILES[$fileKey]['name'][0])) {
        return $uploaded;
    }
    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0755, true);
    }
    $allowedMime = [
        'image/jpeg'      => 'jpg',
        'image/png'       => 'png',
        'image/webp'      => 'webp',
        'application/pdf' => 'pdf',
    ];
    $finfo = new finfo(FILEINFO_MIME_TYPE);

    foreach ($_FILES[$fileKey]['name'] as $i => $origName) {
        if ($_FILES[$fileKey]['error'][$i] !== UPLOAD_ERR_OK) continue;
        $tmp  = $_FILES[$fileKey]['tmp_name'][$i];
        $size = (int)$_FILES[$fileKey]['size'][$i];
        if ($size > MAX_UPLOAD_SIZE) continue;

        $mime = $finfo->file($tmp);
        if (!isset($allowedMime[$mime])) continue;

        $storedName = bin2hex(random_bytes(16)) . '.' . $allowedMime[$mime];
        if (move_uploaded_file($tmp, UPLOAD_DIR . $storedName)) {
            $stmt = $pdo->prepare("INSERT INTO complaint_evidence (complaint_id, uploaded_by, evidence_type, original_name, file_path, mime_type, file_size) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$complaintId, $userId, $type, basename($origName), 'uploads/complaints/' . $storedName, $mime, $size]);
            $uploaded[] = $storedName;
        }
    }
    return $uploaded;
}
