<?php
session_start();
include 'config.php';

if(isset($_GET['id'])) {
    $id = $_GET['id'];

    // Update borrow request status to denied
    $stmt = $conn->prepare("UPDATE borrow_requests SET status='denied' WHERE id=?");
    $stmt->bind_param("i", $id);

    if($stmt->execute()) {
        $_SESSION['success'] = "Borrow request denied.";
    } else {
        $_SESSION['error'] = "Failed to deny borrow request: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();

    header("Location: ../borrow_management.php");
    exit();
}
?>
