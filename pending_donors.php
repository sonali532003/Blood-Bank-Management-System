<?php
session_start();
require 'db.php';

// Handle Approve/Reject action
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $action = $_GET['action'];

    if ($action === 'approve') {
        $conn->query("UPDATE donors SET status = 'approved' WHERE id = $id");
    } elseif ($action === 'reject') {
        $conn->query("UPDATE donors SET status = 'rejected' WHERE id = $id");
    }
    header("Location: pending_donors.php");
    exit;
}

// Fetch pending donors
$result = $conn->query("SELECT * FROM donors WHERE status = 'pending'");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pending Donors</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            margin: 10px;
            background-color: #f9f9f9;
        }

        h2 {
            text-align: center;
            color: red;
            margin-bottom: 20px;
        }

        .table-wrapper {
            overflow-x: auto;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            padding: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 600px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 10px 8px;
            text-align: center;
        }

        th {
            background-color: #f1f1f1;
            font-weight: bold;
        }

        .btn {
            padding: 8px 12px;
            font-size: 14px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin: 4px 0;
            width: 100px;
        }

        .approve {
            background-color: #4CAF50;
            color: white;
        }

        .reject {
            background-color: #f44336;
            color: white;
        }

        @media (max-width: 600px) {
            table, thead, tbody, tr, td, th {
                display: block;
            }

            thead {
                display: none;
            }

            tr {
                margin-bottom: 15px;
                border: 1px solid #ccc;
                border-radius: 8px;
                padding: 10px;
                background-color: #fff;
            }

            td {
                text-align: right;
                padding-left: 50%;
                position: relative;
                border: none;
                border-bottom: 1px solid #eee;
            }

            td::before {
                content: attr(data-label);
                position: absolute;
                left: 15px;
                width: 45%;
                font-weight: bold;
                text-align: left;
            }

            .action-buttons {
                display: flex;
                flex-direction: column;
                align-items: flex-end;
                gap: 5px;
            }

            .btn {
                width: 100%;
                max-width: 120px;
            }
        }
    </style>
</head>
<body>
    <h2><b>Pending Donors</b></h2>
    <div class="table-wrapper">
        <?php if ($result && $result->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Blood Group</th>
                        <th>Email</th>
                        <th>Contact</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td data-label="Name"><?= htmlspecialchars($row['name']) ?></td>
                        <td data-label="Blood Group"><?= htmlspecialchars($row['blood_group']) ?></td>
                        <td data-label="Email"><?= htmlspecialchars($row['email']) ?></td>
                        <td data-label="Contact"><?= htmlspecialchars($row['contact']) ?></td>
                        <td data-label="Actions">
                            <div class="action-buttons">
                                <a class="btn approve" href="?action=approve&id=<?= $row['id'] ?>">Approve</a>
                                <a class="btn reject" href="?action=reject&id=<?= $row['id'] ?>" onclick="return confirm('Reject this donor?')">Reject</a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p style="text-align:center;">No pending donors found.</p>
        <?php endif; ?>
    </div>
    <a href="dashboard.php" class="btn btn-secondary mt-5">← Back to Dashboard</a>
</body>
</html>
