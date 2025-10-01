<?php
session_start();
include 'config.php';

if(isset($_POST['action'])) {
    $action = $_POST['action'];

    if($action == 'add') {
        $name = $_POST['name'];
        $desc = $_POST['description'];
        $image = $_POST['image']; // You can extend to handle file uploads
        $status = $_POST['status'];

        $stmt = $conn->prepare("INSERT INTO machines (name, description, image, status) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $desc, $image, $status);
        $stmt->execute();
        $stmt->close();
    }

    if($action == 'delete') {
        $id = $_POST['id'];
        $stmt = $conn->prepare("DELETE FROM machines WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }

    if($action == 'update_status') {
        $id = $_POST['id'];
        $status = $_POST['status'];
        $stmt = $conn->prepare("UPDATE machines SET status=? WHERE id=?");
        $stmt->bind_param("si", $status, $id);
        $stmt->execute();
        $stmt->close();
    }
}

$conn->close();
header("Location: ../machine_management.php");
exit();
?>
