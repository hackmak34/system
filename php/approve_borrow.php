<?php
session_start();
include 'config.php';

if(isset($_GET['id'])) {
    $id = $_GET['id'];

    // Get machine_id for this borrow request
    $stmt = $conn->prepare("SELECT machine_id FROM borrow_requests WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $request = $result->fetch_assoc();

    if($request) {
        $machine_id = $request['machine_id'];

        // Update borrow request status to approved
        $stmt = $conn->prepare("UPDATE borrow_requests SET status='approved' WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();

        // Optional: Update machine status to maintenance if you want to block it
        $stmt = $conn->prepare("UPDATE machines SET status='maintenance' WHERE id=?");
        $stmt->bind_param("i", $machine_id);
        $stmt->execute();
        $stmt->close();

        $_SESSION['success'] = "Borrow request approved successfully!";
    } else {
        $_SESSION['error'] = "Borrow request not found!";
    }

    $conn->close();
    header("Location: ../borrow_management.php");
    exit();
}
?>
