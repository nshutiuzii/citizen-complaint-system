<?php
$pageTitle = 'Citizen Dashboard';
require_once __DIR__ . '/../includes/header.php';
require_role('citizen');
$uid = current_user_id();

$stats = $pdo->prepare("
    SELECT
      COUNT(*) AS total,
      SUM(status IN ('Submitted','Under Review','Assigned')) AS pending,
      SUM(status IN ('Under Investigation','Reopened','Escalated')) AS investigating,
      SUM(status IN ('Resolved','Closed')) AS resolved
    FROM complaints WHERE citizen_id = ?
");
$stats->execute([$uid]);
$s = $stats->fetch();

$recent = $pdo->prepare("
    SELECT c.*, cat.name AS category_name
    FROM complaints c JOIN categories cat ON cat.id = c.category_id
    WHERE c.citizen_id = ? ORDER BY c.created_at DESC LIMIT 5
");
$recent->execute([$uid]);
$recentList = $recent->fetchAll();
?>
<div class="container-fluid"><div class="row">
  <?php require_once __DIR__ . '/../includes/sidebar.php'; ?>
  <div class="col-md-9 col-lg-10 p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h3 class="fw-bold mb-0">Citizen Dashboard</h3>
      <a href="submit-complaint.php" class="btn btn-accent"><i class="fa-solid fa-plus me-1"></i> New Complaint</a>
    </div>
    <div class="row g-3 mb-4">
      <div class="col-sm-6 col-lg-3"><div class="card-clean p-3 stat-card navy"><small class="text-muted">Total</small><div class="h3 fw-bold mb-0"><?= (int)$s['total'] ?></div></div></div>
      <div class="col-sm-6 col-lg-3"><div class="card-clean p-3 stat-card warn"><small class="text-muted">Pending</small><div class="h3 fw-bold mb-0"><?= (int)$s['pending'] ?></div></div></div>
      <div class="col-sm-6 col-lg-3"><div class="card-clean p-3 stat-card"><small class="text-muted">Investigating</small><div class="h3 fw-bold mb-0"><?= (int)$s['investigating'] ?></div></div></div>
      <div class="col-sm-6 col-lg-3"><div class="card-clean p-3 stat-card"><small class="text-muted">Resolved</small><div class="h3 fw-bold text-success mb-0"><?= (int)$s['resolved'] ?></div></div></div>
    </div>
    <div class="card-clean p-4">
      <h5 class="fw-bold mb-3">Recent Complaints</h5>
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead><tr><th>Reference</th><th>Title</th><th>Category</th><th>Status</th><th>Date</th><th></th></tr></thead>
          <tbody>
          <?php if (!$recentList): ?>
            <tr><td colspan="6" class="text-center text-muted py-4">No complaints submitted yet.</td></tr>
          <?php else: foreach ($recentList as $c): ?>
            <tr>
              <td class="fw-semibold"><?= e($c['reference_number']) ?></td>
              <td><?= e($c['title']) ?></td>
              <td><?= e($c['category_name']) ?></td>
              <td><?= status_badge($c['status']) ?></td>
              <td><?= e(substr($c['created_at'], 0, 10)) ?></td>
              <td><a href="complaint-details.php?id=<?= (int)$c['id'] ?>" class="btn btn-sm btn-outline-primary">View</a></td>
            </tr>
          <?php endforeach; endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div></div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
