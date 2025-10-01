<?php
session_start();
include 'php/config.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'farmer') {
    header("Location: ../index.html");
    exit();
}

$farmer_id = $_SESSION['farmer_id'];
$farmer_name = $_SESSION['name'] ?? "Farmer";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Farmer Dashboard</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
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

        .widgets { 
            display:flex; 
            flex-wrap:wrap; 
            gap:20px; 
        }

        .widget { 
            background:#fff; 
            border-radius:10px; 
            padding:20px; 
            width:200px; 
            box-shadow:0 0 10px rgba(0,0,0,0.2); 
            text-align:center; 
        }

        .widget h2 { 
            margin:0; 
            color:#4CAF50; 
            font-size:28px; 
        }

        .widget p { 
            margin-top:10px; 
            color:#555; 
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
        <h1>Welcome, <?php echo htmlspecialchars($farmer_name); ?>!</h1>
    </div>

    <div class="nav">
        <a href="farmer_dashboard.php">Dashboard</a>
        <a href="farmer_machines.php">Available Machines</a>
        <a href="farmer_borrowed.php">My Borrowed Machines</a>
        <a href="logout.php">Logout</a>
    </div>

    <div class="container">
        <div class="widgets">
            <?php
            $widgets = [
                'Total Borrowed' => "SELECT COUNT(*) as total FROM borrow_requests WHERE farmer_id=$farmer_id",
                'Pending Requests' => "SELECT COUNT(*) as pending FROM borrow_requests WHERE farmer_id=$farmer_id AND status='pending'",
                'Approved' => "SELECT COUNT(*) as approved FROM borrow_requests WHERE farmer_id=$farmer_id AND status='approved'",
                'Due Soon' => "SELECT COUNT(*) as due FROM borrow_requests WHERE farmer_id=$farmer_id AND status='approved' AND due_date <= CURDATE()"
            ];

            foreach($widgets as $label => $query) {
                $result = $conn->query($query);
                $row = $result->fetch_assoc();
                $count = $row[array_key_first($row)] ?? 0;
                echo "<div class='widget'><h2>$count</h2><p>$label</p></div>";
            }
            ?>
        </div>
    </div>
</body>
</html>
