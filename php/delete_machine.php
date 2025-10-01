<?php
session_start();
include 'config.php';

if(isset($_GET['id'])) {
    $id = $_GET['id'];

    // First get image filename to delete the file
    $stmt = $conn->prepare("SELECT image FROM machines WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $machine = $result->fetch_assoc();
    
    if($machine) {
        $imagePath = "../images/" . $machine['image'];
        if(file_exists($imagePath)) {
            unlink($imagePath); // delete image file
        }

        // Delete machine from database
        $stmt = $conn->prepare("DELETE FROM machines WHERE id=?");
        $stmt->bind_param("i", $id);

        if($stmt->execute()) {
            $_SESSION['success'] = "Machine deleted successfully!";
        } else {
            $_SESSION['error'] = "Failed to delete machine: " . $stmt->error;
        }
    } else {
        $_SESSION['error'] = "Machine not found!";
    }

    $stmt->close();
    $conn->close();

    header("Location: ../machine_management.php");
    exit();
}
?>
