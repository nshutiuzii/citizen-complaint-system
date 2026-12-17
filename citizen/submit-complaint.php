<?php
$pageTitle = 'Submit Complaint';
require_once __DIR__ . '/../includes/header.php';
require_role('citizen');
$uid = current_user_id();

$categories = $pdo->query("SELECT * FROM categories WHERE status='active' ORDER BY name")->fetchAll();
$institutions = $pdo->query("SELECT * FROM institutions WHERE status='active' ORDER BY name")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $title = trim($_POST['title'] ?? '');
    $catId = (int)($_POST['category_id'] ?? 0);
    $instId = !empty($_POST['institution_id']) ? (int)$_POST['institution_id'] : null;
    $desc = trim($_POST['description'] ?? '');
    $loc = trim($_POST['location_text'] ?? '');
    $dist = trim($_POST['district'] ?? '');
    $lat = $_POST['latitude'] !== '' ? (float)$_POST['latitude'] : null;
    $lng = $_POST['longitude'] !== '' ? (float)$_POST['longitude'] : null;
    $priority = in_array($_POST['priority'] ?? '', ['low','medium','high','urgent'], true) ? $_POST['priority'] : 'medium';

    if ($title && $catId && $desc && $loc) {
        $ref = generate_reference_number($pdo);
        $catStmt = $pdo->prepare("SELECT sla_days, default_institution_id FROM categories WHERE id=?");
        $catStmt->execute([$catId]);
        $catInfo = $catStmt->fetch();
        $sla = (int)($catInfo['sla_days'] ?? 7);
        $instId = $instId ?: ($catInfo['default_institution_id'] ?? null);
        $due = date('Y-m-d', strtotime("+{$sla} days"));

        $stmt = $pdo->prepare("INSERT INTO complaints (reference_number, citizen_id, category_id, institution_id, title, description, location_text, district, latitude, longitude, priority, status, due_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Submitted', ?)");
        $stmt->execute([$ref, $uid, $catId, $instId, $title, $desc, $loc, $dist, $lat, $lng, $priority, $due]);
        $cid = (int)$pdo->lastInsertId();

        $pdo->prepare("INSERT INTO complaint_updates (complaint_id, updated_by, previous_status, new_status, comment, is_public) VALUES (?, ?, NULL, 'Submitted', 'Complaint submitted by citizen.', 1)")->execute([$cid, $uid]);
        handle_evidence_upload($pdo, $cid, $uid, 'evidence', 'submission');
        create_notification($pdo, $uid, $cid, 'Complaint Submitted', "Your complaint {$ref} has been received successfully.");
        log_audit($pdo, $uid, 'COMPLAINT_SUBMITTED', 'complaints', $cid, "Submitted {$ref}");

        set_flash('success', "Complaint submitted! Your reference number is {$ref}");
        header("Location: complaint-details.php?id={$cid}");
        exit;
    } else {
        set_flash('danger', 'Please complete all required fields.');
    }
}
?>
<div class="container-fluid"><div class="row">
  <?php require_once __DIR__ . '/../includes/sidebar.php'; ?>
  <div class="col-md-9 col-lg-10 p-4">
    <h3 class="fw-bold mb-4">Submit New Complaint</h3>
    <div class="card-clean p-4">
      <form method="POST" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="row g-3">
          <div class="col-md-8"><label class="form-label">Complaint Title *</label><input type="text" name="title" class="form-control" required></div>
          <div class="col-md-4"><label class="form-label">Priority</label>
            <select name="priority" class="form-select">
              <option value="low">Low</option><option value="medium" selected>Medium</option>
              <option value="high">High</option><option value="urgent">Urgent</option>
            </select>
          </div>
          <div class="col-md-6"><label class="form-label">Category *</label>
            <select name="category_id" class="form-select" required>
              <option value="">-- Select Category --</option>
              <?php foreach ($categories as $c): ?><option value="<?= (int)$c['id'] ?>"><?= e($c['name']) ?></option><?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-6"><label class="form-label">Institution (Optional)</label>
            <select name="institution_id" class="form-select">
              <option value="">-- Auto-detect from Category --</option>
              <?php foreach ($institutions as $i): ?><option value="<?= (int)$i['id'] ?>"><?= e($i['name']) ?></option><?php endforeach; ?>
            </select>
          </div>
          <div class="col-12"><label class="form-label">Detailed Description *</label><textarea name="description" rows="4" class="form-control" required></textarea></div>
          <div class="col-md-6"><label class="form-label">Location *</label><input type="text" name="location_text" class="form-control" placeholder="Street, cell, landmark" required></div>
          <div class="col-md-6"><label class="form-label">District</label><input type="text" name="district" class="form-control" placeholder="e.g. Nyarugenge"></div>
          <div class="col-md-6"><label class="form-label">GPS Latitude (Optional)</label><input type="text" name="latitude" class="form-control" placeholder="-1.9441"></div>
          <div class="col-md-6"><label class="form-label">GPS Longitude (Optional)</label><input type="text" name="longitude" class="form-control" placeholder="30.0619"></div>
          <div class="col-12"><label class="form-label">Supporting Photos / Documents (JPG, PNG, WEBP, PDF - Max 5MB each)</label><input type="file" name="evidence[]" class="form-control" multiple accept=".jpg,.jpeg,.png,.webp,.pdf"></div>
          <div class="col-12"><button class="btn btn-accent px-4 py-2"><i class="fa-solid fa-paper-plane me-2"></i>Submit Complaint</button></div>
        </div>
      </form>
    </div>
  </div>
</div></div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
