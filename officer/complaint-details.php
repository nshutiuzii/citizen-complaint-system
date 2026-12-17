<?php
$pageTitle = 'Manage Complaint';
require_once __DIR__ . '/../includes/header.php';
require_role('officer');
$uid = current_user_id();
$cid = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT c.*, cat.name AS category_name, u.full_name AS citizen_name, u.phone AS citizen_phone FROM complaints c JOIN categories cat ON cat.id=c.category_id JOIN users u ON u.id=c.citizen_id WHERE c.id=? AND c.assigned_officer_id=?");
$stmt->execute([$cid, $uid]);
$c = $stmt->fetch();
if (!$c) die('Complaint not found or not assigned to you.');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $newStatus = $_POST['status'] ?? $c['status'];
    $comment = trim($_POST['comment'] ?? '');
    $allowed = ['Under Review','Under Investigation','Resolved','Rejected','Escalated'];
    if (in_array($newStatus, $allowed, true) && $comment) {
        $resolvedAt = $newStatus === 'Resolved' ? date('Y-m-d H:i:s') : $c['resolved_at'];
        $pdo->prepare("UPDATE complaints SET status=?, resolved_at=? WHERE id=?")->execute([$newStatus, $resolvedAt, $cid]);
        $pdo->prepare("INSERT INTO complaint_updates (complaint_id, updated_by, previous_status, new_status, comment, is_public) VALUES (?, ?, ?, ?, ?, 1)")->execute([$cid, $uid, $c['status'], $newStatus, $comment]);
        handle_evidence_upload($pdo, $cid, $uid, 'evidence', 'resolution');
        create_notification($pdo, (int)$c['citizen_id'], $cid, "Complaint {$newStatus}", "Your complaint {$c['reference_number']} was updated to {$newStatus}.");
        log_audit($pdo, $uid, 'STATUS_UPDATED', 'complaints', $cid, "{$c['status']} -> {$newStatus}");
        set_flash('success', 'Complaint updated successfully.');
        header("Location: complaint-details.php?id={$cid}"); exit;
    }
}
$updates = $pdo->prepare("SELECT u.*, usr.full_name FROM complaint_updates u JOIN users usr ON usr.id=u.updated_by WHERE u.complaint_id=? ORDER BY u.created_at DESC");
$updates->execute([$cid]);
$ev = $pdo->prepare("SELECT * FROM complaint_evidence WHERE complaint_id=?"); $ev->execute([$cid]);
?>
<div class="container-fluid"><div class="row">
  <?php require_once __DIR__ . '/../includes/sidebar.php'; ?>
  <div class="col-md-9 col-lg-10 p-4">
    <h3 class="fw-bold mb-1"><?= e($c['reference_number']) ?>: <?= e($c['title']) ?></h3>
    <p class="text-muted">Citizen: <?= e($c['citizen_name']) ?> (<?= e($c['citizen_phone']) ?>) &bull; Current Status: <?= status_badge($c['status']) ?></p>
    <div class="row g-4">
      <div class="col-lg-7">
        <div class="card-clean p-4 mb-4"><h6>Description</h6><p><?= nl2br(e($c['description'])) ?></p><small class="text-muted">Location: <?= e($c['location_text']) ?></small></div>
        <div class="card-clean p-4"><h6>History</h6><div class="timeline">
          <?php foreach ($updates->fetchAll() as $u): ?>
            <div class="timeline-item"><strong><?= e($u['new_status']) ?></strong> <small class="text-muted"><?= e($u['created_at']) ?> by <?= e($u['full_name']) ?></small><p class="small mb-0"><?= nl2br(e($u['comment'])) ?></p></div>
          <?php endforeach; ?>
        </div></div>
      </div>
      <div class="col-lg-5">
        <div class="card-clean p-4 mb-4">
          <h6 class="fw-bold mb-3">Update Status &amp; Respond</h6>
          <form method="POST" enctype="multipart/form-data"><?= csrf_field() ?>
            <div class="mb-3"><label class="form-label">New Status</label>
              <select name="status" class="form-select">
                <option>Under Review</option><option>Under Investigation</option><option>Resolved</option><option>Rejected</option><option>Escalated</option>
              </select>
            </div>
            <div class="mb-3"><label class="form-label">Investigation Findings / Response *</label><textarea name="comment" rows="4" class="form-control" required></textarea></div>
            <div class="mb-3"><label class="form-label">Resolution Evidence (optional)</label><input type="file" name="evidence[]" class="form-control" multiple></div>
            <button class="btn btn-accent w-100">Save Update</button>
          </form>
        </div>
        <div class="card-clean p-4"><h6>Evidence Files</h6>
          <?php foreach ($ev->fetchAll() as $f): ?>
            <div><a href="<?= BASE_URL . '/' . e($f['file_path']) ?>" target="_blank" class="small"><?= e($f['original_name']) ?> (<?= e($f['evidence_type']) ?>)</a></div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</div></div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
