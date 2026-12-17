<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/notifications.php';
$pageTitle = $pageTitle ?? APP_SHORT_NAME;
$unreadCount = is_logged_in() ? unread_notification_count($pdo, current_user_id()) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle) ?> | <?= e(APP_SHORT_NAME) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
  <link href="<?= BASE_URL ?>/assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark navbar-gov sticky-top shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="<?= BASE_URL ?>/index.php">
      <i class="fa-solid fa-shield-halved text-success"></i> <?= e(APP_SHORT_NAME) ?>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/track-complaint.php">Track Complaint</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/about.php">About</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/how-it-works.php">How It Works</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/contact.php">Contact</a></li>
      </ul>
      <div class="d-flex align-items-center gap-2">
        <?php if (is_logged_in()): ?>
          <?php if (current_user_role() === 'citizen'): ?>
            <a href="<?= BASE_URL ?>/citizen/notifications.php" class="btn btn-sm btn-outline-light position-relative">
              <i class="fa-solid fa-bell"></i>
              <?php if ($unreadCount > 0): ?>
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"><?= $unreadCount ?></span>
              <?php endif; ?>
            </a>
          <?php endif; ?>
          <a href="<?= BASE_URL . '/' . current_user_role() . '/dashboard.php' ?>" class="btn btn-sm btn-accent">
            <i class="fa-solid fa-gauge me-1"></i> Dashboard
          </a>
          <a href="<?= BASE_URL ?>/logout.php" class="btn btn-sm btn-outline-light">Logout</a>
        <?php else: ?>
          <a href="<?= BASE_URL ?>/login.php" class="btn btn-sm btn-outline-light">Login</a>
          <a href="<?= BASE_URL ?>/register.php" class="btn btn-sm btn-accent">Register</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>
<?php if ($flash = get_flash()): ?>
  <div class="container mt-3">
    <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show">
      <?= e($flash['message']) ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  </div>
<?php endif; ?>
