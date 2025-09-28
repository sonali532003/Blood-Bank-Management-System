<?php
session_start();
include 'db.php';
$message = ''; // ✅ Ensure it’s always defined

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows === 1) {
        $user = $res->fetch_assoc();
        if (!empty($user['password']) && password_verify($password, $user['password'])) {
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $user['email'];
            header("Location: dashboard.php");
            exit;
        } else {
            $message = "Incorrect password.";
        }
    } else {
        $message = "User not found.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
      background: url('img/blood_bank.jpg') center/cover no-repeat fixed;
      font-family: 'Segoe UI', sans-serif;
    }
    .login-card {
      background: rgba(255,255,255,0.9);
      border: none;
      border-radius: 12px;
      padding: 2rem;
      max-width: 400px;
      width: 100%;
      box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }
    @media (max-width: 576px) {
      .login-card { padding: 1.5rem; margin: 1rem; }
    }
  </style>
</head>
<body>
  <div class="login-card">
    <h4 class="text-center mb-4">Login</h4>
    <?php if ($message): ?>
      <div class="alert alert-danger mb-3"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>
    <form method="post">
      <div class="form-floating mb-3">
        <input type="text" name="username" class="form-control" id="fUsername" placeholder="Username" required>
        <label for="fUsername">Username</label>
      </div>
      <div class="form-floating mb-3">
        <input type="password" name="password" class="form-control" id="fPassword" placeholder="Password" required>
        <label for="fPassword">Password</label>
      </div>
      <button type="submit" class="btn btn-primary btn-lg w-100">Login</button>
    </form>
    <div class="mt-3 text-center small">
      <a href="register.php">Register</a> | <a href="forgot-password.php">Forgot Password?</a>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
