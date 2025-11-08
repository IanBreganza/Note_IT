<?php
// Start the session
session_start();

require '../config/connection.php';

// Check if the request is a POST request
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get the task ID from the POST data
    $note_id = $_POST['note_id'];

    // Prepare the SQL statement to delete the task
    $query = "DELETE FROM notes WHERE note_id = ?";
    $stmt = $connection->prepare($query);
    $stmt->bind_param('i', $note_id);
    if($stmt->execute()){
        $_SESSION['toast_message'] = "Note deleted successfully!";
        $_SESSION['type'] = "success";
    }
    else {
        $_SESSION['error_message'] = "Failed to delete the task. Please try again.";
    }
    header("Location: ../Notes.php");

}
?>