<?php
$pageTitle = 'Notifications';
require_once __DIR__ . '/../includes/header.php';
require_role('citizen');
$uid = current_user_id();
if (isset($_GET['mark_read'])) {
    $pdo->prepare("UPDATE notifications SET is_read=1 WHERE user_id=?")->execute([$uid]);
    header('Location: notifications.php'); exit;
}
$rows = $pdo->prepare("SELECT * FROM notifications WHERE user_id=? ORDER BY created_at DESC");
$rows->execute([$uid]);
$list = $rows->fetchAll();
?>
<div class="container-fluid"><div class="row">
  <?php require_once __DIR__ . '/../includes/sidebar.php'; ?>
  <div class="col-md-9 col-lg-10 p-4">
    <div class="d-flex justify-content-between mb-3"><h3 class="fw-bold">Notifications</h3><a href="?mark_read=1" class="btn btn-sm btn-outline-secondary">Mark All Read</a></div>
    <div class="card-clean p-3">
      <?php if (!$list): ?><p class="text-muted text-center py-4 mb-0">No notifications.</p>
      <?php else: foreach ($list as $n): ?>
        <div class="p-3 border-bottom <?= $n['is_read']?'':'bg-light' ?>">
          <div class="fw-semibold"><?= e($n['title']) ?> <small class="text-muted float-end"><?= e($n['created_at']) ?></small></div>
          <p class="small text-muted mb-0"><?= e($n['message']) ?></p>
        </div>
      <?php endforeach; endif; ?>
    </div>
  </div>
</div></div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
