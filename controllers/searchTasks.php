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
$query = "SELECT * FROM tasks WHERE userid = ? AND (title LIKE ? OR TaskTag LIKE ? OR task_date LIKE ? OR task_time LIKE ?) ORDER BY task_date ASC";
$stmt = $connection->prepare($query);
$searchTermWildcard = '%' . $searchTerm . '%';
$stmt->bind_param('issss', $user_id, $searchTermWildcard, $searchTermWildcard, $searchTermWildcard, $searchTermWildcard);
$stmt->execute();
$result = $stmt->get_result();
$tasks = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Return the filtered tasks as HTML
// Group tasks by date
$tasksByDate = [];
foreach ($tasks as $task) {
    $date = $task['task_date'];
    if (!isset($tasksByDate[$date])) {
        $tasksByDate[$date] = [];
    }
    $tasksByDate[$date][] = $task;
}

// Display tasks grouped by date
foreach ($tasksByDate as $date => $tasks) {
    echo '<h2>Due By: ' . htmlspecialchars($date) . '</h2>';
    echo '<div class="task-date-section">';

    foreach ($tasks as $task) {
        echo '<div class="task-container ' . ($task['completed'] ? 'completed' : '') . '" id="task' . $task['taskid'] . '" data-task-id="' . $task['taskid'] . '" data-task-title="' . htmlspecialchars($task['title']) . '" data-task-content="' . htmlspecialchars($task['content']) . '" data-task-tag="' . htmlspecialchars($task['TaskTag']) . '" data-task-color="' . htmlspecialchars($task['color']) . '" data-task-date="' . htmlspecialchars($task['task_date']) . '" data-task-time="' . htmlspecialchars($task['task_time']) . '" data-task-status="' . htmlspecialchars($task['completed']) . '">';
        
        echo '<div class="task-title" style="background-color:' . htmlspecialchars($task['color']) . ';">';
        echo '<h3>' . htmlspecialchars($task['title']) . '</h3>';
        echo '<img src="assets/trash-no-hover.svg" alt="delete" class="trashcan" data-task-id="' . $task['taskid'] . '">';
        echo '</div>';
        
        echo '<div class="task-content">';
        echo '<p>' . htmlspecialchars($task['content']) . '</p>';
        echo '</div>';
        
        echo '<hr>';
        
        echo '<div class="task-done">';
        echo '<label>';
        echo '<input type="checkbox" name="done" id="checkbox' . $task['taskid'] . '" class="task-checkbox" data-task-id="' . $task['taskid'] . '" ' . ($task['completed'] ? 'checked' : '') . '>';
        echo '</label>';
        echo '<h3>Deadline by: ' . htmlspecialchars($task['task_time']) . '</h3>';
        echo '</div>';
        
        echo '</div>';
    }
    echo '</div>';
}
?>