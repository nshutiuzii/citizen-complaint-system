<?php
$pageTitle = 'Manage Categories';
require_once __DIR__ . '/../includes/header.php';
require_role('admin');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $pdo->prepare("INSERT INTO categories (name, description, sla_days) VALUES (?, ?, ?)")->execute([trim($_POST['name']), trim($_POST['description']), (int)$_POST['sla_days']]);
    set_flash('success', 'Category added.'); header('Location: categories.php'); exit;
}
$rows = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();
?>
<div class="container-fluid"><div class="row">
  <?php require_once __DIR__ . '/../includes/sidebar.php'; ?>
  <div class="col-md-9 col-lg-10 p-4">
    <h3 class="fw-bold mb-4">Complaint Categories</h3>
    <div class="card-clean p-4 mb-4"><form method="POST" class="row g-2"><?= csrf_field() ?>
      <div class="col-md-4"><input name="name" class="form-control" placeholder="Category Name" required></div>
      <div class="col-md-5"><input name="description" class="form-control" placeholder="Description"></div>
      <div class="col-md-1"><input name="sla_days" type="number" value="7" class="form-control"></div>
      <div class="col-md-2"><button class="btn btn-accent w-100">Add</button></div>
    </form></div>
    <div class="card-clean p-4"><table class="table table-hover"><thead><tr><th>Name</th><th>Description</th><th>SLA Days</th></tr></thead><tbody>
      <?php foreach ($rows as $r): ?><tr><td><strong><?= e($r['name']) ?></strong></td><td><?= e($r['description']) ?></td><td><?= (int)$r['sla_days'] ?></td></tr><?php endforeach; ?>
    </tbody></table></div>
  </div>
</div></div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
