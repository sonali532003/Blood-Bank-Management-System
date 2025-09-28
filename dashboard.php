<?php
session_start();
if (!isset($_SESSION['username'])) header("Location: login.php");
include 'db.php';

// Filters & pagination
$search = trim($_GET['search'] ?? '');
$date = trim($_GET['date'] ?? '');
$page = max(1, intval($_GET['page'] ?? 1));
$perPage = 6;
$offset = ($page - 1) * $perPage;

$clauses = []; $params = []; $types = '';
if ($search) {
  $clauses[] = "(name LIKE ? OR email LIKE ? OR contact LIKE ?)";
  $params = [...$params, "%$search%", "%$search%", "%$search%"];
  $types .= 'sss';
}
if ($date) {
  $clauses[] = "DATE(created_date) = ?";
  $params[] = $date;
  $types .= 's';
}
$where = $clauses ? "WHERE " . implode(" AND ", $clauses) : '';

// 1. Total donors
$stmt = $conn->prepare("SELECT COUNT(*) AS total FROM donors $where");
if ($types) $stmt->bind_param($types, ...$params);
$stmt->execute();
$totalDonors = intval($stmt->get_result()->fetch_assoc()['total']);
$totalPages = ceil($totalDonors / $perPage);

// 2. Donor list with gender included
$stmt = $conn->prepare("
  SELECT id, name, email, contact, blood_group, gender, created_date
  FROM donors $where
  ORDER BY created_date DESC
  LIMIT ?, ?
");
$bindTypes = $types . 'ii';
$allParams = array_merge($params, [$offset, $perPage]);
$stmt->bind_param($bindTypes, ...$allParams);
$stmt->execute();
$rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// 3. Units count
$res = $conn->query("SELECT SUM(quantity) AS total FROM units");
$totalUnits = ($res && $r = $res->fetch_assoc()) ? $r['total'] : 0;

// 4. Pending requests count
$result = $conn->query("SELECT COUNT(*) AS cnt FROM donors WHERE status = 'pending'");
$row = $result->fetch_assoc();
$pendingCount = intval($row['cnt'] ?? 0);

// 5. Approved requests count
$result2 = $conn->query("SELECT COUNT(*) AS cnt FROM donors WHERE status = 'approved'");
$row2 = $result2->fetch_assoc();
$approvedCount = intval($row2['cnt'] ?? 0);

$success = $_GET['success'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Blood Bank Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <style>
    body,html{height:100%;margin:0;background:#f0f2f5;font-family:'Segoe UI',sans-serif;}
    .wrapper{display:flex;flex-direction:column;height:100%;}
    .sidebar{width:220px;background:#dc3545;color:#fff;position:fixed;top:0;left:-220px;height:100%;padding:15px;transition:left .3s;}
    .sidebar.show{left:0;}
    .sidebar a{color:#fff;display:block;margin:10px 0;padding:6px 8px;border-radius:4px;text-decoration:none;}
    .sidebar a:hover{background:rgba(255,255,255,0.1);}
    .content{margin-left:0;padding:20px;flex-grow:1;transition:margin-left .3s;}
    .content.shifted{margin-left:220px;}
    .dashboard-card{border-left:5px solid #dc3545;border-radius:6px;background:#fff;box-shadow:0 4px 12px rgba(0,0,0,0.08);padding:1rem;display:flex;flex-direction:column;justify-content:space-between;min-height:120px;}
    .border-start-success{border-left-color:#198754!important;}
    .border-start-info{border-left-color:#0dcaf0!important;}
    .border-start-warning{border-left-color:#ffc107!important;}
  </style>
</head>
<body>
  <div class="wrapper">
    <div class="sidebar" id="sidebar">
      <a href="dashboard.php"><i class="fa fa-home me-2 mt-5"></i>Home</a>
      <a href="donors.php"><i class="fa fa-users me-2"></i>Donors</a>
      <a href="available_units.php"><i class="fa fa-droplet me-2"></i>Available Units</a>
      <a href="pending_donors.php"><i class="fa fa-hourglass-half me-2"></i>Pending Requests</a>
      <a href="approved_donors.php"><i class="fa fa-check me-2"></i>Approved Donors</a>
      <a href="profile.php"><i class="fa fa-user me-2"></i>Profile</a>
      <a href="logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a>
    </div>

    <nav class="navbar fixed-top navbar-dark bg-danger">
      <button class="btn btn-light me-3" id="toggleBtn">☰</button>
      <span class="navbar-brand">Blood Bank</span>
      <a href="donors.php" class="btn btn-outline-dark text-white btn-sm">+ Register Donor</a>
      <div class="ms-auto me-3 d-flex align-items-center text-white">
        <span class="me-3">Welcome, <?= htmlspecialchars($_SESSION['username']) ?></span>
        <a href="profile.php" class="btn btn-outline-light btn-sm me-2">Profile</a>
        <a href="logout.php" class="btn btn-light btn-sm">Logout</a>
      </div>
    </nav>

    <nav class="navbar fixed-top navbar-light bg-white mt-5">
      <div class="container-fluid">
        <form class="d-flex" method="get">
          <div class="input-group input-group-sm">
            <input name="search" class="form-control" placeholder="Search donors…" value="<?= htmlspecialchars($search) ?>">
            <input name="date" type="date" class="form-control" value="<?= htmlspecialchars($date) ?>">
            <button class="btn btn-outline-secondary"><i class="fas fa-search"></i></button>
            <a href="dashboard.php" class="btn btn-outline-danger ms-2"><i class="fas fa-times-circle"></i></a>
          </div>
        </form>
      </div>
    </nav>

    <div class="content" id="mainContent">
      <?php if ($success === 'registered'): ?>
        <div class="alert alert-success alert-dismissible fade show">Donor registered successfully.<button class="btn-close" data-bs-dismiss="alert"></button></div>
      <?php endif; ?>

      <div class="row g-5 mb-4 mt-5">
        <div class="col-md-3"><div class="card dashboard-card"><h5>Registered</h5><h2><?= $totalDonors ?></h2></div></div>
        <div class="col-md-3">
        <div class="card dashboard-card border-start-success"><h5>Available Units</h5><h2><?= $totalUnits ?></h2></div></div>
        <div class="col-md-3"><div class="card dashboard-card border-start-info"><h5>Pending Requests</h5><h2><?= $pendingCount ?></h2></div></div>
        <div class="col-md-3"><div class="card dashboard-card border-start-warning"><h5>Approved Requests</h5><h2><?= $approvedCount ?></h2></div></div>
      </div>

      <div class="mb-3"><a href="register_donor.php" class="btn btn-dark btn-sm"><i class="fa fa-plus-circle"></i> Add New Donor</a></div>

      <div class="table-responsive">
        <p><strong><?= $totalDonors ?></strong> donors found
          <?= ($search||$date) ? "for " . ($search ? "“".htmlspecialchars($search)."”" : "") . ($search && $date ? " and " : "") . ($date ? htmlspecialchars($date) : "") : "" ?>.
        </p>
        <table class="table table-striped bg-white">
          <thead class="table-danger">
            <tr>
              <th>Name</th><th>Email</th><th>Contact</th><th>Blood Group</th><th>Gender</th><th>Date</th><th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($rows): foreach ($rows as $r): ?>
            <tr>
              <td><?= htmlspecialchars($r['name']) ?></td>
              <td><?= htmlspecialchars($r['email']) ?></td>
              <td><?= htmlspecialchars($r['contact']) ?></td>
              <td><?= htmlspecialchars($r['blood_group']) ?></td>
              <td><?= htmlspecialchars($r['gender']) ?></td>
              <td><?= htmlspecialchars($r['created_date']) ?></td>
              <td>
                <a href="view_donor.php?id=<?= $r['id'] ?>" class="btn btn-info btn-sm text-white"><i class="fa fa-eye"></i></a>
                <a href="edit_donor.php?id=<?= $r['id'] ?>" class="btn btn-warning btn-sm text-white"><i class="fa fa-edit"></i></a>
                <a href="delete_donor.php?id=<?= $r['id'] ?>" onclick="return confirm('Delete this donor?')" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></a>
              </td>
            </tr>
            <?php endforeach; else: ?>
            <tr><td colspan="7" class="text-center">No records found.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

      <?php if ($totalPages > 1): ?>
      <nav class="d-flex justify-content-center mt-3">
        <ul class="pagination pagination-sm">
          <?php $q = http_build_query(array_filter(['search'=>$search,'date'=>$date])); ?>
          <?php for($i=1;$i<=$totalPages;$i++): ?>
          <li class="page-item <?= $i===$page?'active':'' ?>"><a class="page-link" href="?<?= $q ?>&page=<?= $i ?>"><?= $i ?></a></li>
          <?php endfor; ?>
        </ul>
      </nav>
      <?php endif; ?>
    </div>

    <span class="badge bg-white text-dark ms-2">total record: <?= $totalDonors ?></span>
    <footer class="text-center py-2 bg-white">&copy;<?= date('Y') ?> Blood Bank Dashboard</footer>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    document.getElementById('toggleBtn').onclick = () => {
      document.getElementById('sidebar').classList.toggle('show');
      document.getElementById('mainContent').classList.toggle('shifted');
    };
  </script>
</body>
</html>
