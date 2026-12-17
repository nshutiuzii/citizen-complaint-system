<?php
$pageTitle = 'Manage Institutions';
require_once __DIR__ . '/../includes/header.php';
require_role('admin');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $pdo->prepare("INSERT INTO institutions (name, code, email, phone) VALUES (?, ?, ?, ?)")->execute([trim($_POST['name']), trim($_POST['code']), trim($_POST['email']), trim($_POST['phone'])]);
    set_flash('success', 'Institution added.'); header('Location: institutions.php'); exit;
}
$rows = $pdo->query("SELECT * FROM institutions ORDER BY name")->fetchAll();
?>
<div class="container-fluid"><div class="row">
  <?php require_once __DIR__ . '/../includes/sidebar.php'; ?>
  <div class="col-md-9 col-lg-10 p-4">
    <h3 class="fw-bold mb-4">Public Institutions</h3>
    <div class="card-clean p-4 mb-4"><form method="POST" class="row g-2"><?= csrf_field() ?>
      <div class="col-md-4"><input name="name" class="form-control" placeholder="Institution Name" required></div>
      <div class="col-md-2"><input name="code" class="form-control" placeholder="Code" required></div>
      <div class="col-md-3"><input name="email" class="form-control" placeholder="Email"></div>
      <div class="col-md-2"><input name="phone" class="form-control" placeholder="Phone"></div>
      <div class="col-md-1"><button class="btn btn-accent w-100">Add</button></div>
    </form></div>
    <div class="card-clean p-4"><table class="table table-hover"><thead><tr><th>Code</th><th>Name</th><th>Email</th><th>Phone</th></tr></thead><tbody>
      <?php foreach ($rows as $r): ?><tr><td><strong><?= e($r['code']) ?></strong></td><td><?= e($r['name']) ?></td><td><?= e($r['email']) ?></td><td><?= e($r['phone']) ?></td></tr><?php endforeach; ?>
    </tbody></table></div>
  </div>
</div></div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
