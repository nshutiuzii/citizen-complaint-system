<?php
$pageTitle = 'Officer Dashboard';
require_once __DIR__ . '/../includes/header.php';
require_role('officer');
$uid = current_user_id();
$stmt = $pdo->prepare("
    SELECT
      COUNT(*) AS total,
      SUM(status IN ('Submitted','Under Review','Assigned')) AS pending,
      SUM(status='Under Investigation') AS investigating,
      SUM(status IN ('Resolved','Closed')) AS resolved,
      SUM(due_date < CURDATE() AND status NOT IN ('Resolved','Closed','Rejected')) AS overdue
    FROM complaints WHERE assigned_officer_id = ?
");
$stmt->execute([$uid]);
$s = $stmt->fetch();
?>
<div class="container-fluid"><div class="row">
  <?php require_once __DIR__ . '/../includes/sidebar.php'; ?>
  <div class="col-md-9 col-lg-10 p-4">
    <h3 class="fw-bold mb-4">Officer Dashboard</h3>
    <div class="row g-3 mb-4">
      <div class="col"><div class="card-clean p-3 stat-card navy"><small class="text-muted">Assigned</small><div class="h3 fw-bold mb-0"><?= (int)$s['total'] ?></div></div></div>
      <div class="col"><div class="card-clean p-3 stat-card warn"><small class="text-muted">Pending</small><div class="h3 fw-bold mb-0"><?= (int)$s['pending'] ?></div></div></div>
      <div class="col"><div class="card-clean p-3 stat-card"><small class="text-muted">Investigating</small><div class="h3 fw-bold mb-0"><?= (int)$s['investigating'] ?></div></div></div>
      <div class="col"><div class="card-clean p-3 stat-card"><small class="text-muted">Resolved</small><div class="h3 fw-bold text-success mb-0"><?= (int)$s['resolved'] ?></div></div></div>
      <div class="col"><div class="card-clean p-3 stat-card danger"><small class="text-muted">Overdue</small><div class="h3 fw-bold text-danger mb-0"><?= (int)$s['overdue'] ?></div></div></div>
    </div>
    <a href="complaints.php" class="btn btn-accent"><i class="fa-solid fa-list-check me-2"></i>Open Assigned Complaints Queue</a>
  </div>
</div></div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
