<?php
$conn = new mysqli("localhost", "root", "", "project_db");

// Validate donor ID
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Handle form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name']);
  $email = trim($_POST['email']);
  $contact = trim($_POST['contact']);
  $blood = $_POST['blood_group'];
  $gender = $_POST['gender'];

  $stmt = $conn->prepare("UPDATE donors SET name = ?, email = ?, contact = ?, blood_group = ?, gender = ? WHERE id = ?");
  $stmt->bind_param("sssssi", $name, $email, $contact, $blood, $gender, $id);
  $stmt->execute();
  $stmt->close();

  header("Location: donors.php");
  exit;
}

// Fetch donor data
$result = $conn->prepare("SELECT * FROM donors WHERE id = ?");
$result->bind_param("i", $id);
$result->execute();
$data = $result->get_result();
$donor = $data->fetch_assoc();

if (!$donor) {
  echo "<h3 style='text-align:center; margin-top:50px;'>Donor not found.</h3>";
  exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Edit Donor</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
      background-color: #f5f6fa;
      font-family: 'Segoe UI', sans-serif;
      padding: 15px;
    }
    .edit-container {
      max-width: 600px;
      margin: auto;
      background: #ffffff;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    }
    h3 {
      color: #dc3545;
      font-weight: bold;
      margin-bottom: 25px;
      text-align: center;
    }
    label {
      font-weight: 500;
    }
    .btn-primary {
      background-color: #dc3545;
      border: none;
    }
    .btn-primary:hover {
      background-color: #bb2d3b;
    }
    @media (max-width: 576px) {
      .edit-container {
        padding: 25px 20px;
      }
      .btn, .form-control {
        font-size: 0.95rem;
      }
    }
  </style>
</head>
<body>

<div class="edit-container">
  <h3>Edit Donor</h3>
  <form method="POST">
    <div class="mb-3">
      <label for="name">Full Name</label>
      <input type="text" id="name" name="name" class="form-control" value="<?= htmlspecialchars($donor['name']) ?>" required>
    </div>
    <div class="mb-3">
      <label for="email">Email</label>
      <input type="email" id="email" name="email" class="form-control" value="<?= htmlspecialchars($donor['email']) ?>" required>
    </div>
    <div class="mb-3">
      <label for="contact">Mobile Number</label>
      <input type="text" id="contact" name="contact" class="form-control" value="<?= htmlspecialchars($donor['contact']) ?>" required>
    </div>
    <div class="mb-3">
      <label for="blood_group">Blood Group</label>
      <select id="blood_group" name="blood_group" class="form-select" required>
        <option value="">-- Select --</option>
        <?php
        $groups = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
        foreach ($groups as $g) {
          $selected = ($donor['blood_group'] == $g) ? 'selected' : '';
          echo "<option value='$g' $selected>$g</option>";
        }
        ?>
      </select>
    </div>
    <div class="mb-3">
      <label for="gender">Gender</label>
      <select id="gender" name="gender" class="form-select" required>
        <option value="">-- Select --</option>
        <?php
        $genders = ['Male', 'Female', 'Other'];
        foreach ($genders as $g) {
          $selected = ($donor['gender'] == $g) ? 'selected' : '';
          echo "<option value='$g' $selected>$g</option>";
        }
        ?>
      </select>
    </div>
    <button class="btn btn-primary" type="submit">Update Donor</button>
    <a href="donors.php" class="btn btn-secondary ms-2">Cancel</a>
  </form>
</div>

</body>
</html>
