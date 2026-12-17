<?php
$pageTitle = 'Manage Departments';
require_once __DIR__ . '/../includes/header.php';
require_role('admin');
$insts = $pdo->query("SELECT * FROM institutions ORDER BY name")->fetchAll();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $pdo->prepare("INSERT INTO departments (institution_id, name, description) VALUES (?, ?, ?)")->execute([(int)$_POST['institution_id'], trim($_POST['name']), trim($_POST['description'])]);
    set_flash('success', 'Department added.'); header('Location: departments.php'); exit;
}
$rows = $pdo->query("SELECT d.*, i.name AS inst_name FROM departments d JOIN institutions i ON i.id=d.institution_id ORDER BY i.name, d.name")->fetchAll();
?>
<div class="container-fluid"><div class="row">
  <?php require_once __DIR__ . '/../includes/sidebar.php'; ?>
  <div class="col-md-9 col-lg-10 p-4">
    <h3 class="fw-bold mb-4">Departments</h3>
    <div class="card-clean p-4 mb-4"><form method="POST" class="row g-2"><?= csrf_field() ?>
      <div class="col-md-3"><select name="institution_id" class="form-select" required><?php foreach($insts as $i): ?><option value="<?= $i['id'] ?>"><?= e($i['name']) ?></option><?php endforeach; ?></select></div>
      <div class="col-md-3"><input name="name" class="form-control" placeholder="Department Name" required></div>
      <div class="col-md-4"><input name="description" class="form-control" placeholder="Description"></div>
      <div class="col-md-2"><button class="btn btn-accent w-100">Add</button></div>
    </form></div>
    <div class="card-clean p-4"><table class="table table-hover"><thead><tr><th>Institution</th><th>Department</th><th>Description</th></tr></thead><tbody>
      <?php foreach ($rows as $r): ?><tr><td><?= e($r['inst_name']) ?></td><td><strong><?= e($r['name']) ?></strong></td><td><?= e($r['description']) ?></td></tr><?php endforeach; ?>
    </tbody></table></div>
  </div>
</div></div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
