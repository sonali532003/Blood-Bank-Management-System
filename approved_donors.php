<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
require 'db.php';

// Fetch approved donors
$stmt = $conn->prepare("
  SELECT id, name, email, contact, blood_group, gender, created_date
  FROM donors
  WHERE status = ?
  ORDER BY created_date DESC
");
$status = 'approved';
$stmt->bind_param('s', $status);
$stmt->execute();
$approvedList = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Approved Donors</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background: #f8f9fa; font-family: 'Segoe UI', sans-serif; padding: 1rem; }
  </style>
</head>
<body>
  <div class="container">
    <h2 class="text-success mb-4" style="text-align: center;"><b>Approved Donors</b></h2>

    <?php if (empty($approvedList)): ?>
      <div class="alert alert-info">No approved donors yet.</div>
    <?php else: ?>
      <div class="table-responsive">
        <table class="table table-striped table-hover">
          <thead class="table-success">
            <tr>
              <th>ID</th>
              <th>Name</th>
              <th class="d-none d-sm-table-cell">Email</th>
              <th>Contact</th>
              <th class="d-none d-md-table-cell">Blood Group</th>
              <th class="d-none d-md-table-cell">Gender</th>
              <th class="d-none d-lg-table-cell">Date Approved</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($approvedList as $d): ?>
              <tr>
                <td><?= $d['id'] ?></td>
                <td><?= htmlspecialchars($d['name']) ?></td>
                <td class="d-none d-sm-table-cell"><?= htmlspecialchars($d['email']) ?></td>
                <td><?= htmlspecialchars($d['contact']) ?></td>
                <td class="d-none d-md-table-cell"><?= htmlspecialchars($d['blood_group']) ?></td>
                <td class="d-none d-md-table-cell"><?= htmlspecialchars($d['gender']) ?></td>
                <td class="d-none d-lg-table-cell"><?= htmlspecialchars($d['created_date']) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>

    <a href="dashboard.php" class="btn btn-secondary mt-3">← Back to Dashboard</a>
  </div>
  
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
