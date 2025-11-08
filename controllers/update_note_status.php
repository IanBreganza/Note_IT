<?php
// Start the session
session_start();

require '../config/connection.php';

// Check if the request is a POST request
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get the task ID and completion status from the POST data
    $note_id = $_POST['note_id'];
    $completed = $_POST['completed'];

    // Prepare the SQL statement to update the task completion status
    $query = "UPDATE notes SET completed = ? WHERE note_id = ?";
    $stmt = $connection->prepare($query);
    $stmt->bind_param('ii', $completed, $note_id);
    $stmt->execute();
    $stmt->close();

    // Return a success response
    echo 'success';
}
?>