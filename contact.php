<?php
$pageTitle = 'Contact Us';
require_once __DIR__ . '/includes/header.php';
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $body = trim($_POST['message'] ?? '');
    if ($name && filter_var($email, FILTER_VALIDATE_EMAIL) && $subject && $body) {
        $pdo->prepare("INSERT INTO contact_messages (full_name, email, subject, message) VALUES (?, ?, ?, ?)")->execute([$name, $email, $subject, $body]);
        $msg = '<div class="alert alert-success">Your message has been received. Thank you for contacting us.</div>';
    } else {
        $msg = '<div class="alert alert-danger">Please complete all fields with a valid email address.</div>';
    }
}
?>
<div class="container my-5">
  <div class="row justify-content-center">
    <div class="col-lg-7">
      <div class="card-clean p-4">
        <h3 class="fw-bold mb-2">Contact Us</h3>
        <p class="text-muted small mb-4">Have questions about the platform? Send us a message.</p>
        <?= $msg ?>
        <form method="POST">
          <?= csrf_field() ?>
          <div class="mb-3"><label class="form-label">Full Name</label><input type="text" name="full_name" class="form-control" required></div>
          <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required></div>
          <div class="mb-3"><label class="form-label">Subject</label><input type="text" name="subject" class="form-control" required></div>
          <div class="mb-3"><label class="form-label">Message</label><textarea name="message" rows="4" class="form-control" required></textarea></div>
          <button class="btn btn-accent px-4">Send Message</button>
        </form>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
