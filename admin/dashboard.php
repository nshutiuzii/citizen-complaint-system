<?php
$pageTitle = 'Admin Dashboard';
require_once __DIR__ . '/../includes/header.php';
require_role('admin');

$citizens = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role='citizen'")->fetchColumn();
$officers = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role='officer'")->fetchColumn();
$institutions = (int)$pdo->query("SELECT COUNT(*) FROM institutions")->fetchColumn();
$total = (int)$pdo->query("SELECT COUNT(*) FROM complaints")->fetchColumn();
$resolved = (int)$pdo->query("SELECT COUNT(*) FROM complaints WHERE status IN ('Resolved','Closed')")->fetchColumn();
$overdue = (int)$pdo->query("SELECT COUNT(*) FROM complaints WHERE due_date < CURDATE() AND status NOT IN ('Resolved','Closed','Rejected')")->fetchColumn();

$catData = $pdo->query("SELECT cat.name, COUNT(c.id) AS cnt FROM categories cat LEFT JOIN complaints c ON c.category_id=cat.id GROUP BY cat.id")->fetchAll();
$statusData = $pdo->query("SELECT status, COUNT(*) AS cnt FROM complaints GROUP BY status")->fetchAll();
?>
<div class="container-fluid"><div class="row">
  <?php require_once __DIR__ . '/../includes/sidebar.php'; ?>
  <div class="col-md-9 col-lg-10 p-4">
    <h3 class="fw-bold mb-4">Administrator Dashboard</h3>
    <div class="row g-3 mb-4">
      <div class="col-md-2"><div class="card-clean p-3 stat-card navy"><small class="text-muted">Citizens</small><div class="h4 fw-bold mb-0"><?= $citizens ?></div></div></div>
      <div class="col-md-2"><div class="card-clean p-3 stat-card navy"><small class="text-muted">Officers</small><div class="h4 fw-bold mb-0"><?= $officers ?></div></div></div>
      <div class="col-md-2"><div class="card-clean p-3 stat-card"><small class="text-muted">Institutions</small><div class="h4 fw-bold mb-0"><?= $institutions ?></div></div></div>
      <div class="col-md-2"><div class="card-clean p-3 stat-card warn"><small class="text-muted">Complaints</small><div class="h4 fw-bold mb-0"><?= $total ?></div></div></div>
      <div class="col-md-2"><div class="card-clean p-3 stat-card"><small class="text-muted">Resolved</small><div class="h4 fw-bold text-success mb-0"><?= $resolved ?></div></div></div>
      <div class="col-md-2"><div class="card-clean p-3 stat-card danger"><small class="text-muted">Overdue</small><div class="h4 fw-bold text-danger mb-0"><?= $overdue ?></div></div></div>
    </div>
    <div class="row g-4">
      <div class="col-lg-7"><div class="card-clean p-4"><h6 class="fw-bold">Complaints by Category</h6><canvas id="catChart"></canvas></div></div>
      <div class="col-lg-5"><div class="card-clean p-4"><h6 class="fw-bold">Complaints by Status</h6><canvas id="statusChart"></canvas></div></div>
    </div>
  </div>
</div></div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
new Chart(document.getElementById('catChart'), {
  type: 'bar',
  data: { labels: <?= json_encode(array_column($catData, 'name')) ?>, datasets: [{ label: 'Complaints', data: <?= json_encode(array_column($catData, 'cnt')) ?>, backgroundColor: '#0B2545' }] }
});
new Chart(document.getElementById('statusChart'), {
  type: 'doughnut',
  data: { labels: <?= json_encode(array_column($statusData, 'status')) ?>, datasets: [{ data: <?= json_encode(array_column($statusData, 'cnt')) ?>, backgroundColor: ['#138A36','#0B2545','#D97706','#DC2626','#6B7280','#2563EB'] }] }
});
</script>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
