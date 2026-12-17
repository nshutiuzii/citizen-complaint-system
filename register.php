<?php
$pageTitle = 'Citizen Registration';
require_once __DIR__ . '/includes/header.php';
if (is_logged_in()) redirect_by_role(current_user_role());

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name     = trim($_POST['full_name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $phone    = trim($_POST['phone'] ?? '');
    $district = trim($_POST['district'] ?? '');
    $sector   = trim($_POST['sector'] ?? '');
    $pass     = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    if (!$name || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pass) < 8) {
        $error = 'Please fill all required fields and use a password of at least 8 characters.';
    } elseif ($pass !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $check->execute([$email]);
        if ($check->fetch()) {
            $error = 'An account with this email already exists.';
        } else {
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (full_name, email, phone, district, sector, password_hash, role) VALUES (?, ?, ?, ?, ?, ?, 'citizen')");
            $stmt->execute([$name, $email, $phone, $district, $sector, $hash]);
            $uid = (int)$pdo->lastInsertId();
            log_audit($pdo, $uid, 'CITIZEN_REGISTERED', 'users', $uid, 'New citizen account created');
            set_flash('success', 'Registration successful. You can now log in.');
            header('Location: login.php');
            exit;
        }
    }
}
?>
<div class="container my-5">
  <div class="row justify-content-center">
    <div class="col-md-7 col-lg-6">
      <div class="card-clean p-4">
        <h3 class="fw-bold mb-1">Citizen Registration</h3>
        <p class="text-muted small mb-4">Your personal data is protected under Rwanda's Personal Data Protection and Privacy Law.</p>
        <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
        <form method="POST">
          <?= csrf_field() ?>
          <div class="mb-3"><label class="form-label">Full Name *</label><input type="text" name="full_name" class="form-control" required></div>
          <div class="row g-3 mb-3">
            <div class="col-md-6"><label class="form-label">Email *</label><input type="email" name="email" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label">Phone</label><input type="text" name="phone" class="form-control" placeholder="0788..."></div>
          </div>
          <div class="row g-3 mb-3">
            <div class="col-md-6"><label class="form-label">District</label><input type="text" name="district" class="form-control" placeholder="e.g. Nyarugenge"></div>
            <div class="col-md-6"><label class="form-label">Sector</label><input type="text" name="sector" class="form-control" placeholder="e.g. Nyamirambo"></div>
          </div>
          <div class="row g-3 mb-3">
            <div class="col-md-6"><label class="form-label">Password (min 8 chars) *</label><input type="password" name="password" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label">Confirm Password *</label><input type="password" name="confirm_password" class="form-control" required></div>
          </div>
          <button class="btn btn-accent w-100 py-2 fw-semibold">Create Account</button>
        </form>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
