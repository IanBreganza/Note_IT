<?php
session_start();
require '../config/connection.php';

if (!isset($_SESSION['user_id'])) {
    // Redirect to login page if no user is logged in
    header("Location: ../LogIn.php");
    exit();
}

// Retrieve the user's information
$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['password_id'])) {
        $password_id = $_POST['password_id'];

        // Delete the password entry
        $query = "DELETE FROM passwords WHERE id = ? AND user_id = ?";
        $stmt = $connection->prepare($query);
        $stmt->bind_param('ii', $password_id, $user_id);
        if ($stmt->execute()) {
            echo "Password deleted successfully!";
        } else {
            echo "Failed to delete password.";
        }
        $stmt->close();
    }
}
?>