<?php
$pageTitle = 'Manage Officers';
require_once __DIR__ . '/../includes/header.php';
require_role('admin');
$insts = $pdo->query("SELECT * FROM institutions ORDER BY name")->fetchAll();
$depts = $pdo->query("SELECT * FROM departments ORDER BY name")->fetchAll();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $hash = password_hash($_POST['password'] ?: 'Password@123', PASSWORD_DEFAULT);
    $pdo->prepare("INSERT INTO users (full_name, email, phone, password_hash, role, institution_id, department_id) VALUES (?, ?, ?, ?, 'officer', ?, ?)")
        ->execute([trim($_POST['full_name']), trim($_POST['email']), trim($_POST['phone']), $hash, (int)$_POST['institution_id'] ?: null, (int)$_POST['department_id'] ?: null]);
    set_flash('success', 'Officer account created.'); header('Location: officers.php'); exit;
}
$rows = $pdo->query("SELECT u.*, i.name AS inst_name, d.name AS dept_name FROM users u LEFT JOIN institutions i ON i.id=u.institution_id LEFT JOIN departments d ON d.id=u.department_id WHERE u.role='officer'")->fetchAll();
?>
<div class="container-fluid"><div class="row">
  <?php require_once __DIR__ . '/../includes/sidebar.php'; ?>
  <div class="col-md-9 col-lg-10 p-4">
    <h3 class="fw-bold mb-4">Government Officers</h3>
    <div class="card-clean p-4 mb-4">
      <h6 class="fw-bold mb-3">Add Officer</h6>
      <form method="POST" class="row g-2"><?= csrf_field() ?>
        <div class="col-md-3"><input name="full_name" class="form-control" placeholder="Full Name" required></div>
        <div class="col-md-3"><input name="email" type="email" class="form-control" placeholder="Email" required></div>
        <div class="col-md-2"><input name="phone" class="form-control" placeholder="Phone"></div>
        <div class="col-md-2"><select name="institution_id" class="form-select"><option value="">Institution</option><?php foreach($insts as $i): ?><option value="<?= $i['id'] ?>"><?= e($i['code']) ?></option><?php endforeach; ?></select></div>
        <div class="col-md-2"><button class="btn btn-accent w-100">Add Officer</button></div>
      </form>
    </div>
    <div class="card-clean p-4"><table class="table table-hover">
      <thead><tr><th>Name</th><th>Email</th><th>Institution</th><th>Department</th><th>Status</th></tr></thead>
      <tbody><?php foreach ($rows as $r): ?>
        <tr><td><?= e($r['full_name']) ?></td><td><?= e($r['email']) ?></td><td><?= e($r['inst_name']) ?></td><td><?= e($r['dept_name']) ?></td><td><?= e($r['status']) ?></td></tr>
      <?php endforeach; ?></tbody>
    </table></div>
  </div>
</div></div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
