<?php
$pageTitle = 'Audit Logs';
require_once __DIR__ . '/../includes/header.php';
require_role('admin');
$rows = $pdo->query("SELECT a.*, u.full_name FROM audit_logs a LEFT JOIN users u ON u.id=a.user_id ORDER BY a.created_at DESC LIMIT 100")->fetchAll();
?>
<div class="container-fluid"><div class="row">
  <?php require_once __DIR__ . '/../includes/sidebar.php'; ?>
  <div class="col-md-9 col-lg-10 p-4">
    <h3 class="fw-bold mb-4">System Audit Logs</h3>
    <div class="card-clean p-4"><div class="table-responsive"><table class="table table-sm table-hover">
      <thead><tr><th>Time</th><th>User</th><th>Action</th><th>Entity</th><th>Details</th><th>SHA-256 Hash</th></tr></thead>
      <tbody><?php foreach ($rows as $r): ?>
        <tr><td class="small"><?= e($r['created_at']) ?></td><td><?= e($r['full_name'] ?? 'Guest') ?></td><td><span class="badge bg-dark"><?= e($r['action']) ?></span></td><td><?= e($r['entity_type']) ?> #<?= e((string)$r['entity_id']) ?></td><td class="small"><?= e($r['details']) ?></td><td class="small font-monospace text-muted"><?= e(substr($r['event_hash'],0,12)) ?>...</td></tr>
      <?php endforeach; ?></tbody>
    </table></div></div>
  </div>
</div></div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
