<?php
$pageTitle = 'Manage Citizens';
require_once __DIR__ . '/../includes/header.php';
require_role('admin');
if (isset($_GET['toggle'])) {
    $id = (int)$_GET['toggle'];
    $pdo->prepare("UPDATE users SET status = IF(status='active','suspended','active') WHERE id=? AND role='citizen'")->execute([$id]);
    log_audit($pdo, current_user_id(), 'USER_STATUS_TOGGLED', 'users', $id, 'Toggled citizen status');
    header('Location: users.php'); exit;
}
$rows = $pdo->query("SELECT * FROM users WHERE role='citizen' ORDER BY created_at DESC")->fetchAll();
?>
<div class="container-fluid"><div class="row">
  <?php require_once __DIR__ . '/../includes/sidebar.php'; ?>
  <div class="col-md-9 col-lg-10 p-4">
    <h3 class="fw-bold mb-4">Registered Citizens</h3>
    <div class="card-clean p-4"><table class="table table-hover">
      <thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>District</th><th>Status</th><th>Action</th></tr></thead>
      <tbody><?php foreach ($rows as $r): ?>
        <tr><td><?= e($r['full_name']) ?></td><td><?= e($r['email']) ?></td><td><?= e($r['phone']) ?></td><td><?= e($r['district']) ?></td><td><span class="badge bg-<?= $r['status']==='active'?'success':'danger' ?>"><?= e($r['status']) ?></span></td><td><a href="?toggle=<?= (int)$r['id'] ?>" class="btn btn-sm btn-outline-warning">Toggle Status</a></td></tr>
      <?php endforeach; ?></tbody>
    </table></div>
  </div>
</div></div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
