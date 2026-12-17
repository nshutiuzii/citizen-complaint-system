<?php
$pageTitle = 'My Complaints';
require_once __DIR__ . '/../includes/header.php';
require_role('citizen');
$stmt = $pdo->prepare("SELECT c.*, cat.name AS category_name, i.name AS institution_name FROM complaints c JOIN categories cat ON cat.id = c.category_id LEFT JOIN institutions i ON i.id = c.institution_id WHERE c.citizen_id = ? ORDER BY c.created_at DESC");
$stmt->execute([current_user_id()]);
$rows = $stmt->fetchAll();
?>
<div class="container-fluid"><div class="row">
  <?php require_once __DIR__ . '/../includes/sidebar.php'; ?>
  <div class="col-md-9 col-lg-10 p-4">
    <h3 class="fw-bold mb-4">My Complaints</h3>
    <div class="card-clean p-4"><div class="table-responsive">
      <table class="table table-hover align-middle">
        <thead><tr><th>Reference</th><th>Title</th><th>Category</th><th>Institution</th><th>Priority</th><th>Status</th><th>Date</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($rows as $r): ?>
          <tr>
            <td class="fw-semibold"><?= e($r['reference_number']) ?></td>
            <td><?= e($r['title']) ?></td>
            <td><?= e($r['category_name']) ?></td>
            <td><?= e($r['institution_name'] ?? 'Pending') ?></td>
            <td><?= priority_badge($r['priority']) ?></td>
            <td><?= status_badge($r['status']) ?></td>
            <td><?= e(substr($r['created_at'], 0, 10)) ?></td>
            <td><a href="complaint-details.php?id=<?= (int)$r['id'] ?>" class="btn btn-sm btn-outline-primary">Details</a></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div></div>
  </div>
</div></div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
