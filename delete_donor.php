<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "project_db");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = "";
$status = "";

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    $stmt = $conn->prepare("DELETE FROM donors WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        $message = "Donor deleted successfully.";
        $status = "success";
    } else {
        $message = "Failed to delete donor.";
        $status = "danger";
    }

    $stmt->close();
} else {
    $message = "Invalid donor ID.";
    $status = "warning";
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Delete Donor</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
      background-color: #f8f9fa;
      font-family: 'Segoe UI', sans-serif;
      padding: 20px;
    }
    .delete-wrapper {
      max-width: 500px;
      margin: auto;
      background: #fff;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      text-align: center;
    }
    .alert {
      font-size: 1rem;
      padding: 15px;
    }
    .btn-back {
      margin-top: 20px;
      width: 100%;
    }
    @media (max-width: 576px) {
      .delete-wrapper {
        padding: 20px;
      }
      .alert {
        font-size: 0.95rem;
      }
    }
  </style>
</head>
<body>

  <div class="delete-wrapper">
    <?php if ($message): ?>
      <div class="alert alert-<?= htmlspecialchars($status) ?>">
        <?= htmlspecialchars($message) ?>
      </div>
    <?php endif; ?>
    <a href="donors.php" class="btn btn-outline-danger btn-back">← Back to Donor List</a>
    <a href="dashboard.php" class="btn btn-secondary mt-4">← Back to Dashboard</a>
  </div>

</body>
</html>
