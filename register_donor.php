<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "project_db");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $contact = trim($_POST['contact']);
    $blood_group = $_POST['blood_group'];
    $gender = $_POST['gender'];

    $stmt = $conn->prepare("INSERT INTO donors (name, email, contact, blood_group, gender) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $name, $email, $contact, $blood_group, $gender);
    $stmt->execute();
    $stmt->close();

    header("Location: donors.php?success=1");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Register Donor</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
      font-family: 'Segoe UI', sans-serif;
      padding: 15px;
    }
    .form-container {
      max-width: 600px;
      margin: auto;
      background: #fff;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }
    h2 {
      color: #dc3545;
      font-weight: bold;
      margin-bottom: 25px;
      text-align: center;
    }
    .btn-danger {
      width: 100%;
    }
    @media (max-width: 575px) {
      .form-container {
        padding: 20px;
      }
      h2 {
        font-size: 1.5rem;
      }
    }
  </style>
</head>
<body>

<div class="form-container">
  <h2>Register Blood Donor</h2>
  <form method="POST" action="">
    <div class="mb-3">
      <label class="form-label">Full Name</label>
      <input type="text" name="name" class="form-control" required />
    </div>
    <div class="mb-3">
      <label class="form-label">Email</label>
      <input type="email" name="email" class="form-control" required />
    </div>
    <div class="mb-3">
      <label class="form-label">Mobile Number</label>
      <input type="text" name="contact" class="form-control" required />
    </div>
    <div class="mb-3">
      <label class="form-label">Blood Group</label>
      <select name="blood_group" class="form-select" required>
        <option value="">-- Select --</option>
        <option>A+</option><option>A-</option><option>B+</option>
        <option>B-</option><option>AB+</option><option>AB-</option>
        <option>O+</option><option>O-</option>
      </select>
    </div>
    <div class="mb-3">
      <label class="form-label">Gender</label>
      <select name="gender" class="form-select" required>
        <option value="">-- Select --</option>
        <option>Male</option><option>Female</option><option>Other</option>
      </select>
    </div>
    <button type="submit" class="btn btn-danger">Submit Donor</button>
    <a href="dashboard.php" class="btn btn-secondary mt-3">← Back to Dashboard</a>
  </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
