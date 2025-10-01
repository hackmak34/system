<?php
session_start();
include 'php/config.php';

if(!isset($_GET['id'])) {
    header("Location: farmer_management.php");
    exit();
}

$farmer_id = $_GET['id'];

// Fetch farmer info
$stmt = $conn->prepare("SELECT first_name, last_name FROM farmers WHERE id=?");
$stmt->bind_param("i", $farmer_id);
$stmt->execute();
$result = $stmt->get_result();
$farmer = $result->fetch_assoc();

if(!$farmer) {
    header("Location: farmer_management.php");
    exit();
}

// Fetch borrow requests for this farmer
$query = "SELECT br.id, m.name AS machine_name, br.borrow_date, br.due_date, br.status
          FROM borrow_requests br
          JOIN machines m ON br.machine_id = m.id
          WHERE br.farmer_id = $farmer_id
          ORDER BY br.id DESC";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($farmer['first_name'] . ' ' . $farmer['last_name']) ?> - Borrow History</title>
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

    h3 { 
        color: #4CAF50; 
    }
    
</style>
</head>
<body>
<div class="header">
    <h1><?= htmlspecialchars($farmer['first_name'] . ' ' . $farmer['last_name']) ?> - Borrow History</h1>
</div>

<div class="nav">
    <a href="dashboard.php">Dashboard</a>
    <a href="machine_management.php">Machines</a>
    <a href="borrow_management.php">Borrow Requests</a>
    <a href="farmer_management.php">Farmers</a>
    <a href="logout.php">Logout</a>
</div>

<div class="container">
    <table>
        <tr>
            <th>Machine</th>
            <th>Borrow Date</th>
            <th>Due Date</th>
            <th>Status</th>
        </tr>
        <?php
        if($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $status_class = 'status-' . $row['status'];
                echo '<tr>';
                echo '<td>' . htmlspecialchars($row['machine_name']) . '</td>';
                echo '<td>' . $row['borrow_date'] . '</td>';
                echo '<td>' . $row['due_date'] . '</td>';
                echo '<td class="' . $status_class . '">' . ucfirst($row['status']) . '</td>';
                echo '</tr>';
            }
        } else {
            echo '<tr><td colspan="4">No borrow requests found for this farmer.</td></tr>';
        }
        $conn->close();
        ?>
    </table>
</div>
</body>
</html>
