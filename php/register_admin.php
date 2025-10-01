<?php
session_start();
include 'config.php';

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = $_POST['firstName'];
    $last_name = $_POST['lastName'];
    $birthdate = $_POST['birthdate'];
    $mobile = $_POST['mobile'];
    $email = $_POST['email'];
    $da_number = $_POST['daNumber'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Check if mobile, email, or DA number already exists
    $check = $conn->prepare("SELECT * FROM admins WHERE mobile=? OR email=? OR da_number=?");
    $check->bind_param("sss", $mobile, $email, $da_number);
    $check->execute();
    $result = $check->get_result();

    if($result->num_rows > 0){
        $_SESSION['error'] = "Mobile, Email or DA Number already registered!";
        header("Location: ../register.html");
        exit();
    }

    $stmt = $conn->prepare("INSERT INTO admins (first_name, last_name, birthdate, mobile, email, da_number, password) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssss", $first_name, $last_name, $birthdate, $mobile, $email, $da_number, $password);

    if($stmt->execute()) {
        $_SESSION['success'] = "Admin registered successfully!";
        header("Location: ../index.html");
    } else {
        $_SESSION['error'] = "Registration failed: " . $stmt->error;
        header("Location: ../register.html");
    }

    $stmt->close();
    $conn->close();
}
?>
