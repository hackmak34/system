<?php
session_start();
include 'config.php';

// Get farmer id from session
$farmer_id = $_SESSION['farmer_id'] ?? 1;

if(isset($_GET['id'])) {
    $borrow_id = $_GET['id'];

    // Check if request belongs to farmer and is pending
    $stmt = $conn->prepare("SELECT machine_id FROM borrow_requests WHERE id=? AND farmer_id=? AND status='pending'");
    $stmt->bind_param("ii", $borrow_id, $farmer_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $request = $result->fetch_assoc();

    if($request) {
        // Delete borrow request
        $stmt = $conn->prepare("DELETE FROM borrow_requests WHERE id=?");
        $stmt->bind_param("i", $borrow_id);

        if($stmt->execute()) {
            $_SESSION['success'] = "Borrow request cancelled successfully.";
        } else {
            $_SESSION['error'] = "Failed to cancel request: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $_SESSION['error'] = "Cannot cancel this request.";
    }

    $conn->close();
    header("Location: ../farmer_dashboard.php");
    exit();
}
?>
