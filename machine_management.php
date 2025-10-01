<?php
session_start();
include 'php/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Machine Management - Admin</title>
    <style>
        /* Styles remain the same as previous layout */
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

        .machine-grid { 
            display: flex; 
            flex-wrap: wrap; 
            gap: 20px; 
        }

        .machine-card { 
            background-color: white; 
            border-radius: 10px; 
            padding: 15px; 
            width: 200px; 
            box-shadow: 0 0 10px rgba(0,0,0,0.2); 
            text-align: center; 
        }

        .machine-card img { 
            width: 100%; 
            height: 120px; 
            object-fit: cover; 
            border-radius: 5px; 
        }

        .machine-card h3 { 
            margin: 10px 0 5px 0; 
            color: #4CAF50; 
        }

        .machine-card p { 
            font-size: 14px; 
            color: #555; 
        }

        .machine-card .status { 
            margin-top: 5px; 
            font-weight: bold; 
        }

        .machine-card button { 
            margin-top: 10px; 
            padding: 5px 10px; 
            background-color: #4CAF50; 
            color: white; 
            border: none; 
            border-radius: 5px; 
            cursor: pointer; 
        }

        .machine-card button:hover { 
            background-color: #45a049; 
        }

        .add-machine { 
            background-color: white; 
            border-radius: 10px; 
            padding: 20px; 
            margin-bottom: 30px; 
            box-shadow: 0 0 10px rgba(0,0,0,0.2); 
            width: 400px; 
        }

        .add-machine h3 { 
            margin-top: 0; 
            color: #4CAF50; 
        }

        .add-machine input, 
        .add-machine textarea, 
        .add-machine select, 
        .add-machine button { 
            width: 100%; 
            padding: 8px; 
            margin-top: 8px; 
            border-radius: 5px; 
            border: 1px solid #ccc; 
            box-sizing: border-box; 
        }

        .add-machine button { 
            background-color: #4CAF50; 
            color: white; 
            border: none; 
        }

        .add-machine button:hover { 
            background-color: #45a049; 
        }

    </style>
</head>
<body>
    <div class="header">
        <h1>Machine Management</h1>
    </div>

    <div class="nav">
        <a href="admin_dashboard.php">Dashboard</a>
        <a href="machine_management.php">Machines</a>
        <a href="borrow_management.php">Borrow Requests</a>
        <a href="farmer_management.php">Farmers</a>
        <a href="logout.php">Logout</a>
    </div>

    <div class="container">
        <!-- Add New Machine -->
        <div class="add-machine">
            <h3>Add New Machine</h3>
            <form id="addMachineForm" method="POST" action="php/add_machine.php" enctype="multipart/form-data">
                <label for="name">Machine Name:</label>
                <input type="text" id="name" name="name" required>

                <label for="description">Description:</label>
                <textarea id="description" name="description" rows="3" required></textarea>

                <label for="status">Status:</label>
                <select id="status" name="status" required>
                    <option value="available">Available</option>
                    <option value="maintenance">Under Maintenance</option>
                </select>

                <label for="image">Machine Image:</label>
                <input type="file" id="image" name="image" accept="image/*" required>

                <button type="submit">Add Machine</button>
            </form>
        </div>

        <!-- Machine List -->
        <h3>All Machines</h3>
        <div class="machine-grid">
            <?php
            $query = "SELECT * FROM machines ORDER BY id DESC";
            $result = $conn->query($query);

            if($result->num_rows > 0) {
                while($machine = $result->fetch_assoc()) {
                    echo '<div class="machine-card">';
                    echo '<img src="images/' . htmlspecialchars($machine['image']) . '" alt="' . htmlspecialchars($machine['name']) . '">';
                    echo '<h3>' . htmlspecialchars($machine['name']) . '</h3>';
                    echo '<p>' . htmlspecialchars($machine['description']) . '</p>';
                    echo '<p class="status">' . ucfirst($machine['status']) . '</p>';
                    echo '<a href="php/delete_machine.php?id=' . $machine['id'] . '" onclick="return confirm(\'Are you sure you want to delete this machine?\');"><button>Delete</button></a>';
                    echo '</div>';
                }
            } else {
                echo '<p>No machines found.</p>';
            }

            $conn->close();
            ?>
        </div>
    </div>
</body>
</html>
