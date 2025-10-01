<?php
session_start();
include 'config.php';

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = $_POST['firstName'];
    $last_name = $_POST['lastName'];
    $birthdate = $_POST['birthdate'];
    $mobile = $_POST['mobile'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // hash password

    // Check if mobile or email already exists
    $check = $conn->prepare("SELECT * FROM farmers WHERE mobile=? OR email=?");
    $check->bind_param("ss", $mobile, $email);
    $check->execute();
    $result = $check->get_result();

    if($result->num_rows > 0){
        $_SESSION['error'] = "Mobile or Email already registered!";
        header("Location: ../register.html");
        exit();
    }

    $stmt = $conn->prepare("INSERT INTO farmers (first_name, last_name, birthdate, mobile, email, password) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $first_name, $last_name, $birthdate, $mobile, $email, $password);

    if($stmt->execute()) {
        $_SESSION['success'] = "Farmer registered successfully!";
        header("Location: ../index.html");
    } else {
        $_SESSION['error'] = "Registration failed: " . $stmt->error;
        header("Location: ../register.html");
    }

    $stmt->close();
    $conn->close();
}
?>
