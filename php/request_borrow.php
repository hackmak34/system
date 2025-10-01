<?php
session_start();
include 'config.php';

// Get farmer id from session
$farmer_id = $_SESSION['farmer_id'] ?? 1; // replace with actual session value

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $machine_id = $_POST['machine_id'];
    $borrow_date = $_POST['borrow_date'];
    $due_date = $_POST['due_date'];

    // Insert borrow request
    $stmt = $conn->prepare("INSERT INTO borrow_requests (farmer_id, machine_id, borrow_date, due_date, status) VALUES (?, ?, ?, ?, 'pending')");
    $stmt->bind_param("iiss", $farmer_id, $machine_id, $borrow_date, $due_date);

    if($stmt->execute()) {
        $_SESSION['success'] = "Borrow request submitted successfully!";
    } else {
        $_SESSION['error'] = "Failed to submit borrow request: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
    header("Location: ../farmer_dashboard.php");
    exit();
}
?>
