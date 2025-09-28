<?php
session_start();
if (!isset($_SESSION['username'])) header("Location: login.php");
$username = $_SESSION['username'];
$email = $_SESSION['email'] ?? 'Not Available';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Profile</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: #f0f2f5;
      font-family: 'Segoe UI', sans-serif;
    }
    .card {
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    .profile-img {
      width: 120px;
      height: 120px;
      object-fit: cover;
      border-radius: 50%;
      border: 3px solid #dc3545;
    }
    .info-label {
      font-weight: 600;
      color: #555;
    }
    .info-value {
      font-size: 1.1rem;
      color: #333;
    }
  </style>
</head>
<body>
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-12 col-sm-10 col-md-8 col-lg-6">
        <div class="card shadow-sm text-center p-4">
          <div class="mb-3">
            <img src="img/images.png" alt="Profile Image" class="profile-img">
          </div>
          <h4 class="mb-1"><?= htmlspecialchars($username) ?></h4>
          <p class="text-muted">Admin</p>
          <hr>
          <div class="text-start mt-4">
            <p><span class="info-label">Username:</span> <span class="info-value"><?= htmlspecialchars($username) ?></span></p>
            <p><span class="info-label">Email:</span> <span class="info-value"><?= htmlspecialchars($email) ?></span></p>
          </div>
          <a href="dashboard.php" class="btn btn-danger btn-block w-100 mt-3">← Back to Dashboard</a>
        </div>
      </div>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
