<?php
// Start the session
session_start();

require '../config/connection.php';

// Check if the request is a POST request
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get the task ID from the POST data
    $task_id = $_POST['task_id'];

    // Prepare the SQL statement to delete the task
    $query = "DELETE FROM tasks WHERE taskid = ?";
    $stmt = $connection->prepare($query);
    $stmt->bind_param('i', $task_id);
    $stmt->execute();
    $stmt->close();

    // Return a success response
    echo 'success';
}
?>