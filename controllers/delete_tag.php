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
    if (isset($_POST['tag_id'])) {
        $tag_id = $_POST['tag_id'];

        // Delete the tag from the user's notes
        $query = "UPDATE notes SET TagID = NULL, NoteTag = NULL, color = NULL WHERE TagID = ? AND user_id = ?";
        $stmt = $connection->prepare($query);
        if ($stmt === false) {
            echo "Failed to prepare statement for notes: " . $connection->error;
            exit();
        }
        $stmt->bind_param('ii', $tag_id, $user_id);
        if (!$stmt->execute()) {
            echo "Failed to update notes: " . $stmt->error;
            $stmt->close();
            exit();
        }
        $stmt->close();

        // Delete the tag from the user's tasks
        $query = "UPDATE tasks SET tagid = NULL, TaskTag = NULL, color = NULL WHERE tagid = ? AND userid = ?";
        $stmt = $connection->prepare($query);
        if ($stmt === false) {
            echo "Failed to prepare statement for tasks: " . $connection->error;
            exit();
        }
        $stmt->bind_param('ii', $tag_id, $user_id);
        if (!$stmt->execute()) {
            echo "Failed to update tasks: " . $stmt->error;
            $stmt->close();
            exit();
        }
        $stmt->close();

        // Delete the tag entry
        $query = "DELETE FROM tags WHERE tag_id = ?";
        $stmt = $connection->prepare($query);
        if ($stmt === false) {
            echo "Failed to prepare statement for tag deletion: " . $connection->error;
            exit();
        }
        $stmt->bind_param('i', $tag_id);
        if ($stmt->execute()) {
            echo "Tag deleted successfully!";
        } else {
            echo "Failed to delete tag: " . $stmt->error;
        }
        $stmt->close();
    } else {
        echo "Tag ID not set.";
    }
} else {
    echo "Invalid request method.";
}
?>