<?php
require('classes/resident.class.php');
$userdetails = $bmis->get_userdata();
$bmis->validate_admin();

// Handle Approval or Rejection
if (isset($_GET['approve'])) {
    $id = $_GET['approve'];
    $bmis->update_status('tbl_resident', 'account_status', 'approved', 'id_resident', $id);
    header("Location: resident_approval.php?msg=approved");
    exit;
}

if (isset($_GET['reject'])) {
    $id = $_GET['reject'];
    $bmis->update_status('tbl_resident', 'account_status', 'rejected', 'id_resident', $id);
    header("Location: resident_approval.php?msg=rejected");
    exit;
}

// Get pending residents
$pending_residents = $bmis->get_data("SELECT * FROM tbl_resident WHERE account_status='pending' ORDER BY id_resident DESC");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Resident Approval</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background-color: #f4f6f9; }
    .card { border-radius: 15px; box-shadow: 0 3px 10px rgba(0,0,0,0.1); }
    .title { color: #1f3c88; font-weight: 600; }
  </style>
</head>
<body>

<div class="container my-4">
  <h2 class="title mb-4">👥 Resident Account Approval</h2>

  <?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success"><?= ucfirst($_GET['msg']); ?> successfully!</div>
  <?php endif; ?>

  <div class="card p-3">
    <table class="table table-striped">
      <thead class="table-dark">
        <tr>
          <th>ID</th>
          <th>Resident Name</th>
          <th>Email</th>
          <th>Address</th>
          <th>Date Registered</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
      <?php if (empty($pending_residents)): ?>
        <tr><td colspan="6" class="text-center text-muted">No pending accounts</td></tr>
      <?php else: ?>
        <?php foreach($pending_residents as $res): ?>
          <tr>
            <td><?= $res['id_resident']; ?></td>
            <td><?= $res['fname'] . ' ' . $res['lname']; ?></td>
            <td><?= $res['email']; ?></td>
            <td><?= $res['address']; ?></td>
            <td><?= $res['date_registered']; ?></td>
            <td>
              <a href="?approve=<?= $res['id_resident']; ?>" class="btn btn-success btn-sm">Approve</a>
              <a href="?reject=<?= $res['id_resident']; ?>" class="btn btn-danger btn-sm">Reject</a>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

</body>
</html>
