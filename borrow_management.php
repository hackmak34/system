<?php
session_start();
include 'php/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borrow Management - Admin</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            background-color: #e6f2e6; 
            margin: 0; 
        }

        .header { 
            background-color: #4CAF50; 
            color: white; 
            padding: 15px; 
            text-align: center; 
        }

        .nav { 
            background-color: #3e8e41; 
            padding: 10px; 
            display: flex; 
            justify-content: center; 
        }

        .nav a { 
            color: white; 
            margin: 0 15px; 
            text-decoration: none; 
            font-weight: bold; 
        }

        .nav a:hover {
         text-decoration: underline; 
     }

        .container { 
            padding: 20px; 
        }

        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 20px; 
            background-color: white; 
            border-radius: 10px; 
            box-shadow: 0 0 10px rgba(0,0,0,0.2); 
        }

        th, td { 
            padding: 12px; 
            text-align: left; 
            border-bottom: 1px solid #ddd; 
        }

        th { 
            background-color: #4CAF50; 
            color: white; 
        }

        tr:hover { 
            background-color: #f1f1f1; 
        }

        .status-pending { 
            color: orange; 
            font-weight: bold; 
        }

        .status-approved { 
            color: green; 
            font-weight: bold; 
        }

        .status-denied {
         color: red; 
         font-weight: bold; 
     }

        .status-returned {
         color: blue; 
         font-weight: bold; 
     }


        .btn { 
            padding: 5px 10px; 
            border: none; 
            border-radius: 5px; 
            cursor: pointer; 
            color: white; 
        }

        .btn-approve { 
            background-color: #4CAF50; 
        }

        .btn-approve:hover { 
            background-color: #45a049; 
        }

        .btn-deny { 
            background-color: #f44336; 
        }

        .btn-deny:hover { 
            background-color: #da190b; 
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Borrow Management</h1>
    </div>

    <div class="nav">
        <a href="admin_dashboard.php">Dashboard</a>
        <a href="machine_management.php">Machines</a>
        <a href="borrow_management.php">Borrow Requests</a>
        <a href="farmer_management.php">Farmers</a>
        <a href="logout.php">Logout</a>
    </div>

    <div class="container">
        <h3>All Borrow Requests</h3>
        <table>
            <tr>
                <th>Farmer Name</th>
                <th>Machine</th>
                <th>Borrow Date</th>
                <th>Due Date</th>
                <th>Status</th>
                <th>Action</th>
            </tr>

            <?php
            $query = "SELECT br.id, f.first_name, f.last_name, m.name AS machine_name, br.borrow_date, br.due_date, br.status 
                      FROM borrow_requests br
                      JOIN farmers f ON br.farmer_id = f.id
                      JOIN machines m ON br.machine_id = m.id
                      ORDER BY br.id DESC";
            $result = $conn->query($query);

            if($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo '<tr>';
                    echo '<td>' . htmlspecialchars($row['first_name'] . ' ' . $row['last_name']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['machine_name']) . '</td>';
                    echo '<td>' . $row['borrow_date'] . '</td>';
                    echo '<td>' . $row['due_date'] . '</td>';

                    $status_class = 'status-' . $row['status'];
                    echo '<td class="' . $status_class . '">' . ucfirst($row['status']) . '</td>';

                    if($row['status'] == 'pending') {
                        echo '<td>
                                <a href="php/approve_borrow.php?id=' . $row['id'] . '"><button class="btn btn-approve">Approve</button></a>
                                <a href="php/deny_borrow.php?id=' . $row['id'] . '"><button class="btn btn-deny">Deny</button></a>
                              </td>';
                    } else {
                        echo '<td>-</td>';
                    }

                    echo '</tr>';
                }
            } else {
                echo '<tr><td colspan="6">No borrow requests found.</td></tr>';
            }

            $conn->close();
            ?>
        </table>
    </div>
</body>
</html>
