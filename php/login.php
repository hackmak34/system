<?php
session_start();
include 'config.php';

if($_SERVER["REQUEST_METHOD"] == "POST") {

    $role = $_POST['role'];
    $identifier = $_POST['identifier']; // mobile or email
    $password = $_POST['password'];

    if($role == "farmer") {
        $stmt = $conn->prepare("SELECT * FROM farmers WHERE mobile=? OR email=?");
        $stmt->bind_param("ss", $identifier, $identifier);
    } elseif($role == "admin") {
        $da_number = $_POST['daNumber'];
        $stmt = $conn->prepare("SELECT * FROM admins WHERE (mobile=? OR email=?) AND da_number=?");
        $stmt->bind_param("sss", $identifier, $identifier, $da_number);
    } else {
        die("Invalid role.");
    }

    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if(password_verify($password, $user['password'])) {

            // Set session variables
            $_SESSION['role'] = $role;
            $_SESSION['name'] = $user['first_name'];

            if($role == "farmer") {
                $_SESSION['farmer_id'] = $user['id'];
                $_SESSION['success'] = "Farmer login successful!";
                header("Location: ../farmer_dashboard.php"); // changed from .html to .php
            } else {
                $_SESSION['admin_id'] = $user['id'];
                $_SESSION['success'] = "Admin login successful!";
                header("Location: ../admin_dashboard.php");
            }

            exit();
        } else {
            $_SESSION['error'] = "Incorrect password!";
            header("Location: ../index.html");
            exit();
        }
    } else {
        $_SESSION['error'] = "User not found!";
        header("Location: ../index.html");
        exit();
    }

    $stmt->close();
    $conn->close();
}
?>
