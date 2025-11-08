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
$searchTermWildcard = '%' . $searchTerm . '%';

if ($searchTerm === '') {
    // Fetch all notes if search term is empty
    $query_notes = "SELECT * FROM notes WHERE user_id = ? ORDER BY created_at ASC";
    $stmt = $connection->prepare($query_notes);
    $stmt->bind_param('i', $user_id);
} else {
    // Fetch filtered notes
    $query_notes = "SELECT * FROM notes WHERE user_id = ? AND (NoteTitle LIKE ? OR NoteTag LIKE ?) ORDER BY created_at ASC";
    $stmt = $connection->prepare($query_notes);
    $stmt->bind_param('iss', $user_id, $searchTermWildcard, $searchTermWildcard);
}
$stmt->execute();
$result_notes = $stmt->get_result();
$notes = $result_notes->fetch_all(MYSQLI_ASSOC);
$stmt->close();

if ($searchTerm === '') {
    // Fetch all tasks if search term is empty
    $query_tasks = "SELECT * FROM tasks WHERE userid = ? ORDER BY task_date ASC";
    $stmt = $connection->prepare($query_tasks);
    $stmt->bind_param('i', $user_id);
} else {
    // Fetch filtered tasks
    $query_tasks = "SELECT * FROM tasks WHERE userid = ? AND (title LIKE ? OR TaskTag LIKE ?) ORDER BY task_date ASC";
    $stmt = $connection->prepare($query_tasks);
    $stmt->bind_param('iss', $user_id, $searchTermWildcard, $searchTermWildcard);
}
$stmt->execute();
$result_tasks = $stmt->get_result();
$tasks = $result_tasks->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Return the filtered notes and tasks as JSON
echo json_encode(['notes' => $notes, 'tasks' => $tasks]);
?>