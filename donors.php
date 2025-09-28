<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
require 'db.php';

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $stmt = $conn->prepare("
      INSERT INTO donors (name, email, contact, blood_group, gender, status)
      VALUES (?, ?, ?, ?, ?, 'pending')
    ");
    $stmt->bind_param("sssss",
        $_POST['name'], $_POST['email'], $_POST['contact'],
        $_POST['blood_group'], $_POST['gender']
    );
    $stmt->execute();
    $success = $stmt->affected_rows ? "Donor submitted for approval!" : "Error saving donor.";
    $stmt->close();
}

// Fetch all donors
$res = $conn->query("
  SELECT id, name, email, contact, blood_group, gender, status, created_date
  FROM donors
  ORDER BY created_date DESC
");
$allDonors = $res->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Register & View Donors</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background:#f2f2f2; font-family:'Segoe UI',sans-serif; padding:1rem; }
    h2 { color:#dc3545; }
    .form-container, .table-container {
      background:#fff; padding:1rem; border-radius:0.5rem; box-shadow:0 0 10px rgba(0,0,0,0.1);
    }
    .form-container { margin-bottom:1.5rem; }
  </style>
</head>
<body>
  <div class="table-container">
    <h4 class="text-danger"><b>Records</b></h4>
    <div class="table-responsive">
      <table class="table table-striped table-hover">
        <thead class="table-light">
          <tr>
            <th>ID</th>
            <th>Name</th>
            <th class="d-none d-sm-table-cell">Email</th>
            <th>Contact</th>
            <th class="d-none d-md-table-cell">Blood Group</th>
            <th class="d-none d-md-table-cell">Gender</th>
            <th class="d-none d-lg-table-cell">Date</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($allDonors as $d): ?>
          <tr>
            <td><?= $d['id'] ?></td>
            <td><?= htmlspecialchars($d['name']) ?></td>
            <td class="d-none d-sm-table-cell"><?= htmlspecialchars($d['email']) ?></td>
            <td><?= htmlspecialchars($d['contact']) ?></td>
            <td class="d-none d-md-table-cell"><?= htmlspecialchars($d['blood_group']) ?></td>
            <td class="d-none d-md-table-cell"><?= htmlspecialchars($d['gender']) ?></td>
            <td class="d-none d-lg-table-cell"><?= htmlspecialchars($d['created_date']) ?></td>
            <td><?= htmlspecialchars(ucfirst($d['status'])) ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <a href="dashboard.php" class="btn btn-secondary mt-4">← Back to Dashboard</a>
    </div>
  </div>
</body>
</html>
