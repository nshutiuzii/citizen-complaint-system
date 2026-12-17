<?php
$pageTitle = 'Track Complaint';
require_once __DIR__ . '/includes/header.php';

$ref = trim($_GET['ref'] ?? '');
$complaint = null;
$updates = [];

if ($ref !== '') {
    $stmt = $pdo->prepare("
        SELECT c.id, c.reference_number, c.title, c.district, c.status, c.priority,
               c.created_at, c.updated_at, cat.name AS category_name, i.name AS institution_name
        FROM complaints c
        JOIN categories cat ON cat.id = c.category_id
        LEFT JOIN institutions i ON i.id = c.institution_id
        WHERE c.reference_number = ?
    ");
    $stmt->execute([$ref]);
    $complaint = $stmt->fetch();

    if ($complaint) {
        $uStmt = $pdo->prepare("
            SELECT previous_status, new_status, comment, created_at
            FROM complaint_updates
            WHERE complaint_id = ? AND is_public = 1
            ORDER BY created_at DESC
        ");
        $uStmt->execute([$complaint['id']]);
        $updates = $uStmt->fetchAll();
    }
}
?>
<div class="container my-5">
  <div class="row justify-content-center">
    <div class="col-lg-8">
      <div class="card-clean p-4 mb-4">
        <h3 class="fw-bold mb-2">Public Complaint Tracking</h3>
        <p class="text-muted small">Enter your unique reference number (e.g., <code>CMP-2026-000001</code>) to check live progress. Personal information is hidden to protect citizen privacy.</p>
        <form method="GET" class="d-flex gap-2">
          <input type="text" name="ref" class="form-control form-control-lg" value="<?= e($ref) ?>" placeholder="CMP-2026-000001" required>
          <button class="btn btn-accent px-4"><i class="fa-solid fa-magnifying-glass me-1"></i> Track</button>
        </form>
      </div>

      <?php if ($ref !== '' && !$complaint): ?>
        <div class="alert alert-warning">No complaint found with reference number <strong><?= e($ref) ?></strong>.</div>
      <?php elseif ($complaint): ?>
        <div class="card-clean p-4">
          <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
            <div>
              <span class="text-muted small">Reference: <?= e($complaint['reference_number']) ?></span>
              <h4 class="fw-bold mb-1"><?= e($complaint['title']) ?></h4>
              <small class="text-muted"><?= e($complaint['category_name']) ?> &bull; <?= e($complaint['institution_name'] ?? 'Pending Assignment') ?> &bull; <?= e($complaint['district'] ?? 'Rwanda') ?></small>
            </div>
            <div><?= status_badge($complaint['status']) ?></div>
          </div>
          <hr>
          <h6 class="fw-bold mb-3">Progress Timeline</h6>
          <div class="timeline">
            <?php foreach ($updates as $u): ?>
              <div class="timeline-item">
                <div class="fw-semibold"><?= e($u['new_status']) ?> <small class="text-muted fw-normal">&bull; <?= e($u['created_at']) ?></small></div>
                <p class="small text-muted mb-0"><?= e($u['comment']) ?></p>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
