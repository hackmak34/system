<?php
session_start();
include 'php/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Farmer Management - Admin</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #e6f2e6; margin: 0; }
        .header { background-color: #4CAF50; color: white; padding: 15px; text-align: center; }
        .nav { background-color: #3e8e41; padding: 10px; display: flex; justify-content: center; }
        .nav a { color: white; margin: 0 15px; text-decoration: none; font-weight: bold; }
        .nav a:hover { text-decoration: underline; }
        .container { padding: 20px; }

        table { width: 100%; border-collapse: collapse; background-color: white; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.2); }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #4CAF50; color: white; }
        tr:hover { background-color: #f1f1f1; }
        .btn-edit { padding: 5px 10px; border: none; border-radius: 5px; background-color: #4CAF50; color: white; cursor: pointer; }
        .btn-edit:hover { background-color: #45a049; }
        .btn-history { padding: 5px 10px; border: none; border-radius: 5px; background-color: #2196F3; color: white; cursor: pointer; }
        .btn-history:hover { background-color: #0b7dda; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Farmer Management</h1>
    </div>

    <div class="nav">
        <a href="admin_dashboard.php">Dashboard</a>
        <a href="machine_management.php">Machines</a>
        <a href="borrow_management.php">Borrow Requests</a>
        <a href="farmer_management.php">Farmers</a>
        <a href="logout.php">Logout</a>
    </div>

    <div class="container">
        <h3>All Farmers</h3>
        <table>
            <tr>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Birthdate</th>
                <th>Mobile</th>
                <th>Email</th>
                <th>Action</th>
            </tr>
            <?php
            $query = "SELECT * FROM farmers ORDER BY id DESC";
            $result = $conn->query($query);

            if($result->num_rows > 0) {
                while($farmer = $result->fetch_assoc()) {
                    echo '<tr>';
                    echo '<td>' . htmlspecialchars($farmer['first_name']) . '</td>';
                    echo '<td>' . htmlspecialchars($farmer['last_name']) . '</td>';
                    echo '<td>' . $farmer['birthdate'] . '</td>';
                    echo '<td>' . htmlspecialchars($farmer['mobile']) . '</td>';
                    echo '<td>' . htmlspecialchars($farmer['email']) . '</td>';
                    echo '<td>
                            <a href="edit_farmer.php?id=' . $farmer['id'] . '"><button class="btn-edit">Edit</button></a>
                            <a href="farmer_history.php?id=' . $farmer['id'] . '"><button class="btn-history">History</button></a>
                          </td>';
                    echo '</tr>';
                }
            } else {
                echo '<tr><td colspan="6">No farmers found.</td></tr>';
            }

            $conn->close();
            ?>
        </table>
    </div>
</body>
</html>
