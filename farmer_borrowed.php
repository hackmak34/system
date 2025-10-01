<?php
session_start();
include 'php/config.php';
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'farmer') {
    header("Location: ../index.html");
    exit();
}
$farmer_id = $_SESSION['farmer_id'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Borrowed Machines</title>
    <style>
        body { 
            font-family:Arial; 
            background:#e6f2e6; 
            margin:0; 
        }

        .header { 
            background:#4CAF50; 
            color:#fff; 
            padding:15px; 
            text-align:center; 
        }
        
        .nav { 
            background:#3e8e41; 
            padding:10px; 
            display:flex; 
            justify-content:center; 
        }

        .nav a { 
            color:#fff; 
            margin:0 15px; 
            text-decoration:none; 
            font-weight:bold; 
        }

        .nav a:hover { 
            text-decoration:underline; 
        }

        .container { 
            padding:20px; 
        }

        table { 
            width:100%; 
            border-collapse:collapse; 
            background:#fff; 
            border-radius:10px;
            box-shadow:0 0 10px rgba(0,0,0,0.2); 
        }

        th, td { 
            padding:12px; 
            text-align:left; 
            border-bottom:1px solid #ddd; 
        }

        th { 
            background:#4CAF50; 
            color:#fff; 
        }

        tr:hover { 
            background:#f1f1f1; 
        }

        .btn-cancel { 
            background:#f44336; 
            color:#fff; 
            padding:5px 10px; 
            border:none; 
            border-radius:5px; 
            cursor:pointer; 
        }

        .btn-cancel:hover { 
            background:#da190b; 
        }
        
    </style>
</head>
<body>
    <div class="header">
        <h1>My Borrowed Machines</h1>
    </div>

    <div class="nav">
        <a href="farmer_dashboard.php">Dashboard</a>
        <a href="farmer_machines.php">Available Machines</a>
        <a href="farmer_borrowed.php">My Borrowed Machines</a>
        <a href="logout.php">Logout</a>
    </div>

    <div class="container">
        <table>
            <tr>
                <th>Machine</th>
                <th>Borrow Date</th>
                <th>Due Date</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
            <?php
            $query = "SELECT br.id, m.name AS machine_name, br.borrow_date, br.due_date, br.status
                      FROM borrow_requests br
                      JOIN machines m ON br.machine_id = m.id
                      WHERE br.farmer_id = $farmer_id
                      ORDER BY br.id DESC";
            $result = $conn->query($query);

            if($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo '<tr>';
                    echo '<td>' . htmlspecialchars($row['machine_name']) . '</td>';
                    echo '<td>' . $row['borrow_date'] . '</td>';
                    echo '<td>' . $row['due_date'] . '</td>';
                    echo '<td>' . ucfirst($row['status']) . '</td>';
                    if($row['status'] == 'pending') {
                        echo '<td><a href="php/cancel_borrow.php?id=' . $row['id'] . '" onclick="return confirm(\'Cancel this request?\');"><button class="btn-cancel">Cancel</button></a></td>';
                    } else {
                        echo '<td>-</td>';
                    }
                    echo '</tr>';
                }
            } else {
                echo '<tr><td colspan="5">No borrow requests found.</td></tr>';
            }
            ?>
        </table>
    </div>
</body>
</html>
