<?php
session_start();
if (!isset($_SESSION['username'])) {
  header("Location: login.php");
  exit;
}
require 'db.php';

// Step 1: Define blood groups
$groups = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];

// Step 2: Get approved donor counts
$sql = "
  SELECT bg.blood_group, COALESCE(cnt.qty, 0) AS qty
  FROM (
    SELECT ? AS blood_group UNION ALL SELECT ? UNION ALL SELECT ?
    UNION ALL SELECT ? UNION ALL SELECT ? UNION ALL SELECT ?
    UNION ALL SELECT ? UNION ALL SELECT ?
  ) AS bg
  LEFT JOIN (
    SELECT blood_group, COUNT(*) AS qty
    FROM donors
    WHERE status = 'approved'
    GROUP BY blood_group
  ) cnt USING(blood_group)
  ORDER BY bg.blood_group
";
$stmt = $conn->prepare($sql);
$stmt->bind_param(str_repeat('s', count($groups)), ...$groups);
$stmt->execute();
$unitRows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Step 3: Save counts into `units` table
$insertStmt = $conn->prepare("
  INSERT INTO units (blood_group, quantity)
  VALUES (?, ?)
  ON DUPLICATE KEY UPDATE quantity = VALUES(quantity), updated_at = CURRENT_TIMESTAMP
");
foreach ($unitRows as $unit) {
  $group = $unit['blood_group'];
  $qty = (int)$unit['qty'];
  $insertStmt->bind_param("si", $group, $qty);
  $insertStmt->execute();
}
$insertStmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Available Blood Units</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <style>
    body { background-color: #f8f9fa; font-family: 'Segoe UI', sans-serif; }
    .card-unit {
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.05);
      transition: 0.3s;
    }
    .card-unit:hover { transform: translateY(-3px); }
    .card-unit h6 { margin: 0; font-weight: 500; color: #555; }
    .card-unit h3 { margin: 0; font-size: 2rem; color: #dc3545; }
  </style>
</head>
<body>
  <div class="container py-4">
    <h3 class="mb-4 text-danger text-center"><i class="fas fa-tint me-2"></i>Available Blood Units</h3>
    <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-4 g-3">
      <?php foreach ($unitRows as $unit): ?>
        <div class="col">
          <div class="card text-center p-3 card-unit bg-white">
            <h6><?= htmlspecialchars($unit['blood_group']) ?></h6>
            <h3><?= (int)$unit['qty'] ?></h3>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    <div class="text-center mt-4">
      <a href="dashboard.php" class="btn btn-outline-dark">← Back to Dashboard</a>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
