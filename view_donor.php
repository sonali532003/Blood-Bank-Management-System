<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "project_db");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get donor ID from URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch donor record
$result = $conn->query("SELECT * FROM donors WHERE id = $id");

if ($result->num_rows !== 1) {
    echo "<h3 style='text-align:center; margin-top: 50px;'>Donor not found.</h3>";
    exit;
}

$donor = $result->fetch_assoc();
$photo = !empty($donor['photo']) ? $donor['photo'] : 'uploads/default-avatar.png';

$stmt = $conn->prepare("
    SELECT name, email, contact, blood_group, gender, created_date
    FROM donors
    WHERE status = 'approved'
    ORDER BY created_date DESC
    LIMIT 10
");

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Donor Details</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f4f6f9;
      font-family: 'Segoe UI', sans-serif;
      padding: 15px;
    }
    .detail-container {
      max-width: 700px;
      margin: auto;
      background: #fff;
      padding: 35px;
      border-radius: 12px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    }
    h2 {
      color: #dc3545;
      font-weight: bold;
      margin-bottom: 30px;
      text-align: center;
    }
    .detail-row {
      margin-bottom: 15px;
    }
    .detail-label {
      font-weight: 600;
      color: #555;
    }
    .detail-value {
      color: #000;
      margin-top: 3px;
    }
    .donor-photo {
      display: block;
      margin: 20px auto;
      max-width: 200px;
      max-height: 200px;
      border-radius: 12px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.2);
    }
    .btn-back {
      margin-top: 30px;
      text-align: center;
    }
    @media (max-width: 576px) {
      .detail-container {
        padding: 25px 20px;
      }
      h2 {
        font-size: 1.6rem;
      }
      .detail-label {
        font-size: 0.95rem;
      }
      .detail-value {
        font-size: 0.95rem;
      }
    }
  </style>
</head>
<body>

<div class="detail-container">
  <h2>Donor Details</h2>

  <img src="img/images.png" alt="Donor Photo" class="donor-photo" />

  <div class="detail-row">
    <div class="detail-label">Full Name:</div>
    <div class="detail-value"><?= htmlspecialchars($donor['name']) ?></div>
  </div>

  <div class="detail-row">
    <div class="detail-label">Email:</div>
    <div class="detail-value"><?= htmlspecialchars($donor['email']) ?></div>
  </div>

  <div class="detail-row">
    <div class="detail-label">Mobile Number:</div>
    <div class="detail-value"><?= htmlspecialchars($donor['contact']) ?></div>
  </div>

  <div class="detail-row">
    <div class="detail-label">Blood Group:</div>
    <div class="detail-value"><?= htmlspecialchars($donor['blood_group']) ?></div>
  </div>

  <div class="detail-row">
    <div class="detail-label">Gender:</div>
    <div class="detail-value"><?= htmlspecialchars($donor['gender']) ?></div>
  </div>

  <div class="detail-row">
    <div class="detail-label">Registered On:</div>
    <div class="detail-value"><?= date('d-m-Y h:i A', strtotime($donor['created_date'])) ?></div>
  </div>

  <div class="btn-back">
    <a href="dashboard.php" class="btn btn-secondary mt-3">← Back to Dashboard</a>
  </div>
</div>

</body>
</html>
