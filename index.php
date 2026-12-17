<?php
$pageTitle = 'Home';
require_once __DIR__ . '/includes/header.php';

$totalComplaints = (int)$pdo->query("SELECT COUNT(*) FROM complaints")->fetchColumn();
$resolvedCount   = (int)$pdo->query("SELECT COUNT(*) FROM complaints WHERE status IN ('Resolved','Closed')")->fetchColumn();
$institutionCount = (int)$pdo->query("SELECT COUNT(*) FROM institutions WHERE status='active'")->fetchColumn();
$categories = $pdo->query("SELECT * FROM categories WHERE status='active' ORDER BY name ASC")->fetchAll();
?>
<section class="hero-section">
  <div class="container">
    <div class="row align-items-center g-4">
      <div class="col-lg-7">
        <span class="badge bg-success mb-3 px-3 py-2">Rwanda Digital Public Service Platform</span>
        <h1 class="display-5 fw-bold mb-3">Report Public Service Issues. Track Every Step to Resolution.</h1>
        <p class="lead text-white-50 mb-4">
          A centralized accountability platform connecting citizens directly with responsible government institutions for transparent, measurable service delivery.
        </p>
        <div class="d-flex flex-wrap gap-3">
          <a href="<?= BASE_URL ?>/citizen/submit-complaint.php" class="btn btn-accent btn-lg px-4">
            <i class="fa-solid fa-paper-plane me-2"></i>Submit Complaint
          </a>
          <a href="<?= BASE_URL ?>/track-complaint.php" class="btn btn-outline-light btn-lg px-4">
            <i class="fa-solid fa-magnifying-glass me-2"></i>Track Complaint
          </a>
        </div>
      </div>
      <div class="col-lg-5">
        <div class="card-clean p-4 text-dark">
          <h5 class="fw-bold mb-3"><i class="fa-solid fa-chart-simple text-success me-2"></i>Live Platform Metrics</h5>
          <div class="row g-3 text-center">
            <div class="col-4"><div class="p-3 rounded bg-light"><div class="h3 fw-bold text-primary mb-0"><?= $totalComplaints ?></div><small class="text-muted">Submitted</small></div></div>
            <div class="col-4"><div class="p-3 rounded bg-light"><div class="h3 fw-bold text-success mb-0"><?= $resolvedCount ?></div><small class="text-muted">Resolved</small></div></div>
            <div class="col-4"><div class="p-3 rounded bg-light"><div class="h3 fw-bold text-dark mb-0"><?= $institutionCount ?></div><small class="text-muted">Institutions</small></div></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="container my-5">
  <h2 class="fw-bold text-center mb-4">How It Works</h2>
  <div class="row g-4 text-center">
    <div class="col-md-3"><div class="card-clean p-4 h-100"><i class="fa-solid fa-file-pen fa-2x text-success mb-3"></i><h6>1. Submit</h6><p class="small text-muted mb-0">Describe the issue, attach evidence, and specify the location.</p></div></div>
    <div class="col-md-3"><div class="card-clean p-4 h-100"><i class="fa-solid fa-share-nodes fa-2x text-primary mb-3"></i><h6>2. Route &amp; Assign</h6><p class="small text-muted mb-0">Your complaint gets a unique reference number and is assigned to an officer.</p></div></div>
    <div class="col-md-3"><div class="card-clean p-4 h-100"><i class="fa-solid fa-magnifying-glass-chart fa-2x text-warning mb-3"></i><h6>3. Investigate</h6><p class="small text-muted mb-0">Officers record findings, update status, and respond transparently.</p></div></div>
    <div class="col-md-3"><div class="card-clean p-4 h-100"><i class="fa-solid fa-circle-check fa-2x text-success mb-3"></i><h6>4. Resolve &amp; Rate</h6><p class="small text-muted mb-0">Verify the resolution, rate the service, or reopen if inadequate.</p></div></div>
  </div>
</section>

<section class="container my-5">
  <h2 class="fw-bold text-center mb-4">Complaint Categories</h2>
  <div class="row g-3">
    <?php foreach ($categories as $cat): ?>
      <div class="col-md-6 col-lg-4">
        <div class="card-clean p-3 h-100">
          <h6 class="fw-bold mb-1"><i class="fa-solid fa-folder text-success me-2"></i><?= e($cat['name']) ?></h6>
          <p class="small text-muted mb-1"><?= e($cat['description']) ?></p>
          <small class="text-primary">Target SLA: <?= (int)$cat['sla_days'] ?> days</small>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
