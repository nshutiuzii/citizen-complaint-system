<?php
$pageTitle = 'Login';
require_once __DIR__ . '/includes/header.php';
if (is_logged_in()) redirect_by_role(current_user_role());

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        if ($user['status'] !== 'active') {
            $error = 'Your account has been suspended. Please contact the administrator.';
        } else {
            session_regenerate_id(true);
            $_SESSION['user_id']        = (int)$user['id'];
            $_SESSION['full_name']      = $user['full_name'];
            $_SESSION['role']           = $user['role'];
            $_SESSION['institution_id'] = $user['institution_id'];
            $_SESSION['department_id']  = $user['department_id'];
            log_audit($pdo, (int)$user['id'], 'USER_LOGIN', 'users', (int)$user['id'], 'Successful login');
            redirect_by_role($user['role']);
        }
    } else {
        $error = 'Invalid email address or password.';
    }
}
?>
<div class="container my-5">
  <div class="row justify-content-center">
    <div class="col-md-5">
      <div class="card-clean p-4">
        <h3 class="fw-bold mb-1">Sign In</h3>
        <p class="text-muted small mb-4">Access your Citizen, Officer, or Administrator dashboard.</p>
        <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
        <form method="POST">
          <?= csrf_field() ?>
          <div class="mb-3"><label class="form-label">Email Address</label><input type="email" name="email" class="form-control" required autofocus></div>
          <div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div>
          <button class="btn btn-accent w-100 py-2 fw-semibold">Login</button>
        </form>
        <p class="small text-center mt-3 mb-0">New citizen? <a href="register.php">Create an account</a></p>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
