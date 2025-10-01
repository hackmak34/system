<?php
session_start();
include 'config.php';

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $status = $_POST['status'];

    // Handle image upload
    $targetDir = "../images/";
    $imageName = basename($_FILES["image"]["name"]);
    $targetFile = $targetDir . $imageName;

    if(move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
        $stmt = $conn->prepare("INSERT INTO machines (name, description, status, image) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $description, $status, $imageName);

        if($stmt->execute()) {
            $_SESSION['success'] = "Machine added successfully!";
            header("Location: ../machine_management.php");
        } else {
            $_SESSION['error'] = "Failed to add machine: " . $stmt->error;
            header("Location: ../machine_management.php");
        }
        $stmt->close();
    } else {
        $_SESSION['error'] = "Failed to upload image.";
        header("Location: ../machine_management.php");
    }

    $conn->close();
}
?>
