<?php $pageTitle = 'About Us'; require_once __DIR__ . '/includes/header.php'; ?>
<div class="container my-5">
  <div class="card-clean p-4 p-md-5">
    <h2 class="fw-bold mb-3">About <?= e(APP_SHORT_NAME) ?></h2>
    <p class="lead text-muted">Strengthening public trust, transparency, and service delivery across Rwanda.</p>
    <p>The Citizen Complaint and Public Service Accountability System provides a centralized digital channel where citizens can report public service failures—from road damage and water outages to administrative delays—and follow every status update until resolution.</p>
    <p class="mb-0">This initial release uses robust conventional web architecture (PHP 8, MySQL, PDO, RBAC, and SHA-256 event hashing placeholders) designed for seamless future blockchain integration to guarantee tamper-proof record immutability.</p>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
