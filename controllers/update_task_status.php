<?php
// Start the session
session_start();

require '../config/connection.php';

// Check if the request is a POST request
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get the task ID and completion status from the POST data
    $task_id = $_POST['task_id'];
    $completed = $_POST['completed'];

    // Prepare the SQL statement to update the task completion status
    $query = "UPDATE tasks SET completed = ? WHERE taskid = ?";
    $stmt = $connection->prepare($query);
    $stmt->bind_param('ii', $completed, $task_id);
    $stmt->execute();
    $stmt->close();

    // Return a success response
    echo 'success';
}
?>