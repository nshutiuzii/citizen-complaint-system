<?php
$pageTitle = 'My Profile';
require_once __DIR__ . '/../includes/header.php';
require_role('citizen', 'officer', 'admin');
$uid = current_user_id();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim($_POST['full_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $district = trim($_POST['district'] ?? '');
    $pdo->prepare("UPDATE users SET full_name=?, phone=?, district=? WHERE id=?")->execute([$name, $phone, $district, $uid]);
    $_SESSION['full_name'] = $name;
    if (!empty($_POST['new_password']) && strlen($_POST['new_password']) >= 8) {
        $pdo->prepare("UPDATE users SET password_hash=? WHERE id=?")->execute([password_hash($_POST['new_password'], PASSWORD_DEFAULT), $uid]);
    }
    set_flash('success', 'Profile updated successfully.');
    header('Location: profile.php'); exit;
}
$u = $pdo->prepare("SELECT * FROM users WHERE id=?"); $u->execute([$uid]); $user = $u->fetch();
?>
<div class="container-fluid"><div class="row">
  <?php require_once __DIR__ . '/../includes/sidebar.php'; ?>
  <div class="col-md-9 col-lg-10 p-4">
    <h3 class="fw-bold mb-4">Profile Settings</h3>
    <div class="card-clean p-4" style="max-width:600px;">
      <form method="POST"><?= csrf_field() ?>
        <div class="mb-3"><label class="form-label">Full Name</label><input type="text" name="full_name" value="<?= e($user['full_name']) ?>" class="form-control" required></div>
        <div class="mb-3"><label class="form-label">Email</label><input type="email" value="<?= e($user['email']) ?>" class="form-control" disabled></div>
        <div class="mb-3"><label class="form-label">Phone</label><input type="text" name="phone" value="<?= e($user['phone']) ?>" class="form-control"></div>
        <div class="mb-3"><label class="form-label">District</label><input type="text" name="district" value="<?= e($user['district']) ?>" class="form-control"></div>
        <div class="mb-3"><label class="form-label">New Password (leave blank to keep current)</label><input type="password" name="new_password" class="form-control"></div>
        <button class="btn btn-accent">Save Changes</button>
      </form>
    </div>
  </div>
</div></div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
