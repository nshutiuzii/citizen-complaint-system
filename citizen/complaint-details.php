<?php
$pageTitle = 'Complaint Details';
require_once __DIR__ . '/../includes/header.php';
require_role('citizen');
$uid = current_user_id();
$cid = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT c.*, cat.name AS category_name, i.name AS institution_name FROM complaints c JOIN categories cat ON cat.id = c.category_id LEFT JOIN institutions i ON i.id = c.institution_id WHERE c.id = ? AND c.citizen_id = ?");
$stmt->execute([$cid, $uid]);
$c = $stmt->fetch();
if (!$c) { die('Complaint not found or access denied.'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';
    if ($action === 'reopen' && in_array($c['status'], ['Resolved','Closed'], true)) {
        $reason = trim($_POST['reason'] ?? '');
        if ($reason) {
            $pdo->prepare("UPDATE complaints SET status='Reopened' WHERE id=?")->execute([$cid]);
            $pdo->prepare("INSERT INTO complaint_updates (complaint_id, updated_by, previous_status, new_status, comment, is_public) VALUES (?, ?, ?, 'Reopened', ?, 1)")->execute([$cid, $uid, $c['status'], 'Reopened by citizen: ' . $reason]);
            log_audit($pdo, $uid, 'COMPLAINT_REOPENED', 'complaints', $cid, $reason);
            set_flash('success', 'Complaint reopened for further review.');
            header("Location: complaint-details.php?id={$cid}"); exit;
        }
    } elseif ($action === 'feedback' && in_array($c['status'], ['Resolved','Closed'], true)) {
        $rating = max(1, min(5, (int)($_POST['rating'] ?? 5)));
        $comment = trim($_POST['comment'] ?? '');
        $pdo->prepare("INSERT INTO feedback (complaint_id, citizen_id, rating, comment) VALUES (?, ?, ?, ?) ON DUPLICATE KEY UPDATE rating=VALUES(rating), comment=VALUES(comment)")->execute([$cid, $uid, $rating, $comment]);
        set_flash('success', 'Thank you for your feedback!');
        header("Location: complaint-details.php?id={$cid}"); exit;
    }
}

$updates = $pdo->prepare("SELECT u.*, usr.full_name, usr.role FROM complaint_updates u JOIN users usr ON usr.id = u.updated_by WHERE u.complaint_id = ? AND u.is_public = 1 ORDER BY u.created_at DESC");
$updates->execute([$cid]);
$updateRows = $updates->fetchAll();

$evidence = $pdo->prepare("SELECT * FROM complaint_evidence WHERE complaint_id = ? ORDER BY uploaded_at DESC");
$evidence->execute([$cid]);
$evRows = $evidence->fetchAll();
?>
<div class="container-fluid"><div class="row">
  <?php require_once __DIR__ . '/../includes/sidebar.php'; ?>
  <div class="col-md-9 col-lg-10 p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <div><small class="text-muted"><?= e($c['reference_number']) ?></small><h3 class="fw-bold mb-0"><?= e($c['title']) ?></h3></div>
      <div><?= status_badge($c['status']) ?></div>
    </div>
    <div class="row g-4">
      <div class="col-lg-8">
        <div class="card-clean p-4 mb-4">
          <h6 class="fw-bold">Description</h6>
          <p><?= nl2br(e($c['description'])) ?></p>
          <small class="text-muted"><strong>Location:</strong> <?= e($c['location_text']) ?> (<?= e($c['district']) ?>) &bull; <strong>Category:</strong> <?= e($c['category_name']) ?> &bull; <strong>Institution:</strong> <?= e($c['institution_name'] ?? 'Pending') ?></small>
        </div>
        <div class="card-clean p-4">
          <h6 class="fw-bold mb-3">Timeline &amp; Responses</h6>
          <div class="timeline">
            <?php foreach ($updateRows as $u): ?>
              <div class="timeline-item">
                <div class="fw-semibold"><?= e($u['new_status']) ?> <small class="text-muted fw-normal">by <?= e($u['full_name']) ?> &bull; <?= e($u['created_at']) ?></small></div>
                <p class="small text-muted mb-0"><?= nl2br(e($u['comment'])) ?></p>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
      <div class="col-lg-4">
        <div class="card-clean p-4 mb-4">
          <h6 class="fw-bold mb-3">Supporting Evidence</h6>
          <?php if (!$evRows): ?><p class="small text-muted mb-0">No files attached.</p>
          <?php else: foreach ($evRows as $ev): ?>
            <div class="mb-2"><a href="<?= BASE_URL . '/' . e($ev['file_path']) ?>" target="_blank" class="small"><i class="fa-solid fa-paperclip me-1"></i><?= e($ev['original_name']) ?> (<?= e($ev['evidence_type']) ?>)</a></div>
          <?php endforeach; endif; ?>
        </div>
        <?php if (in_array($c['status'], ['Resolved','Closed'], true)): ?>
          <div class="card-clean p-4 mb-4">
            <h6 class="fw-bold mb-2">Rate Service Handling</h6>
            <form method="POST"><?= csrf_field() ?><input type="hidden" name="action" value="feedback">
              <select name="rating" class="form-select mb-2"><option value="5">5 - Excellent</option><option value="4">4 - Good</option><option value="3">3 - Average</option><option value="2">2 - Poor</option><option value="1">1 - Very Poor</option></select>
              <textarea name="comment" class="form-control mb-2" placeholder="Optional comment"></textarea>
              <button class="btn btn-accent btn-sm w-100">Submit Feedback</button>
            </form>
          </div>
          <div class="card-clean p-4">
            <h6 class="fw-bold mb-2">Reopen Complaint</h6>
            <form method="POST"><?= csrf_field() ?><input type="hidden" name="action" value="reopen">
              <textarea name="reason" class="form-control mb-2" placeholder="Explain why resolution is inadequate" required></textarea>
              <button class="btn btn-warning btn-sm w-100">Reopen</button>
            </form>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div></div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
