<?php
session_start();
include 'php/config.php'; // Make sure path is correct

// Only allow admin users
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.html"); // redirect to login if not admin
    exit();
}

// Get admin name for display
$admin_name = $_SESSION['name'] ?? 'Admin';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - AgriSystem</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            background-color: #e6f2e6; 
            margin: 0; 
        }

        .header { 
            background-color: #4CAF50; 
            color: white; padding: 15px; 
            text-align: center; 
        }

        .container { 
            display: flex; 
            flex-wrap: wrap; 
            justify-content: space-around; 
            margin: 20px; 
        }

        .widget { 
            background-color: white; 
            border-radius: 10px; 
            padding: 20px; 
            margin: 10px; 
            width: 220px; 
            box-shadow: 0 0 10px rgba(0,0,0,0.2); 
            text-align: center; 
        }

        .widget h2 { 
            margin: 0; 
            color: #4CAF50; 
            font-size: 28px; 
        }

        .widget p { 
            margin: 10px 0 0 0; 
            font-size: 16px; 
            color: #555; 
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

    </style>
</head>
<body>
    <div class="header">
        <div style="background:#2e7d32; color:white; padding:20px; text-align:center; 
            font-size:24px; font-weight:bold; border-bottom:4px solid #1b5e20;">
        <h1 style="margin:0; font-size:18px; letter-spacing:1px;">AgriPro: Farm Machinery Access System</h1>
    </div>
    <br>
        <h1>Welcome, <?php echo htmlspecialchars($admin_name); ?> <br> Admin Dashboard</h1>
    </div>

    <div class="nav">
        <a href="admin_dashboard.php">Dashboard</a>
        <a href="machine_management.php">Machines</a>
        <a href="borrow_management.php">Borrow Requests</a>
        <a href="farmer_management.php">Farmers</a>
        <a href="logout.php">Logout</a>
    </div>

    <div class="container">
        <!-- Machines Available -->
        <div class="widget">
            <h2>
                <?php
                $result = $conn->query("SELECT COUNT(*) as total FROM machines WHERE status='available'");
                echo $result->fetch_assoc()['total'] ?? 0;
                ?>
            </h2>
            <p>Machines Available</p>
        </div>

        <!-- Machines Under Maintenance -->
        <div class="widget">
            <h2>
                <?php
                $result = $conn->query("SELECT COUNT(*) as total FROM machines WHERE status='maintenance'");
                echo $result->fetch_assoc()['total'] ?? 0;
                ?>
            </h2>
            <p>Machines Under Maintenance</p>
        </div>

        <!-- Pending Borrow Requests -->
        <div class="widget">
            <h2>
                <?php
                $result = $conn->query("SELECT COUNT(*) as total FROM borrow_requests WHERE status='pending'");
                echo $result->fetch_assoc()['total'] ?? 0;
                ?>
            </h2>
            <p>Pending Borrow Requests</p>
        </div>

        <!-- Due Borrowed Machines -->
        <div class="widget">
            <h2>
                <?php
                $result = $conn->query("SELECT COUNT(*) as total FROM borrow_requests WHERE status='approved' AND due_date <= CURDATE()");
                echo $result->fetch_assoc()['total'] ?? 0;
                ?>
            </h2>
            <p>Due Borrowed Machines</p>
        </div>
    </div>
</body>
</html>

<?php $conn->close(); ?>
