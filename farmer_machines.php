<?php
session_start();
include 'php/config.php';
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'farmer') {
    header("Location: ../index.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Available Machines</title>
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

        .machine-grid { 
            display:flex; 
            flex-wrap:wrap; 
            gap:20px; 
        }

        .machine-card { 
            background:#fff; 
            border-radius:10px; 
            padding:15px; 
            width:200px;
            box-shadow:0 0 10px rgba(0,0,0,0.2); 
            text-align:center; 
        }

        .machine-card img { 
            width:100%; 
            height:120px; 
            object-fit:cover; 
            border-radius:5px; 
        }

        .machine-card h3 { 
            color:#4CAF50; 
            margin:10px 0 5px; 
        }

        .machine-card p { 
            color:#555; 
            font-size:14px; 
        }
        
        .machine-card form { margin-top:10px; }
        .machine-card button { padding:5px 10px; background:#4CAF50; color:#fff; border:none; border-radius:5px; cursor:pointer; }
        .machine-card button:hover { background:#45a049; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Available Machines</h1>
    </div>

    <div class="nav">
        <a href="farmer_dashboard.php">Dashboard</a>
        <a href="farmer_machines.php">Available Machines</a>
        <a href="farmer_borrowed.php">My Borrowed Machines</a>
        <a href="logout.php">Logout</a>
    </div>

    <div class="container">
        <div class="machine-grid">
            <?php
            $result = $conn->query("
                SELECT * FROM machines 
                WHERE status='available' 
                AND id NOT IN (
                    SELECT machine_id FROM borrow_requests WHERE status IN ('pending','approved')
                )
            ");
            if($result->num_rows > 0) {
                while($machine = $result->fetch_assoc()) {
                    echo '<div class="machine-card">';
                    echo '<img src="images/' . htmlspecialchars($machine['image']) . '" alt="' . htmlspecialchars($machine['name']) . '">';
                    echo '<h3>' . htmlspecialchars($machine['name']) . '</h3>';
                    echo '<p>' . htmlspecialchars($machine['description']) . '</p>';
                    echo '<form method="POST" action="php/request_borrow.php">';
                    echo '<input type="hidden" name="machine_id" value="' . $machine['id'] . '">';
                    echo '<label>Borrow Date:</label><input type="date" name="borrow_date" required>';
                    echo '<label>Due Date:</label><input type="date" name="due_date" required>';
                    echo '<button type="submit">Borrow</button>';
                    echo '</form>';
                    echo '</div>';
                }
            } else {
                echo '<p>No machines available at the moment.</p>';
            }
            ?>
        </div>
    </div>
</body>
</html>
