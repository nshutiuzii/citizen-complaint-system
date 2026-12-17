<?php $role = current_user_role(); $current = basename($_SERVER['PHP_SELF']); ?>
<div class="col-md-3 col-lg-2 sidebar p-3">
  <div class="mb-4 px-2">
    <div class="small text-white-50 text-uppercase"><?= e($role) ?> Portal</div>
    <div class="fw-semibold text-truncate"><?= e($_SESSION['full_name'] ?? '') ?></div>
  </div>
  <nav class="nav flex-column">
    <?php if ($role === 'citizen'): ?>
      <a class="nav-link <?= $current==='dashboard.php'?'active':'' ?>" href="dashboard.php"><i class="fa-solid fa-house me-2"></i>Dashboard</a>
      <a class="nav-link <?= $current==='submit-complaint.php'?'active':'' ?>" href="submit-complaint.php"><i class="fa-solid fa-plus-circle me-2"></i>Submit Complaint</a>
      <a class="nav-link <?= $current==='my-complaints.php'?'active':'' ?>" href="my-complaints.php"><i class="fa-solid fa-folder-open me-2"></i>My Complaints</a>
      <a class="nav-link <?= $current==='notifications.php'?'active':'' ?>" href="notifications.php"><i class="fa-solid fa-bell me-2"></i>Notifications</a>
      <a class="nav-link <?= $current==='profile.php'?'active':'' ?>" href="profile.php"><i class="fa-solid fa-user-gear me-2"></i>Profile</a>
    <?php elseif ($role === 'officer'): ?>
      <a class="nav-link <?= $current==='dashboard.php'?'active':'' ?>" href="dashboard.php"><i class="fa-solid fa-gauge me-2"></i>Dashboard</a>
      <a class="nav-link <?= $current==='complaints.php'?'active':'' ?>" href="complaints.php"><i class="fa-solid fa-list-check me-2"></i>Assigned Queue</a>
      <a class="nav-link <?= $current==='profile.php'?'active':'' ?>" href="profile.php"><i class="fa-solid fa-user-gear me-2"></i>Profile</a>
    <?php elseif ($role === 'admin'): ?>
      <a class="nav-link <?= $current==='dashboard.php'?'active':'' ?>" href="dashboard.php"><i class="fa-solid fa-chart-line me-2"></i>Dashboard</a>
      <a class="nav-link <?= $current==='complaints.php'?'active':'' ?>" href="complaints.php"><i class="fa-solid fa-clipboard-list me-2"></i>All Complaints</a>
      <a class="nav-link <?= $current==='users.php'?'active':'' ?>" href="users.php"><i class="fa-solid fa-users me-2"></i>Citizens</a>
      <a class="nav-link <?= $current==='officers.php'?'active':'' ?>" href="officers.php"><i class="fa-solid fa-user-tie me-2"></i>Officers</a>
      <a class="nav-link <?= $current==='institutions.php'?'active':'' ?>" href="institutions.php"><i class="fa-solid fa-building-columns me-2"></i>Institutions</a>
      <a class="nav-link <?= $current==='departments.php'?'active':'' ?>" href="departments.php"><i class="fa-solid fa-sitemap me-2"></i>Departments</a>
      <a class="nav-link <?= $current==='categories.php'?'active':'' ?>" href="categories.php"><i class="fa-solid fa-tags me-2"></i>Categories</a>
      <a class="nav-link <?= $current==='reports.php'?'active':'' ?>" href="reports.php"><i class="fa-solid fa-file-export me-2"></i>Reports</a>
      <a class="nav-link <?= $current==='audit-logs.php'?'active':'' ?>" href="audit-logs.php"><i class="fa-solid fa-clock-rotate-left me-2"></i>Audit Logs</a>
    <?php endif; ?>
    <hr class="border-secondary">
    <a class="nav-link text-warning" href="<?= BASE_URL ?>/logout.php"><i class="fa-solid fa-right-from-bracket me-2"></i>Logout</a>
  </nav>
</div>
