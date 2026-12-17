<?php
$pageTitle = 'Manage All Complaints';
require_once __DIR__ . '/../includes/header.php';
require_role('admin');
$officers = $pdo->query("SELECT id, full_name FROM users WHERE role='officer' AND status='active'")->fetchAll();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $cid = (int)$_POST['complaint_id'];
    $oid = (int)$_POST['officer_id'];
    $pdo->prepare("UPDATE complaints SET assigned_officer_id=?, status='Assigned' WHERE id=?")->execute([$oid, $cid]);
    $pdo->prepare("INSERT INTO complaint_assignments (complaint_id, assigned_by, officer_id, note) VALUES (?, ?, ?, 'Assigned by admin')")->execute([$cid, current_user_id(), $oid]);
    $pdo->prepare("INSERT INTO complaint_updates (complaint_id, updated_by, previous_status, new_status, comment, is_public) VALUES (?, ?, 'Submitted', 'Assigned', 'Complaint assigned to responsible officer.', 1)")->execute([$cid, current_user_id()]);
    create_notification($pdo, $oid, $cid, 'New Complaint Assigned', 'You have been assigned a new complaint.');
    log_audit($pdo, current_user_id(), 'COMPLAINT_ASSIGNED', 'complaints', $cid, "Assigned to officer #{$oid}");
    set_flash('success', 'Complaint assigned.'); header('Location: complaints.php'); exit;
}
$rows = $pdo->query("SELECT c.*, cat.name AS category_name, u.full_name AS citizen_name, o.full_name AS officer_name FROM complaints c JOIN categories cat ON cat.id=c.category_id JOIN users u ON u.id=c.citizen_id LEFT JOIN users o ON o.id=c.assigned_officer_id ORDER BY c.created_at DESC")->fetchAll();
?>
<div class="container-fluid"><div class="row">
  <?php require_once __DIR__ . '/../includes/sidebar.php'; ?>
  <div class="col-md-9 col-lg-10 p-4">
    <h3 class="fw-bold mb-4">All Complaints</h3>
    <div class="card-clean p-4"><div class="table-responsive">
      <table class="table table-hover align-middle">
        <thead><tr><th>Ref</th><th>Title</th><th>Category</th><th>Citizen</th><th>Status</th><th>Officer</th><th>Assign</th></tr></thead>
        <tbody>
        <?php foreach ($rows as $r): ?>
          <tr>
            <td class="fw-semibold"><?= e($r['reference_number']) ?></td>
            <td><?= e($r['title']) ?></td>
            <td><?= e($r['category_name']) ?></td>
            <td><?= e($r['citizen_name']) ?></td>
            <td><?= status_badge($r['status']) ?></td>
            <td><?= e($r['officer_name'] ?? 'Unassigned') ?></td>
            <td>
              <form method="POST" class="d-flex gap-1"><?= csrf_field() ?><input type="hidden" name="complaint_id" value="<?= (int)$r['id'] ?>">
                <select name="officer_id" class="form-select form-select-sm" required>
                  <?php foreach ($officers as $o): ?><option value="<?= (int)$o['id'] ?>" <?= $r['assigned_officer_id']==$o['id']?'selected':'' ?>><?= e($o['full_name']) ?></option><?php endforeach; ?>
                </select>
                <button class="btn btn-sm btn-accent">Assign</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div></div>
  </div>
</div></div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
