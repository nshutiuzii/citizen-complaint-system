<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_role('admin');

$rows = $pdo->query("SELECT c.reference_number, c.title, cat.name AS category, c.status, c.priority, c.district, c.created_at FROM complaints c JOIN categories cat ON cat.id=c.category_id ORDER BY c.created_at DESC")->fetchAll();

if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="complaints_report.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['Reference', 'Title', 'Category', 'Status', 'Priority', 'District', 'Submitted At']);
    foreach ($rows as $r) fputcsv($out, $r);
    fclose($out);
    exit;
}
$pageTitle = 'Reports';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="container-fluid"><div class="row">
  <?php require_once __DIR__ . '/../includes/sidebar.php'; ?>
  <div class="col-md-9 col-lg-10 p-4">
    <div class="d-flex justify-content-between align-items-center mb-4 no-print">
      <h3 class="fw-bold mb-0">Complaint Reports</h3>
      <div class="d-flex gap-2">
        <a href="?export=csv" class="btn btn-accent"><i class="fa-solid fa-file-csv me-1"></i> Export CSV</a>
        <button onclick="window.print()" class="btn btn-outline-primary"><i class="fa-solid fa-file-pdf me-1"></i> Print / Save PDF</button>
      </div>
    </div>
    <div class="card-clean p-4"><table class="table table-sm table-bordered">
      <thead><tr><th>Reference</th><th>Title</th><th>Category</th><th>Status</th><th>Priority</th><th>District</th><th>Date</th></tr></thead>
      <tbody><?php foreach ($rows as $r): ?>
        <tr><td><?= e($r['reference_number']) ?></td><td><?= e($r['title']) ?></td><td><?= e($r['category']) ?></td><td><?= e($r['status']) ?></td><td><?= e($r['priority']) ?></td><td><?= e($r['district']) ?></td><td><?= e(substr($r['created_at'],0,10)) ?></td></tr>
      <?php endforeach; ?></tbody>
    </table></div>
  </div>
</div></div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
