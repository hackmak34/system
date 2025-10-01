<?php
session_start();
include 'php/config.php';

if(!isset($_GET['id'])) {
    header("Location: farmer_management.php");
    exit();
}

$farmer_id = $_GET['id'];

// Fetch farmer info
$stmt = $conn->prepare("SELECT * FROM farmers WHERE id=?");
$stmt->bind_param("i", $farmer_id);
$stmt->execute();
$result = $stmt->get_result();
$farmer = $result->fetch_assoc();

if(!$farmer) {
    header("Location: farmer_management.php");
    exit();
}

// Handle form submission
if($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $birthdate = $_POST['birthdate'];
    $mobile = $_POST['mobile'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Hash password if changed
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("UPDATE farmers SET first_name=?, last_name=?, birthdate=?, mobile=?, email=?, password=? WHERE id=?");
    $stmt->bind_param("ssssssi", $first_name, $last_name, $birthdate, $mobile, $email, $hashed_password, $farmer_id);

    if($stmt->execute()) {
        $_SESSION['success'] = "Farmer information updated successfully!";
        header("Location: farmer_management.php");
        exit();
    } else {
        $error = "Failed to update farmer: " . $stmt->error;
    }
    $stmt->close();
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Farmer</title>
<style>
    body { 
        font-family: Arial, sans-serif; 
        background-color: #e6f2e6; 
        margin:0; 
    }

    .container { 
        max-width: 500px; 
        margin: 50px auto; 
        background: white; 
        padding: 20px; 
        border-radius: 10px; 
        box-shadow: 0 0 10px rgba(0,0,0,0.2); 
    }

    h2 { 
        color: #4CAF50; 
        text-align: center; 
    }

    input { 
        width: 100%; 
        padding: 10px; 
        margin: 10px 0; 
        border-radius:5px; 
        border:1px solid #ccc; 
        box-sizing: border-box; 
    }

    button { 
        width: 100%; 
        padding: 10px; 
        background-color: #4CAF50; 
        color:white; 
        border:none; 
        border-radius:5px; 
        cursor:pointer; 
    }

    button:hover { 
        background-color: #45a049; 
    }
    
</style>
</head>
<body>
<div class="container">
    <h2>Edit Farmer</h2>
    <?php if(isset($error)) { echo "<p style='color:red;'>$error</p>"; } ?>
    <form method="POST">
        <label>First Name</label>
        <input type="text" name="first_name" value="<?= htmlspecialchars($farmer['first_name']) ?>" required>

        <label>Last Name</label>
        <input type="text" name="last_name" value="<?= htmlspecialchars($farmer['last_name']) ?>" required>

        <label>Birthdate</label>
        <input type="date" name="birthdate" value="<?= $farmer['birthdate'] ?>" required>

        <label>Mobile Number</label>
        <input type="text" name="mobile" value="<?= htmlspecialchars($farmer['mobile']) ?>" required>

        <label>Email</label>
        <input type="email" name="email" value="<?= htmlspecialchars($farmer['email']) ?>" required>

        <label>Password</label>
        <input type="password" name="password" placeholder="Enter new password" required>

        <button type="submit">Update Farmer</button>
    </form>
</div>
</body>
</html>
