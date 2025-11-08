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

// Fetching the user's notes based on the search query
$searchTerm = $_GET['search'] ?? '';
$query = "SELECT * FROM notes WHERE user_id = ? AND (NoteTitle LIKE ? OR content LIKE ? OR NoteTag LIKE ?) ORDER BY created_at ASC";
$stmt = $connection->prepare($query);
$searchTermWildcard = '%' . $searchTerm . '%';
$stmt->bind_param('isss', $user_id, $searchTermWildcard, $searchTermWildcard, $searchTermWildcard);
$stmt->execute();
$result = $stmt->get_result();
$notes = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Return the filtered notes as HTML
foreach ($notes as $note) {
    echo '<div class="task-container ' . ($note['completed'] ? 'completed' : '') . '" id="task' . $note['note_id'] . '" data-task-id="' . $note['note_id'] . '" data-task-title="' . htmlspecialchars($note['NoteTitle']) . '" data-task-content="' . htmlspecialchars($note['content']) . '" data-task-tag="' . htmlspecialchars($note['NoteTag']) . '" data-task-color="' . htmlspecialchars($note['color']) . '">';
    echo '<div class="task-title" style="background-color:' . htmlspecialchars($note['color']) . ';">';
    echo '<h3>' . htmlspecialchars($note['NoteTitle']) . '</h3>';
    echo '<img src="assets/trash-no-hover.svg" alt="delete" class="trashcan" data-task-id="' . $note['note_id'] . '">';
    echo '</div>';
    echo '<div class="task-content">';
    echo '<p>' . htmlspecialchars($note['content']) . '</p>';
    echo '</div>';
    echo '</div>';
}
?>